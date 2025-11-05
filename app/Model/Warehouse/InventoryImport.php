<?php

namespace App\Model\Warehouse;

use App\Helpers\FilterDepartmentHelper;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Employee;
use App\Model\Accounting\AccountDetail;
use App\Product;
use Auth;
use \Carbon\Carbon;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;
use App\Model\Product\ProductUnit;
use App\Model\Product\Unit;
use App\Model\Warehouse\Inventory\WarehouseInventoryImport;

class InventoryImport extends BaseModel
{

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $employee_create = $model->warehouse_inventory_import->employee_create;
            if ($employee_create) {
                $model->employee_created_request_id = $employee_create->id;
                $model->company_id = $employee_create->info->company_id;
                $model->department_id = $employee_create->info->department_id;
                $model->save();
            }
        });
    }

    const DANG_TAO = 3;
    const DA_HOAN_THANH = 1;

    public const STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::DA_HOAN_THANH,
            'name' => 'Đã hạch toán',
            'type' => 'success'
        ],
    ];


    public function details () {
        return $this->hasMany(InventoryImportDetail::class, 'parent_id','id');
    }

    public function warehouse () {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'warehouse_id', 'id');
    }

    public function approver () {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function warehouse_inventory_import () {
        return $this->belongsTo(WarehouseInventoryImport::class, 'warehouse_inventory_import_id', 'id');
    }

    public function self_inventory () {
        return $this->belongsTo(SelfInventory::class, 'self_inventory_id', 'id');
    }

    public function employee_created_request () {
        return $this->belongsTo(Employee::class, 'employee_created_request_id', 'id');
    }

    public function canEdit() {
        return $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public static function getDataForShow($id) {
        $data = self::where('id', $id)
            ->with([
                'details' => function($q) {
                    $q->with([
                        'position',
                        'acc_warehouses'
                    ]);
                },
                'warehouse' => function($q) {
                    $q->select(['id', 'name', 'code']);
                },
                'self_inventory' => function($q) {
                    $q->select(['id', 'code']);
                },
                'warehouse_inventory_import',
                'employee_create' => withInfo(),
                'employee_created_request' => withInfo()
            ])->firstOrFail();
        $data->self_inventory_code = $data->self_inventory->code;
        $data->warehouse_inventory_import_code = $data->warehouse_inventory_import->code;
        return $data;
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['SO_PHIEU'] = $this->code;
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format("d/m/Y");
        $result['KHO'] = $this->warehouse->name;
        $result['PHIEU_NHAP_KHO'] = $this->warehouse_inventory_import->code;
        $result['PHIEU_KIEM_KE'] = $this->self_inventory->code;
        $result['GHI_CHU'] = $this->note;
        $result['CHI_TIET'] = $this->product_table;
        $result['THU_KHO'] = $this->employee_created_request->info->fullname;
        $result['NGAY'] = Carbon::now()->format('d');
        $result['THANG'] = Carbon::now()->format('m');
        $result['NAM'] = Carbon::now()->format('Y');
        return $result;
    }

    public static function printListData($data)
    {
        $rows = '';
        foreach ($data as $index => $item) {
            if (isset($item->status)) {
                $status = array_find_el(self::STATUSES, function($el) use ($item) {
                    return $el['id'] == $item->status;
                });
            }
            if (isset($item->self_inventory_id)) {
                $self_inventory_code = $item->self_inventory->code;
            }

            $rows .= '<tr>';
            $rows .= '<td style="text-align: center">'. ($index + 1) .'</td>';
            $rows .= '<td style="text-align: center">'. $item->code .'</td>';
            $rows .= '<td style="text-align: center">'. $item->warehouse_inventory_import->code .'</td>';
            $rows .= '<td style="text-align: center">'. $item->self_inventory->code .'</td>';
            $rows .= '<td style="text-align: center">'. $item->employee_create->fullname .'</td>';
            $rows .= '<td style="text-align: center">'. Carbon::parse($item->created_at)->format('d/m/Y') .'</td>';
            $rows .= '<td style="text-align: center">'. ($status ? $status['name'] : '') .'</td>';
            $rows .= '</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center;"><b>Số phiếu</b></td>
                    <td style="text-align: center;"><b>Phiếu nhập kho</b></td>
                    <td style="text-align: center;"><b>Phiếu kiểm kê</b></td>
                    <td style="text-align: center;"><b>Người lập</b></td>
                    <td style="text-align: center;"><b>Ngày lập</b></td>
                    <td style="text-align: center"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';

        $details = $this->details;
        foreach ($details as $index => $detail) {
            $rowspan = count($detail->acc_warehouses);
            $data .= '<tr>';
            $data .= '<td rowspan="'. $rowspan .'" style="text-align: center;">'. ($index +1) .'</td>';
            $data .= '<td rowspan="'. $rowspan .'">' . $detail->product_name . '</td>';
            $data .= '<td rowspan="'. $rowspan .'">' . $detail->model_name . '</td>';
            $data .= '<td rowspan="'. $rowspan .'">' . $detail->code . '</td>';
            $data .= '<td rowspan="'. $rowspan .'" style="text-align: center;">' . $detail->unit_name . '</td>';
            $data .= '<td rowspan="'. $rowspan .'" style="text-align: center;">' . number_format($detail->qty) . '</td>';
            $data .= '<td rowspan="'. $rowspan .'" style="text-align: right;">' . number_format($detail->import_price) . '</td>';
            $data .= '<td rowspan="'. $rowspan .'" style="text-align: right;">' . number_format($detail->qty * $detail->import_price) . '</td>';
            foreach ($detail->acc_warehouses as $key => $acc_warehouse) {
                $data .= '<td>' . $acc_warehouse->accounting_warehouse->name . '</td>';
                $data .= '<td style="text-align: center;">' . $acc_warehouse->qty . '</td>';
                $data .= '</tr>';
            }
            $data .= '</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên hàng</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>Mã hàng</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>SL nhập</b></td>
                    <td style="text-align: center"><b>Đơn giá nhập</b></td>
                    <td style="text-align: center"><b>Thành tiền nhập</b></td>
                    <td style="text-align: center"><b>Kho kế toán</b></td>
                    <td style="text-align: center"><b>Số lượng</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }

    public function updateWarehouse() {
        foreach ($this->details as $p) {
            $stock = Stock::query()->where('warehouse_id', $this->warehouse_id)->where('product_id', $p->product_id)->first();
            foreach ($p->acc_warehouses as $warehouse) {
                $acc_stock = AccountingStock::where('accounting_warehouse_id', $warehouse->accounting_warehouse_id)->where('product_id', $p->product_id)->where('stock_id', $stock->id)->first();
                if (!$acc_stock) {
                    $acc_stock = new AccountingStock();
                    $acc_stock->accounting_warehouse_id = $warehouse->accounting_warehouse_id;
                    $acc_stock->product_id = $p->product_id;
                    $acc_stock->qty = 0;
                    $acc_stock->stock_id = $stock->id ?? null;

                    $acc_stock->save();
                }
                $import_qty = $warehouse->qty * $p->unit_coefficient;
                $stock_log = new AccountingStockLog();
                $stock_log->accounting_stock_id = $acc_stock->id;
                $stock_log->qty_before = $acc_stock->qty;
                $stock_log->change = $import_qty;
                $stock_log->qty_after = $acc_stock->qty + $import_qty;
                $stock_log->objectable_id = $warehouse->id;
                $stock_log->objectable_type = get_class($warehouse);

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
    }

    public function syncDetails($details) {
        InventoryImportDetail::where('parent_id', $this->id)->delete();
        InventoryImportDetailAccWarehouse::where('inventory_import_id', $this->id)->delete();
        foreach ($details as $detail) {
            $d = new InventoryImportDetail();
            $d->parent_id = $this->id;
            $d->self_inventory_result_id = $detail['self_inventory_result_id'];
            $d->product_id = $detail['product_id'];
            $product = Product::query()->where('id', $detail['product_id'])->first();
            $d->product_name = $product->name;
            $d->code = $product->code;
            $d->model_id = $product->model_id;
            $d->model_name = $product->model->name;
            $d->unit_id = $detail['unit_id'];
            $unit = Unit::query()->find($detail['unit_id']);
            $d->unit_name = $unit->name;
            $product_unit = ProductUnit::query()->where('product_id', $detail['product_id'])->where('unit_id', $detail['unit_id'])->first();
            $d->unit_coefficient = $product_unit->unit_coefficient;
            $d->position_id = $detail['position_id'] ?? 0;
            $d->qty = $detail['qty'] ?? 0;
            $d->import_price = $detail['import_price'] ?? 0;
            $d->import_qty = $d->qty * $d->unit_coefficient;
            $d->save();

            // cập nhật kết quả về phiếu kiểm kê
            $self_inventory_result = SelfInventoryProductPositionDetailResult::query()->find($detail['self_inventory_result_id']);
            if ($self_inventory_result) {
                $self_inventory_result->handled_qty += $d->qty;
                if (abs($self_inventory_result->diff_qty) == $self_inventory_result->handled_qty) {
                    $self_inventory_result->status = 1;
                }
                $self_inventory_result->save();
            }
            foreach ($detail['acc_warehouses'] as $acc) {
                $accounting = new InventoryImportDetailAccWarehouse();
                $accounting->parent_id = $d->id;
                $accounting->inventory_import_id = $this->id;
                $accounting->qty = $acc['qty'] ?? 0;
                $accounting->accounting_warehouse_id = $acc['accounting_warehouse_id'] ?? null;
                $accounting->import_price = $d->import_price;
                $accounting->import_qty = $accounting->qty * $d->unit_coefficient;
                $accounting->save();
            }
        }
    }


    public static function searchByFilter($request) {
        $result = self::query()->with([
            'employee_create' => withInfo(),
            'approver' => withInfo(),
            'warehouse' => function($q) {
                $q->select(['id', 'code', 'name']);
            },
            'self_inventory' => function($q) {
                $q->select(['id', 'code']);
            },
            'warehouse_inventory_import' => function ($q) {
                $q->select(['id', 'code']);
            }
        ]);

        $permissions = [
            'is_all_company' => 'Xem phiếu nhập hàng điều chỉnh kiểm kê - theo tổng công ty',
            'is_company' => 'Xem phiếu nhập hàng điều chỉnh kiểm kê - theo công ty',
        ];

        if ($request->type == 'all') {
            if (auth()->user()->can($permissions['is_all_company'])) {
            } else if (auth()->user()->can($permissions['is_company'])) {
                $result->where('company_id', auth()->user()->info->company_id);
            } else {
                $result->where('created_by', auth()->user()->id);
            }
            $result->where(function ($qu) {
                $qu->where('status', '!=', self::DANG_TAO)->orWhere(function ($q) {
                    $q->where('created_by', auth()->user()->id)->where('status', self::DANG_TAO);
                });
            });
        } else if ($request->type == 'index') {
            $result->where('created_by', auth()->user()->id);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->warehouse)) {
            $result = $result->where('warehouse_id', $request->warehouse);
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

    public function saveAccounting () {
        $accounts = [];
        $total = 0;
        $group = 1;
        foreach ($this->details as $product) {
            $amount_price = $product->import_price * $product->qty * $product->unit_coefficient;
            $total += $amount_price;
            AccountDetail::createDataSaveDept($accounts, 1561, $amount_price, AccountDetail::TYPE_DEPT, [3381], [Product::class => $product->product_id, 'group' => $group]);
        }
        AccountDetail::createDataSaveDept($accounts, 3381, $total, AccountDetail::TYPE_HAS, [1561], [Employee::class => $this->employee_id, 'group' => $group]);

        AccountDetail::saveAccountDetail($accounts, $this->id, InventoryImport::class);

    }

    public function generateCode() {
        $this->code = "PNHĐCKK-".generateCode(5, $this->id);
        $this->save();
    }

    public function canView() {
        if (auth()->user()->id == $this->created_by || auth()->user()->hasRole('Admin Role') || auth()->user()->hasRole('Xem phiếu nhập hàng điều chỉnh kiểm kê - theo tổng công ty')) return true;
        if (auth()->user()->can('Xem phiếu nhập hàng điều chỉnh kiểm kê - theo công ty')) {
            return auth()->user()->info->company_id == $this->company_id;
        }
        return false;
    }
}
