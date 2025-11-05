<?php

namespace App\Model\Warehouse;

use App\Helpers\FilterDepartmentHelper;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use Auth;
use \Carbon\Carbon;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;

class WarehouseImportRequest extends ImportModel
{

    const HISTORY_FIELDS = ['approved_time', 'note', 'comment', 'received_time', 'change_stock_time', 'rejected_time'];

    public static function boot()
    {
        parent::boot();

        self::updating(function($model){
            $model->saveHistory();
        });

        self::created(function ($model) {
            $employee_create = null;
            if ($model->product_import_request_id) {
                $productImportRequest = $model->product_import_request;
                $employee_create = $productImportRequest->employee_create;
            } elseif ($model->split_export_request_id) {
                $splitExportRequest = $model->split_export_request;
                $employee_create = $splitExportRequest->employee_create;
            }
            if ($employee_create) {
                $info = auth()->user()->info;

                $model->employee_created_request_id = $employee_create->id;
                $model->company_id = $info->company_id;
                $model->department_id = $info->department_id;
                $model->part_id = $info->part_id;
                $model->save();
            }
        });
    }

    public static function getTransferTypes() {
        return [self::NHAP_DIEU_CHUYEN_CUNG_THU_KHO, self::NHAP_DIEU_CHUYEN_KHO_NOI_BO];
    }

    public function product_import_request() {
        return $this->belongsTo('App\Model\Warehouse\ProductImportRequest', 'product_import_request_id','id');
    }

    public function split_export_request() {
        return $this->belongsTo('App\Model\Warehouse\SplitExportRequest', 'split_export_request_id','id');
    }

    public function products () {
        return $this->hasMany('App\Model\Warehouse\WarehouseImportRequestDetail', 'parent_id','id');
    }

    public function approver () {
        return $this->belongsTo('App\Employee', 'approver_id','id');
    }

    public function warehouse () {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'warehouse_id','id');
    }

    public function supplier () {
        return $this->belongsTo('App\Model\Sale\Supplier', 'supplier_id', 'id');
    }

    public function warehouse_import()
    {
        return $this->hasOne(WarehouseImport::class);
    }

    public function tabs() {
        return $this->hasMany(WarehouseImportRequestTab::class, 'parent_id');
    }

    public function customer()
    {
        return $this->belongsTo('App\Model\Sale\Customer', 'customer_id', 'id');
    }

    public function getOrderNotificationIdAttribute() {
        if ($this->type == self::MUA_HANG_NUOC_NGOAI) return $this->product_import_request->order_notification_id;
        return null;
    }

    public function getProductArrivedNotifyAttribute() {
        if ($this->is_order_import) return $this->product_import_request->product_arrived_notify;
        return null;
    }

    public static function getDataForEdit($id) {
        $req = WarehouseImportRequest::where('id', $id)
            ->with([
                'product_import_request' => function($query) {
                    $query->with([
                        'employee_create' => withInfo(),
                        'product_export_request' => function ($q) {
                            $q->with([
                                    'employee_create' => withInfo(),
                                ]);
                        },
                    ]);
                },
                'split_export_request' => function($query) {
                    $query->with([
                        'employee_create' => withInfo()
                    ]);
                },
                'products.acc_warehouses',
                'employee_create' => withInfo(),
                'tabs.products',
            ])
            ->firstOrFail();
        $result = $req->toArray();
        if ($req->product_import_request ?? '') {
            if ($req->product_import_request->type == 7) {
                $result['product_import_request']['employee_create'] = $req->product_import_request->product_export_request->employee_create;
            }
        }
        return $result;
    }

    public static function getDataForShow($id) {
        $req = WarehouseImportRequest::where('id', $id)
            ->with([
                'product_import_request' => function($query) {
                    $query->with([
                        'employee_create' => withInfo(),
                        'product_export_request' => function ($q) {
                            $q->with([
                                    'employee_create' => withInfo(),
                                ]);
                        },
                    ]);
                },
                'split_export_request' => function($query) {
                    $query->with([
                        'employee_create' => withInfo()
                    ]);
                },
                'products.acc_warehouses',
                'employee_create' => withInfo(),
                'warehouse',
                'approver' => withInfo(),
                'tabs.products' => function ($q) {
                    $q->where('qty', '>', 0);
                }
            ])
            ->firstOrFail();
        $result = $req->toArray();
        if ($req->product_import_request ?? '') {
            if ($req->product_import_request->type == 7) {
                $result['product_import_request']['employee_create'] = $req->product_import_request->product_export_request->employee_create;
            }
        }
        foreach ($result['tabs'] as $k => $tab) {
            if (!count($tab['products'])) {
                unset($result['tabs'][$k]);
            }
        }
        $result['tabs'] = array_values($result['tabs']);
        return $result;
    }

    public static function getDataForWarehouseImport($id) {
        $req = WarehouseImportRequest::where('id', $id)
            ->with([
                'products' => function($q) {
                    $q->select(['*', 'qty as request_qty']);
                },
                'product_import_request' => function($q) {
                    $q->select(['id', 'transition_type', 'total_km_expected']);
                },
                'warehouse' => function($q) {
                    $q->select(['id', 'code', 'name']);
                },
                'employee_create' => withInfo(),
                'tabs.products' => function ($q) {
                    $q->where('qty', '>', 0);
                }
            ])
            ->firstOrFail();
        $result = $req->toArray();
        foreach ($result['tabs'] as $k => $tab) {
            if (!count($tab['products'])) {
                unset($result['tabs'][$k]);
            }
        }
        $result['tabs'] = array_values($result['tabs']);
        return $result;
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['SO_PHIEU'] = $this->code;
        $result['LOAI_NHAP'] = self::TYPES[$this->type];
        $result['NGAY_XUAT_PHIEU'] = date('d/m/Y');
        $result['PHIEU_YCNH'] = $this->product_import_request->code;
        $result['NGUOI_YEU_CAU'] = $this->product_import_request->employee_create->fullname;
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format("d/m/Y");
        $result['NGUOI_LAP'] = $this->employee_create->fullname;
        $result['KHO_NHAP'] = $this->warehouse->name;
        $result['GHI_CHU'] = $this->note;
        $result['CHI_TIET'] = $this->product_table;

        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td>'.$product->product_name.'</td>';
            $data = $data.'<td>'.$product->product_model.'</td>';
            $data = $data.'<td>'.$product->code.'</td>';
            $data = $data.'<td>'.$product->brand_name.'</td>';
            $data = $data.'<td style="text-align: center">'.formatCurrency($product->qty).'</td>';
            $data = $data.'<td>'.$product->unit_name.'</td>';
            $data = $data.'</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>Mã hàng hóa</b></td>
                    <td style="text-align: center"><b>Thương hiệu</b></td>
                    <td style="text-align: center"><b>Số lượng</b></td>
                    <td style="text-align: center"><b>Đơn vị tính</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }

    public function getSumQtyAttribute() {
        $result = 0;
        foreach($this->products as $p) {
            if ($p->need_import) $result += $p->quantity;
        }
        return $result;
    }

    public static function searchByFilter($request) {
        $result = WarehouseImportRequest::with([
            'employee_create' => withInfo(),
            'approver' => withInfo(),
            'product_import_request' => function($q) {
                $q->with([
                    'employee_create' => withInfo(true),
                    'product_export_request' => function ($q) {
                        $q->with([
                                'employee_create' => withInfo(true),
                            ]);
                    },
                ]);
            },
        ]);

        $permissions = [
            'is_all_company' => Auth::user()->can('Xem đề nghị nhập kho theo tổng công ty'),
            'is_company' => Auth::user()->can('Xem đề nghị nhập kho theo công ty'),
            'is_department' => Auth::user()->can('Xem đề nghị nhập kho theo phòng ban'),
            'is_part' => Auth::user()->can('Xem đề nghị nhập kho theo bộ phận'),
        ];

        if ($request->type == 'warehouse') {
            $result = $result->where('status', '!=', 3)
                ->whereIn('warehouse_id', Auth::user()->stocker_warehouse_ids);
        } else if ($request->type == 'all') {
            if ($permissions['is_all_company']) {
            } else if ($permissions['is_company']) {
                $result->where('company_id', auth()->user()->info->company_id);
            } else if ($permissions['is_department']) {
                $department_ids = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('department_id')
                    ->toArray();
                $result->whereIn('department_id', $department_ids);
            } else if ($permissions['is_part']) {
                $part_ids = EmployeeManagePart::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('part_id')
                    ->toArray();
                $result->whereIn('part_id', $part_ids);
            } else if (Auth::user()->can('Thủ kho')) {
                $result->whereIn('warehouse_id', Auth::user()->stocker_warehouse_ids);
            } else {
                $result->where('created_by', auth()->user()->id);
            }
            $result->where(function ($q) {
                $q->where('status', '!=', 3)->orWhere(function ($q1) {
                    $q1->where('status', 3)->where('created_by', auth()->user()->id);
                });
            });
        } else if($request->type == 'for-approve') {
            $result->where('status', 2)->whereIn('warehouse_id', Auth::user()->stocker_warehouse_ids);
        } else $result = $result->where('created_by', Auth::user()->id);

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $result = $result->where('department_id', $request->department);
        }

        if (!empty($request->import_type)) {
            $result = $result->where('type', $request->import_type);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->warehouse_id)) {
            $result = $result->where('warehouse_id', $request->warehouse_id);
        }

        if (!empty($request->request_code)) {
            $request_ids = ProductImportRequest::where('code', 'like', '%'.$request->request_code.'%')->pluck('id')->toArray();
            $result = $result->whereIn('product_import_request_id', $request_ids);
        }

        if (!empty($request->requester)) {
            $request_ids = ProductImportRequest::where('created_by', $request->requester)->pluck('id')->toArray();
            $result = $result->whereIn('product_import_request_id', $request_ids);
        }

        if(!empty($request->product_import_request)) {
            $result = $result->whereHas('product_import_request', function ($q) use ($request) {
                $q->where('code', 'like', '%'.$request->product_import_request.'%');
            });
        }

        if (!empty($request->supplier)) {
            $result = $result->where('supplier_id', $request->supplier);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }


        if (!empty($request->product_name)) {
            $warehouse_import_request_ids = WarehouseImportRequestDetail::where('product_name', 'like', '%'.$request->product_name.'%')
            ->orWhere('code', 'like', '%'.$request->product_name.'%')
            ->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $warehouse_import_request_ids);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<=', addDay($request->endDate));
        }

        return $result;
    }

    public function generateCode() {
        $this->code = "PDNNK-".generateCode(5, $this->id);
        $this->save();
    }

    public function canView() {
        if ($this->status != 3 && Auth::user()->isWarehouseStocker($this->warehouse_id)) return true;
        if ($this->created_by == Auth::user()->id) return true;
        return false;
    }

    public function canEdit() {
        return $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public function canApprove() {
        return Auth::user()->isWarehouseStocker($this->warehouse_id) && $this->status == 2;
    }

    public function getIsOrderImportAttribute() {
        return $this->type == self::MUA_HANG_NUOC_NGOAI || $this->type == self::MUA_HANG_TRONG_NUOC;
    }

    public function getIsWarehouseTransferAttribute() {
        return in_array($this->type, self::getTransferTypes());
    }

    public function approve() {
        $this->status = 1;
        $this->approver_id = Auth::user()->id;
        $this->approved_time = Carbon::now();
        $this->save();

        $notification = new Notification();
        $notification->url = route("warehouseImportRequest.show", $this->id, false);
        $notification->content = Auth::user()->fullname.' vừa duyệt đề nghị nhập kho: <b>'.$this->code.'</b>';
        $notification->status = 0;
        $notification->receiver_id = $this->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_".$this->created_by, messageFromNotification($notification));

        $product_import_request = $this->product_import_request;
        if ($product_import_request) {
            $product_import_request->status = 4;
            $product_import_request->save();

            $notification = new Notification();
            $notification->url = route("productImportRequest.show", $product_import_request->id, false);
            $notification->content = 'Yêu cầu nhập hàng: <b>'.$product_import_request->code.'</b> đang được nhập kho';
            $notification->status = 0;
            $notification->receiver_id = $product_import_request->created_by;
            $notification->created_by = Auth::user()->id;

            $product_export_request = $product_import_request->product_export_request;
            if ($this->type == self::NHAP_DIEU_CHUYEN_KHO_CHI_NHANH) {
                foreach ($product_export_request->product_transfer_requests as $r) {
                    $r->status = 9;
                    $r->save();
                }
            }

            $notification->save();

            Redis::publish("user_notification_".$product_import_request->created_by, messageFromNotification($notification));
        }
        Redis::publish("thu_kho_only_".$this->warehouse_id, $this->activity_message);
    }

    public function cancel() {
        $this->status = 5;
        $this->save();

        $product_import_request = $this->product_import_request;
        if ($product_import_request) {
            $product_import_request->status = 6;
            $product_import_request->is_complete = true;
            $product_import_request->save();

            $notification = new Notification();
            $notification->url = route("productImportRequest.show", $product_import_request->id, false);
            $notification->content = Auth::user()->fullname.' vừa hủy yêu cầu nhập hàng: <b>'.$product_import_request->code.'</b>';
            $notification->status = 0;
            $notification->receiver_id = $product_import_request->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$product_import_request->created_by, messageFromNotification($notification));
        }
    }

    public function canCancel() {
        return $this->status == 3 && Auth::user()->id == $this->created_by &&
            $this->type != self::NHAP_DIEU_CHUYEN_KHO_NOI_BO &&
            $this->type != self::NHAP_DIEU_CHUYEN_CUNG_THU_KHO &&
            $this->type != self::NHAP_DIEU_CHUYEN_KHO_CHI_NHANH &&
            $this->type != self::NHAP_TACH &&
            $this->type != self::MUA_HANG_NUOC_NGOAI_MOI;
    }

    public function syncProduct ($products) {
        WarehouseImportRequestDetailAccounting::query()->where('warehouse_import_request_id', $this->id)->delete();
        WarehouseImportRequestDetail::query()->where('parent_id', $this->id)->delete();
        foreach ($products as $item) {
            $product = ProductImportRequestDetail::findOrFail($item['product_import_request_detail_id']);
            if ($product->qty > 0) {
                $p = new WarehouseImportRequestDetail();
                $p->product_id = $product->product_id;
                $p->product_name = $product->product_name;
                $p->model_id = $product->model_id;
                $p->model_name = $product->model_name;
                $p->unit_id = $product->unit_id;
                $p->unit_name = $product->unit_name;
                $p->brand_id = $product->brand_id;
                $p->brand_name = $product->brand_name;
                $p->code = $product->code;
                $p->qty = $product->qty;
                $p->detail_type = $product->detail_type;
                $p->product_import_request_detail_id = $product->id;
                $p->order_import_product_id = $product->order_import_product_id;
                $p->order_import_detail_id = $product->order_import_detail_id;
                $p->inland_notify_detail_id = $product->inland_notify_detail_id;
                $p->rule_inland_notify_detail_id = $product->rule_inland_notify_detail_id;
                $p->parent_id = $this->id;
                $p->save();
            }

        }
    }

    public function send() {
        $this->received_time = Carbon::now();
        $this->save();

        if ($this->product_import_request) {
            $this->product_import_request->status = 1;
            $this->product_import_request->handled_time = Carbon::now();
            $this->product_import_request->save();

            Redis::publish("ke_toan_only_".$this->warehouse_id, $this->product_import_request->activity_message);
        }

        $notifications = [];
        foreach(Warehouse::getStockerIds($this->warehouse_id) as $user) {
            $notification = [
                'url' => route("warehouseImportRequest.show", $this->id, false),
                'content' => Auth::user()->fullname." vừa tạo đề nghị nhập kho: <b>".$this->code."</b>",
                'status' => 0,
                'receiver_id' => $user,
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ];
            array_push($notifications, $notification);
        }
        Notification::insert($notifications);

        $message = [
            'url' => route("warehouseImportRequest.show", $this->id, false),
            'content' => Auth::user()->fullname." vừa tạo đề nghị nhập kho: <b>".$this->code."</b>",
            'sender_name' => Auth::user()->fullname,
            'sender_avatar' => Auth::user()->avatar,
            'status' => 0,
            'created_at' => Carbon::now()
        ];

        Redis::publish("thu_kho".$this->warehouse_id, json_encode($message));
        Redis::publish("thu_kho_only_".$this->warehouse_id, $this->activity_message);
    }

    public function getActivityMessageAttribute() {
        return json_encode([
            'id' => $this->id,
            'code' => $this->code,
            'type' => self::TYPES[$this->type],
            'requester' => $this->product_import_request ? $this->product_import_request->employee_create->fullname : '',
            'transition_type' => '',
            'warehouse' => $this->warehouse->code.' - '.$this->warehouse->name,
            'created_at' => $this->created_at,
            'received_time' => $this->received_time,
            'approved_time' => $this->approved_time,
            'change_stock_time' => $this->change_stock_time,
            'diff' => diffInTime($this->approved_time, $this->change_stock_time),
            'status' => $this->display_status,
            'data_type' => 'import',
            'remove' => $this->status == 3
        ]);
    }

    public function getDisplayStatusAttribute() {
        if ($this->change_stock_time) {
            return 'Đã hoàn thành';
        } else if ($this->approved_time) {
            return 'Đang xếp hàng';
        } else {
            return 'Đã nhận đề nghị';
        }
    }

    public function saveHistory() {
        $version = new WarehouseImportRequestVersion();
        $version->warehouse_import_request_id = $this->id;
        $version->employee_id = Auth::user() ? Auth::user()->id : config('admin');
        $version->save();
        $origin = $this->getOriginal();
        $changes = $this->getAttributes();

        foreach($changes as $key => $value) {
            if (!isset($origin[$key])) $origin[$key] = null;
            if (in_array($key, self::HISTORY_FIELDS, true) && $origin[$key] != $changes[$key]) {
                $old_value = $origin[$key];
                $new_value = $changes[$key];

                $this->createHistoryRecord($version->id, $key, $old_value, $new_value);
            }
        }

        $change = WarehouseImportRequestHistory::where('version_id', $version->id)->first();
        if (!$change) $version->delete();
    }

    public function createHistoryRecord($version_id, $column_name, $old_value, $new_value) {
        // if (in_array($column_name, ['approved_time', 'received_time', 'handled_time', 'rejected_time'])) {
        //     $old_value = $old_value ? Carbon::parse($old_value)->format('d/m/Y H:i') : '';
        //     $new_value = $new_value ? Carbon::parse($new_value)->format('d/m/Y H:i') : '';
        // }
        $history = new WarehouseImportRequestHistory();
        $history->version_id = $version_id;
        $history->column_name = $column_name;
        $history->old_value = $old_value;
        $history->new_value = $new_value;
        $history->warehouse_import_request_id = $this->id;
        $history->save();
    }
}
