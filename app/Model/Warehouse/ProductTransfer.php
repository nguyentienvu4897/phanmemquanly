<?php

namespace App\Model\Warehouse;

use App\Helpers\FilterDepartmentHelper;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Product;
use App\Contract;
use App\Model\Accounting\AccountDetail;
use App\Model\Product\Unit;
use App\Model\Sale\ContractProduct;
use App\Model\Sale\ContractPromotion;
use Auth;
use \Carbon\Carbon;

class ProductTransfer extends BaseModel
{

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $model->company_id = \Auth::user()->info->company_id;
            $model->department_id = \Auth::user()->info->department_id;
            $model->part_id = \Auth::user()->info->part_id;
            $model->save();
        });
    }

    const DANG_TAO = 1;
    const DA_HACH_TOAN = 2;


    public const STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::DA_HACH_TOAN,
            'name' => 'Đã hạch toán',
            'type' => 'success'
        ],
    ];


    public function acc_warehouse_export () {
        return $this->belongsTo(AccountingWarehouse::class, 'acc_warehouse_export_id', 'id');
    }

    public function acc_warehouse_import () {
        return $this->belongsTo(AccountingWarehouse::class, 'acc_warehouse_import_id', 'id');
    }

    public function products () {
        return $this->hasMany(ProductTransferDetail::class, 'parent_id','id');
    }

    public function warehouse () {
        return $this->belongsTo(Warehouse::class, 'warehouse_id', 'id');
    }


    public static function getDataForShow($id) {
        $data = self::where('id', $id)
            ->with([
                'warehouse' => function($q) {
                    $q->with([
                        'employee_create' => withInfo(),
                    ]);
                },
                'products',
                'employee_create' => withInfo(),
            ])
            ->firstOrFail();
        foreach ($data->products as $item) {
            $product = $item->product;
            $item->units = $product->units_info;
        }
        return $data;
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['SO_PHIEU'] = $this->code;
        $result['KHO_VAT_LY'] = $this->warehouse->code .' - '. $this->warehouse->name;
        $result['KHO_XUAT'] = $this->acc_warehouse_export ? $this->acc_warehouse_export->name : '';
        $result['KHO_NHAP'] = $this->acc_warehouse_import ? $this->acc_warehouse_import->name : '';
        $result['GHI_CHU'] = $this->note;
        $result['CHI_TIET'] = $this->product_table;
        $result['COLSPAN'] = 10;
        $result['TITLE'] = 'Phiếu điều chuyển hàng';
        $result['detail'] = 1;
        return $result;
    }

    public function getProductTableAttribute() {
        $rows = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $rows = $rows.'<tr>';
            $rows = $rows.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">'.($index + 1).'</td>';
            $rows = $rows.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.str_replace('&', ' &amp; ', $product->product_name).'</td>';
            $rows = $rows.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.str_replace('&', ' &amp; ', $product->model_name).'</td>';
            $rows = $rows.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.str_replace('&', ' &amp; ', $product->code).'</td>';
            $rows = $rows.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'.formatCurrency($product->qty).'</td>';
            $rows = $rows.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.str_replace('&', ' &amp; ', $product->unit_name).'</td>';
            $rows = $rows.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'.formatCurrency($product->export_price, 2).'</td>';
            $rows = $rows.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'.formatCurrency($product->amount_export_price, 2).'</td>';
            $rows = $rows.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">156</td>';
            $rows = $rows.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">156</td>';
            $rows = $rows.'</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 70px;"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 280px;"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 140px;"><b>Model</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 140px;"><b>Mã hàng hóa</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 70px;"><b>SL chuyển</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 70px;"><b>ĐVT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px;"><b>Đơn giá vốn</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px;"><b>Thành tiền vốn</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 70px;"><b>TK nợ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 70px;"><b>TK có</b></td>
                </tr>
            </thead>
            <tbody>'
            .$rows.
            '</tbody>
        </table>';
        return $result;
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
            'warehouse' => function($q) {
                $q->select(['id', 'code', 'name']);
            },
        ]);

        if ($request->type == 'all') {
            if (auth()->user()->can('Xem phiếu điều chuyển hàng theo - tổng công ty')) {

            } else if (auth()->user()->can('Xem phiếu điều chuyển hàng theo - công ty')) {
                $result->where('company_id', auth()->user()->info->company_id);
            } else {
                $result->where('created_by', auth()->user()->id);
            }
            $result->where(function ($qu) {
                $qu->where('status', '!=', self::DANG_TAO)->orWhere(function ($q) {
                    $q->where('created_by', auth()->user()->id)->where('status', self::DANG_TAO);
                });
            });
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $result = $result->where('department_id', $request->department);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function canEdit() {
        return $this->status == self::DANG_TAO && $this->created_by == auth()->user()->id;
    }



    public function generateCode() {
        $this->code = "PDCH-".generateCode(5, $this->id);
        $this->save();
    }

    public function syncDetails ($products) {
        ProductTransferDetail::query()->where('parent_id', $this->id)->delete();
        foreach ($products as $p) {
            $d = new ProductTransferDetail();
            $product = Product::query()->find($p['product_id']);
            $d->parent_id = $this->id;
            $d->product_id = $p['product_id'];
            $d->product_name = $product->name;
            $d->model_id = $product->model->id;
            $d->model_name = $product->model->name;
            $d->unit_id = $p['unit_id'];
            $unit = Unit::query()->find($p['unit_id']);
            $d->unit_name = $unit->name;
            $d->brand_id = $product->brand->id;
            $d->brand_name = $product->brand->name;
            $d->code = $product->code;
            $d->qty = $p['qty'];
            $d->unit_coefficient = $p['unit_coefficient'];
            $d->save();
        }
    }

    public function updateWarehouse () {
        foreach ($this->products as $product) {
            $stock = Stock::where('warehouse_id', $this->warehouse_id)->where('product_id', $product->product_id)->first();
            $acc_stock = AccountingStock::query()->where('accounting_warehouse_id', $this->acc_warehouse_export_id)
            ->where('product_id', $product->product_id);
            if ($stock) {
                $acc_stock->where('stock_id', $stock->id);
            }
            $acc_stock = $acc_stock->first();
            $export_qty = $product->qty * $product->unit_coefficient;
            $stock_log = new AccountingStockLog();
            $stock_log->accounting_stock_id = $acc_stock->id;
            $stock_log->qty_before = $acc_stock->qty;
            $stock_log->change = -$export_qty;
            $stock_log->qty_after = $acc_stock->qty - $export_qty;
            $stock_log->objectable_id = $product->id;
            $stock_log->objectable_type = get_class($product);

            $stock_log->save();

            $stock_log->value_before = $stock_log->calculateValue('before');
            $stock_log->value_after = $stock_log->calculateValue('after');
            $stock_log->save();
            if ($stock) {
                $stock->accounting_qty -= $export_qty;
                $stock->save();
            }

            $acc_stock->qty -= $export_qty;
            $acc_stock->save();

            if ($product->qty > 0) $export_price = ($stock_log->value_before - $stock_log->value_after) / ($product->qty * $product->unit_coefficient);
            $product->export_price = $export_price ?? 0;
            $product->amount_export_price = $product->qty * $product->export_price;
            $product->save();
        }

        foreach ($this->products as $p) {
            $stock = Stock::query()->where('warehouse_id', $this->warehouse_id)->where('product_id', $p->product_id)->first();
            $acc_stock = AccountingStock::where('accounting_warehouse_id', $this->acc_warehouse_import_id)
            ->where('product_id', $p->product_id);
            if ($stock) {
                $acc_stock->where('stock_id', $stock->id);
            }
            $acc_stock = $acc_stock->first();
            if (!$acc_stock) {
                $acc_stock = new AccountingStock();
                $acc_stock->accounting_warehouse_id = $this->acc_warehouse_import_id;
                $acc_stock->product_id = $p->product_id;
                $acc_stock->qty = 0;
                $acc_stock->stock_id = $stock->id ?? null;

                $acc_stock->save();
            }
            $import_qty = $p->qty * $p->unit_coefficient;
            $stock_log = new AccountingStockLog();
            $stock_log->accounting_stock_id = $acc_stock->id;
            $stock_log->qty_before = $acc_stock->qty;
            $stock_log->change = $import_qty;
            $stock_log->qty_after = $acc_stock->qty + $import_qty;
            $stock_log->objectable_id = $p->id;
            $stock_log->objectable_type = get_class($p);

            $stock_log->save();

            $stock_log->value_before = $stock_log->calculateValue('before');
            $stock_log->value_after = $stock_log->calculateValue('after');
            $stock_log->save();

            $acc_stock->qty += $import_qty;
            $acc_stock->save();

            if ($stock) {
                $stock->accounting_qty += $import_qty;
                $stock->save();
            }

        }

    }

    public function saveAccounting () {
        $accounts = [];
        foreach ($this->products as $product) {
            AccountDetail::createDataSaveDept($accounts, 156, $product->amount_export_price, AccountDetail::TYPE_DEPT, [156]);
            AccountDetail::createDataSaveDept($accounts, 156, $product->amount_export_price, AccountDetail::TYPE_HAS, [156]);
        }
        AccountDetail::saveAccountDetail($accounts, $this->id, ProductTransfer::class);
    }

    public static function printListData($data)
    {
        // dd($data);
        $rows = '';
        foreach ($data as $index => $item) {
            if (isset($item->status)) {
                $status = array_find_el(self::STATUSES, function($el) use ($item) {
                    return $el['id'] == $item->status;
                });
            }

            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">'. ($index + 1) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'. $item->code .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'. ($item->date_accounting ? Carbon::parse($item->date_accounting)->format('d/m/Y') : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'. $item->warehouse->code .' - '. $item->warehouse->name .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'. ($item->acc_warehouse_export ? $item->acc_warehouse_export->name : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'. ($item->acc_warehouse_import ? $item->acc_warehouse_import->name : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'. $item->employee_create->fullname .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'. Carbon::parse($item->created_at)->format("d/m/Y") .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'. ($status ? $status['name'] : '') .'</td>';
            $rows .= '</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 140px"><b>Số phiếu</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 140px"><b>Ngày hạch toán</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 140px"><b>Kho vật lý</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 140px"><b>Kho xuất</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 140px"><b>Kho nhập</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 140px"><b>Người lập</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 140px"><b>Ngày lập</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 140px"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }
}
