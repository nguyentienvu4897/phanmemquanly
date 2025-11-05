<?php

namespace App\Model\Warehouse\Inventory;

use App\Helpers\FilterDepartmentHelper;
use App\BaseModel;
use App\Product;
use Auth;
use \Carbon\Carbon;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;
use App\Model\Product\Unit;
use App\Model\Warehouse\SelfInventory;
use App\Model\Warehouse\Stock;
use App\Model\Warehouse\StockLog;
use App\Model\Warehouse\StockOfCompany;
use App\Model\Warehouse\StockPosition;
use App\Model\Warehouse\StockPositionDetail;
use App\Model\Warehouse\StockPositionDetailLog;
use App\Model\Warehouse\StockPositionLog;
use App\Model\Warehouse\StockPositionOfCompany;
use App\Model\Warehouse\WarehouseImportLot;

class WarehouseInventoryImport extends BaseModel
{
    const DANG_TAO = 3;
    const CHO_DUYET = 1;
    const DANG_HACH_TOAN = 2;
    const DA_HACH_TOAN = 4;

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $inventory = $model->self_inventory;
            $employee_create = $inventory->employee_create ?? null;
            if ($employee_create) {
                $model->company_id = $employee_create->info->company_id;
                $model->department_id = $employee_create->info->department_id;
                $model->save();
            }
        });
    }

    public const STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::CHO_DUYET,
            'name' => 'Chờ duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::DANG_HACH_TOAN,
            'name' => 'Đang hạch toán',
            'type' => 'danger'
        ],
        [
            'id' => self::DA_HACH_TOAN,
            'name' => 'Đã hạch toán',
            'type' => 'success'
        ],
    ];

    public function details () {
        return $this->hasMany(WarehouseInventoryImportDetail::class, 'parent_id','id');
    }

    public function warehouse () {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'warehouse_id', 'id');
    }

    public function approver () {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function self_inventory () {
        return $this->belongsTo(SelfInventory::class, 'self_inventory_id', 'id');
    }


    public function canEdit() {
        return $this->status == self::DANG_TAO && Auth::user()->id == $this->created_by;
    }

    public function canApprove() {
        return $this->status == self::CHO_DUYET && auth()->user()->can('Kế toán kho');
    }

    public static function getDataForShow($id) {
        $data = self::where('id', $id)
        ->with([
            'details' => function($q) {
                $q->with([
                    'position',
                ]);
            },
            'warehouse' => function($q) {
                $q->select(['id', 'name', 'code']);
            },
            'self_inventory' => function($q) {
                $q->select(['id', 'code']);
            },
            'employee_create' => withInfo()
        ])->firstOrFail();
        $data->self_inventory_code = $data->self_inventory->code;
        $data->warehouse_inventory_import_id = $data->id;
        $data->warehouse_inventory_import_code = $data->code;
        $data->employee_created_request = $data->employee_create;
        return $data;
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['SO_PHIEU'] = $this->code;
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format("d/m/Y");
        $result['PHIEU_KIEM_KE'] = $this->self_inventory->code;
        $result['KHO'] = $this->warehouse->name;
        $result['GHI_CHU'] = $this->note;
        $result['CHI_TIET'] = $this->product_table;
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
            $rows .= '<td style="text-align: center">'. $self_inventory_code .'</td>';
            $rows .= '<td style="text-align: center">'. $item->warehouse->name .'</td>';
            $rows .= '<td style="text-align: center">'. $item->employee_create->fullname .'</td>';
            $rows .= '<td style="text-align: center">'. Carbon::parse($item->created_at)->format('d/m/Y') .'</td>';
            $rows .= '<td style="text-align: center">'. ($item->approver_id ? $item->approver->info->fullname : '') .'</td>';
            $rows .= '<td style="text-align: center">'. Carbon::parse($item->approved_time)->format('d/m/Y') .'</td>';
            $rows .= '<td style="text-align: center">'. ($status ? $status['name'] : '') .'</td>';
            $rows .= '</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center;"><b>Số phiếu</b></td>
                    <td style="text-align: center;"><b>Phiếu kiểm kê</b></td>
                    <td style="text-align: center;"><b>Kho</b></td>
                    <td style="text-align: center;"><b>Người lập</b></td>
                    <td style="text-align: center;"><b>Ngày lập</b></td>
                    <td style="text-align: center;"><b>Người duyệt</b></td>
                    <td style="text-align: center;"><b>Ngày duyệt</b></td>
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
            $data .= '<tr>';
            $data .= '<td style="text-align: center;">'. ($index +1) .'</td>';
            $data .= '<td>' . $detail->product_name . '</td>';
            $data .= '<td>' . $detail->model_name . '</td>';
            $data .= '<td>' . $detail->product_code . '</td>';
            $data .= '<td style="text-align: center;">' . $detail->unit_name . '</td>';
            $data .= '<td style="text-align: center;">' . $detail->position->code . '</td>';
            $data .= '<td style="text-align: center;">' . $detail->qty . '</td>';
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
                    <td style="text-align: center"><b>Vị trí</b></td>
                    <td style="text-align: center"><b>SL nhập</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }

    public function syncDetails($details) {
        WarehouseInventoryImportDetail::where('parent_id', $this->id)->delete();
        foreach ($details as $detail) {
            $d = new WarehouseInventoryImportDetail();
            $d->parent_id = $this->id;
            $d->self_inventory_result_id = $detail['self_inventory_result_id'];
            $d->product_id = $detail['product_id'];
            $product = Product::query()->where('id', $detail['product_id'])->first();
            $d->product_name = $product->name;
            $d->product_code = $product->code;
            $d->model_id = $product->model_id;
            $d->model_name = $product->model->name;
            $d->unit_id = $detail['unit_id'];
            $unit = Unit::find($detail['unit_id']);
            $d->unit_name = $unit->name;
            $d->position_id = $detail['position_id'];
            $d->qty = $detail['qty'] ?? 0;
            $d->unit_coefficient = $detail['unit_coefficient'] ?? 0;
            $d->import_qty = $d->qty * $d->unit_coefficient;
            $d->save();
        }

    }


    public static function searchByFilter($request) {
        $result = self::query()->with([
            'approver',
            'employee_create' => withInfo(),
            'approver' => withInfo(),
            'warehouse' => function($q) {
                $q->select(['id', 'code', 'name']);
            },
            'self_inventory' => function($q) {
                $q->select(['id', 'code']);
            },
        ]);

        $permissions = [
            'is_all_company' => 'Xem phiếu nhập kho điều chỉnh kiểm kê - theo tổng công ty',
            'is_company' => 'Xem phiếu nhập kho điều chỉnh kiểm kê - theo công ty',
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
        } else if ($request->type == 'wait_approve' && auth()->user()->can('Kế toán kho')) {
            $result = $result->where('status', WarehouseInventoryImport::CHO_DUYET);
        } else {
            $result = $result->where('created_by', auth()->user()->id);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $result = $result->where('department_id', $request->department);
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

    public function generateCode() {
        $this->code = "PNKĐCKK-".generateCode(5, $this->id);
        $this->save();
    }

    public function canView() {
        return true;
    }

    public function updateWarehouse ()
    {
        foreach ($this->details as $detail) {
            $lot = new WarehouseImportLot();
            $lot->product_id = $detail->product_id;
            $lot->product_name = $detail->product->name;
            $lot->model_id = $detail->product->model_id;
            $lot->model_name = $detail->product->model->name;
            $lot->unit_id = $detail->unit_id;
            $lot->unit_name = $detail->unit->name;
            $lot->brand_id = $detail->product->brand_id;
            $lot->brand_name = $detail->product->brand->name;
            $lot->code = $detail->product->code;
            $lot->request_qty = $detail->qty;
            $lot->qty = $detail->qty;
            $lot->unit_coefficient = $detail->unit_coefficient;
            $lot->import_qty = $detail->import_qty;
            $lot->remain_qty = $detail->import_qty;
            $lot->type = WarehouseImportLot::NHAP_DIEU_CHINH;
            $lot->warehouse_inventory_import_detail_id = $detail->id;
            $lot->lot_number = "NHAPDIEUCHINH-".$detail->id."-".$lot->product_id."-".$lot->unit_id;
            $lot->company_id = $this->company_id;
            $lot->save();

            $stock = Stock::where('warehouse_id', $this->warehouse_id)->where('product_id', $lot->product_id)->first();
            if (!$stock) {
                $stock = new Stock();
                $stock->warehouse_id = $this->warehouse_id;
                $stock->product_id = $lot->product_id;
                $stock->total_qty = 0;
            }

            $stock_log = new StockLog();
            $stock_log->qty_before = $stock->total_qty;
            $stock_log->change = $lot->qty;
            $stock_log->qty_after = $stock->total_qty + ($lot->qty * $lot->unit_coefficient);
            $stock_log->objectable_id = $detail->id;
            $stock_log->objectable_type = get_class($detail);

            $stock->total_qty += $lot->qty * $lot->unit_coefficient;
            $stock->save();

            $stock_log->stock_id = $stock->id;
            $stock_log->save();

            $stock_of_company = StockOfCompany::query()->where('stock_id', $stock->id)->where('company_id', $stock_log->company_id)
            ->first();
            if (!$stock_of_company) {
                $stock_of_company = new StockOfCompany();
                $stock_of_company->stock_id = $stock->id;
                $stock_of_company->product_id = $stock->product_id;
                $stock_of_company->company_id = $stock_log->company_id;
                $stock_of_company->qty = 0;
            }
            $stock_of_company->qty += $lot->qty * $lot->unit_coefficient;
            $stock_of_company->save();


            $stock_position = StockPosition::where('stock_id', $stock->id)
                ->where('product_id', $lot->product_id)
                ->where('position_id', $detail->position_id)
                ->first();
            if (!$stock_position) {
                $stock_position = new StockPosition();
                $stock_position->stock_id = $stock->id;
                $stock_position->product_id = $lot->product_id;
                $stock_position->position_id = $detail->position_id;
                $stock_position->qty = 0;
            }

            $stock_position_log = new StockPositionLog();
            $stock_position_log->qty_before = $stock_position->qty;
            $stock_position_log->change = $lot->qty * $lot->unit_coefficient;
            $stock_position_log->objectable_id = $detail->id;
            $stock_position_log->objectable_type = get_class($detail);

            $stock_position->qty += $lot->qty * $lot->unit_coefficient;
            $stock_position->save();



            $stock_position_log->qty_after = $stock_position->qty;
            $stock_position_log->stock_position_id = $stock_position->id;
            $stock_position_log->save();

            $stock_position_detail = StockPositionDetail::where('stock_position_id', $stock_position->id)
                ->where('product_id', $lot->product_id)
                ->where('position_id', $detail->position_id)
                ->where('import_lot_id', $lot->id)
                ->first();

            if (!$stock_position_detail) {
                $stock_position_detail = new StockPositionDetail();
                $stock_position_detail->stock_position_id = $stock_position->id;
                $stock_position_detail->product_id = $lot->product_id;
                $stock_position_detail->position_id = $detail->position_id;
                $stock_position_detail->import_lot_id = $lot->id;
                $stock_position_detail->qty = 0;
            }
            $stock_position_detail->save();

            $stock_position_company = StockPositionOfCompany::query()->where('stock_position_id', $stock_position->id)
                ->where('company_id', $stock_position_detail->company_id)
                ->first();
            if (!$stock_position_company) {
                $stock_position_company = new StockPositionOfCompany();
                $stock_position_company->stock_position_id = $stock_position->id;
                $stock_position_company->position_id = $stock_position->position_id;
                $stock_position_company->product_id = $stock_position->product_id;
                $stock_position_company->company_id = $stock_position_detail->company_id;
                $stock_position_company->qty = 0;
            }
            $stock_position_company->qty += $lot->qty * $lot->unit_coefficient;
            $stock_position_company->save();

            // stock_position_detail_logs
            $lastest_position_detail_log = StockPositionDetailLog::where('stock_position_detail_id', $stock_position_detail->id)
                ->orderBy('id', 'DESC')
                ->first();

            $stock_position_detail_qty = $lastest_position_detail_log ? $lastest_position_detail_log->qty_after : $stock_position_detail->qty;

            $stock_position_detail_log = new StockPositionDetailLog();
            $stock_position_detail_log->stock_position_detail_id = $stock_position_detail->id;
            $stock_position_detail_log->product_id = $lot->product_id;
            $stock_position_detail_log->position_id = $detail->position_id;
            $stock_position_detail_log->import_lot_id = $lot->id;
            $stock_position_detail_log->qty_before = $stock_position_detail_qty;
            $stock_position_detail_log->change = $lot->qty * $lot->unit_coefficient;
            $stock_position_detail_log->qty_after = $stock_position_detail_qty + ($lot->qty * $lot->unit_coefficient);
            $stock_position_detail_log->objectable_id = $detail->id;
            $stock_position_detail_log->objectable_type = get_class($detail);
            $stock_position_detail_log->type = StockPositionDetailLog::NHAP_DIEU_CHINH;
            $stock_position_detail_log->timestamps = false;
            $stock_position_detail_log->created_at = Carbon::now();

            $stock_position_detail_log->save();

            $stock_position_detail->qty += $lot->qty * $lot->unit_coefficient;
            $stock_position_detail->save();
        }
    }
}
