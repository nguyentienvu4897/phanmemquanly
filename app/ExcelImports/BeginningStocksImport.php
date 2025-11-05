<?php
namespace App\ExcelImports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use \Carbon\Carbon;
use App\Product;
use App\Model\Product\Unit;
use App\Model\Product\ProductUnit;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\Position;
use App\Model\Warehouse\BeginningStock;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\ExcelImports\ImportWithImages;
use App\Model\Common\Company;
use App\Model\Warehouse\AccountingStockLog;
use App\Model\Warehouse\AccountingWarehouse;
use App\Model\Warehouse\BeginningAccountingStock;
use App\Model\Warehouse\StockLog;
use Illuminate\Support\Facades\DB;

class BeginningStocksImport implements ToCollection, WithStartRow, WithMultipleSheets
{
    private $import_rows = 0;
    private $skip_rows = [];
    private $invalid_rows = [];
    private $is_error = false;
    protected $start_row = 2;

    protected $excel;
    protected $work_sheet;
    protected $rows_data = [];

    public function collection(Collection $rows)
    {
        $data = [];
        $products = [];
        if (count($rows) > 200) {
            $this->logError(0, "Số lượng bản ghi không vượt quá 200");
        }

        if ($this->is_error) return;

        foreach ($rows as $i => $row)
        {
            $index = $i + $this->start_row;
            $this->invalid_rows[$index] = [];
            $name = trim($row[0]);
            $code = trim($row[1]);
            $unit = trim($row[2]);
            $warehouse = trim($row[3]);
            $position = trim($row[4]);
            $qty = (float) trim(str_replace(',', '', $row[5])) ;
            $company = trim($row[6]);

            if (isset($products[$code.'-'.$warehouse.'-'.$company])) {
                $this->logError($index, "Hàng hóa ".$code." bị lặp lại tại kho :".$warehouse.", không thể nhập tồn đầu!");
            } else {
                $products[$code.'-'.$warehouse.'-'.$company] = true;
            }

            if (empty($name) && empty($code) && empty($unit) && empty($warehouse) && empty($qty) && empty($position) && empty($company)) {
                array_push($this->skip_rows, $i);
                continue;
            }
            if (empty($name) || empty($code) || empty($unit) || empty($warehouse) || empty($qty) || (empty($position)) || (empty($company))) {
                $this->logError($index, 'Thiếu trường bắt buộc');
            }
            $exist_company = Company::query()->where('code', $company)->first();
            if (!$exist_company) {
                $this->logError($index, 'Công ty không tồn tại');
            }
            $exist_product = Product::query()->with(['model'])->where('name', $name)->where('code', $code)->first();
            if (!$exist_product) {
                $this->logError($index, 'Hàng hóa không tồn tại');
            }
            $exist_product_deleted = Product::query()->with(['model'])->where('name', $name)->where('code', $code)->where('status', 0)->first();
            if ($exist_product_deleted) {
                $this->logError($index, 'Hàng hóa đã bị xoá');
            }
            $exist_unit = Unit::where('name', $unit)->first();
            if (!$exist_unit) {
                $this->logError($index, 'Đơn vị không tồn tại');
            }
            if ($exist_product && $exist_unit) {
                $exist_product_unit = ProductUnit::where('product_id', $exist_product->id)->where('unit_id', $exist_unit->id)->first();
                if (!$exist_product_unit) {
                    $this->logError($index, 'Hàng hóa với đơn vị đã nhập không tồn tại');
                }
            }
            $exist_warehouse = Warehouse::where('code', $warehouse)->first();
            if (!$exist_warehouse) {
                $this->logError($index, 'Kho không tồn tại');
            } else {
                $exist_position = Position::where('warehouse_id', $exist_warehouse->id)->where('code', $position)->first();
                if (!$exist_position) {
                    $this->logError($index, 'Vị trí không tồn tại trong kho');
                }
            }

            if ($exist_warehouse && $exist_product && $exist_company && $exist_warehouse->checkActive($exist_product->id, $exist_company->id)) {
                $this->logError($index, "Hàng hóa ".$exist_product->name." đã có giao dịch, không thể nhập tồn đầu!");
            }

            if ($exist_product && $exist_warehouse && $exist_company) {
                $exist = BeginningStock::query()->where('product_id', $exist_product->id)
                ->where('warehouse_id', $exist_warehouse->id)
                ->where('company_id', $exist_company->id)
                ->first();
                if ($exist) {
                    $this->logError($index, "Hàng hóa ".$exist_product->name." đã nhập tồn đầu, không thể nhập tiếp!");
                }
            }

            if ($exist_warehouse && $exist_product && $exist_product_unit && $exist_company) {
                $lastest_log = AccountingStockLog::query()->from('accounting_stock_logs as asl')
                    ->select(DB::raw('SUM(asl.qty_after) as qty_after'))
                    ->leftJoin('accounting_stocks as ast', 'ast.id', '=', 'asl.accounting_stock_id')
                    ->leftJoin('accounting_warehouses as aw', 'aw.id', '=', 'ast.accounting_warehouse_id')
                    ->where('aw.company_id', $exist_company->id)
                    ->where('ast.product_id', $exist_product->id)
                    ->where('aw.warehouse_id', $exist_warehouse->id)
                    ->where('asl.type', AccountingStockLog::NHAP_TON_DAU)
                    ->groupBy('ast.product_id')
                    ->first();
                if ($lastest_log) {
                    // tổng số lượng đã nhập tồn kho kế toán
                    $acc_qty = $lastest_log->qty_after;

                    // tổng số lượng nhập kho vật lý của lần nhập lần này
                    $import_qty = $qty * $exist_product_unit->unit_coefficient;
                    if ($import_qty != $acc_qty) {
                        $this->logError($index, "Hàng hóa ".$exist_product->name." khác số lượng đã khai kho kế toán, không thể nhập tồn đầu!");
                    }
                } else {
                    $this->logError($index, "Hàng hóa ".$exist_product->name." chưa khai kho kế toán, không thể nhập tồn đầu!");
                }

            }

            $data[$i] = [
                'product' => isset($exist_product) ? $exist_product : null,
                'unit' => isset($exist_unit) ? $exist_unit : null,
                'product_unit' => isset($exist_product_unit) ? $exist_product_unit : null,
                'acc_warehouse' => isset($exist_warehouse) ? $exist_warehouse : null,
                'position' => isset($exist_position) ? $exist_position : null,
                'company' => isset($exist_company) ? $exist_company : null,
                'qty' => $qty,
            ];


        }


        if ($this->is_error) return;


        for ($i = count($rows) - 1; $i >= 0; $i--) {
            $row = $rows[$i];
            if (in_array($i, $this->skip_rows)) {
                continue;
            }
            $object = new BeginningStock();
            $object->warehouse_id = $data[$i]['acc_warehouse']->id;
            $object->company_id = $data[$i]['company']->id;
            $object->product_id = $data[$i]['product']->id;
            $object->unit_id = $data[$i]['unit']->id;
            $object->position_id = $data[$i]['position']->id;
            $object->qty = $data[$i]['qty'];
            $object->unit_coefficient = $data[$i]['product_unit']->unit_coefficient;
            $object->import_qty = $object->qty * $object->unit_coefficient;

            $object->save();

            $object->updateWarehouse();

            $this->import_rows++;
        }
    }

    public function startRow(): int
    {
        return $this->start_row;
    }

    public function sheets(): array
    {
        return [
            0 => $this,
        ];
    }

    public function getImportCount(): int
    {
        return $this->import_rows;
    }

    public function getInvalidRows(): array
    {
        return $this->invalid_rows;
    }

    public function isError()
    {
        return $this->is_error;
    }

    private function logError($index, $error) {
        array_push($this->invalid_rows[$index], $error);
        $this->is_error = true;
    }
}
