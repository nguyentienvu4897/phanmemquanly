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
use App\Model\Warehouse\AccountingWarehouse;
use App\Model\Warehouse\BeginningAccountingStock;

class BeginningAccountingStocksImport implements ToCollection, WithStartRow, WithMultipleSheets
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
            $acc_warehouse = trim($row[3]);
            $qty = (float) trim(str_replace(',', '', $row[4]));
            $total_price = (float) trim(str_replace(',', '', $row[5]));

            if (isset($products[$code.'-'.$acc_warehouse])) {
                $this->logError($index, "Hàng hóa ".$code." bị lặp lại tại kho :".$acc_warehouse.", không thể nhập tồn đầu!");
            } else {
                $products[$code.'-'.$acc_warehouse] = true;
            }

            if (empty($name) && empty($code) && empty($unit) && empty($acc_warehouse) && empty($qty) && empty($total_price)) {
                array_push($this->skip_rows, $i);
                continue;
            }
            if (empty($name) || empty($code) || empty($unit) || empty($acc_warehouse) || empty($qty) || (empty($total_price) && $total_price !== ((float) 0))) {
                $this->logError($index, 'Thiếu trường bắt buộc');
            }
            $exist_product = Product::query()->with(['model'])->where('name', $name)->where('code', $code)->first();
            if (!$exist_product) {
                $this->logError($index, 'Hàng hóa không tồn tại');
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
            $exist_warehouse = AccountingWarehouse::where('code', $acc_warehouse)->first();
            if (!$exist_warehouse) {
                $this->logError($index, 'Kho không tồn tại');
            }

            if ($exist_warehouse && $exist_product && $exist_warehouse->checkActive($exist_product->id)) {
                $this->logError($index, "Hàng hóa ".$exist_product->name." đã có giao dịch, không thể nhập tồn đầu!");
            }

            if ($exist_product && $exist_warehouse) {
                $exist = BeginningAccountingStock::query()->where('product_id', $exist_product->id)
                ->where('accounting_warehouse_id', $exist_warehouse->id)
                ->first();
                if ($exist) {
                    $this->logError($index, "Hàng hóa ".$exist_product->name." đã nhập tồn đầu, không thể nhập tiếp!");
                }
            }


            $data[$i] = [
                'product' => isset($exist_product) ? $exist_product : null,
                'unit' => isset($exist_unit) ? $exist_unit : null,
                'product_unit' => isset($exist_product_unit) ? $exist_product_unit : null,
                'acc_warehouse' => isset($exist_warehouse) ? $exist_warehouse : null,
                'qty' => $qty,
                'total_price' => $total_price
            ];
        }

        if ($this->is_error) return;

        for ($i = count($rows) - 1; $i >= 0; $i--) {
            $row = $rows[$i];
            if (in_array($i, $this->skip_rows)) {
                continue;
            }
            $object = new BeginningAccountingStock();
            $object->accounting_warehouse_id = $data[$i]['acc_warehouse']->id;
            $object->product_id = $data[$i]['product']->id;
            $object->product_code = $data[$i]['product']->code;
            $object->product_name = $data[$i]['product']->name;
            $object->model_name = $data[$i]['product']->model->name;
            $object->unit_id = $data[$i]['unit']->id;
            $object->qty = $data[$i]['qty'];
            $object->total_price = $data[$i]['total_price'];
            $object->unit_coefficient = $data[$i]['product_unit']->unit_coefficient;
            $object->import_qty = $object->qty * $object->unit_coefficient;
            $object->import_price = $object->total_price / $object->import_qty;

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
