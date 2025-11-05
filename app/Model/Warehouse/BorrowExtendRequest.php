<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use Auth;
use \Carbon\Carbon;
use App\Employee;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Product\Unit;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;

class BorrowExtendRequest extends BaseModel
{

    public function product_export_request () {
        return $this->belongsTo('App\Model\Warehouse\ProductExportRequest', 'product_export_request_id','id');
    }

    public function approver () {
        return $this->belongsTo('App\Employee', 'approver_id','id');
    }

    public function manager_approver () {
        return $this->belongsTo('App\Employee', 'manager_approver_id','id');
    }

    public static function getDataForShow($id) {
        $result = self::where('id', $id)
            ->with([
                'employee_create' => withInfo(),
                'product_export_request' => function($q) {
                    $q->select(['id', 'code'])
                    ->with([
                        'products' => function($q1) {
                            $q1->where('need_export', true);
                        },
                    ]);
                },
            ])
            ->firstOrFail();
        return $result;
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(true),
            'approver' => withInfo(),
            'product_export_request' => function($q) {
                $q->select(['id', 'code']);
            },
        ]);

        $permissions = [
            'is_all_company' => Auth::user()->can('Xem phiếu hàng mượn theo tổng công ty'),
            'is_company' => Auth::user()->can('Xem phiếu hàng mượn theo công ty'),
            'is_department' => Auth::user()->can('Xem phiếu hàng mượn theo phòng ban'),
        ];
        if ($request->type == 'all') {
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
            } else {
                $result->where('created_by', auth()->user()->id);
            }
            $result->where(function ($q) {
                $q->where('status', '!=', 3)->orWhere(function ($q1) {
                    $q1->where('status', 3)->where('created_by', auth()->user()->id);
                });
            });
        } if ($request->type == 'accounting' && Auth::user()->can('Kế toán kho')) {
            $result = $result->where('company_id', auth()->user()->info->company_id );
        } elseif ($request->type == 'for-approve'){
            if (Auth::user()->can('Kế toán kho') || Auth::user()->can('Ban giám đốc duyệt hàng mượn') || Auth::user()->can('Trưởng phòng duyệt hàng mượn')) {
                if (Auth::user()->can('Kế toán kho')) {
                    $result = $result->orWhere(function ($q) {
                        $q->where('status', 2)->where('company_id', auth()->user()->info->company_id );
                    });
                }
                if (Auth::user()->can('Trưởng phòng duyệt hàng mượn')) {
                    $departments = EmployeeManageDepartment::query()
                                ->where('employee_id', auth()->user()->id)
                                ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
                    $result = $result->orWhere(function ($q) use ($departments) {
                        $q->where('status', 4)->whereIn('department_id', $departments);
                    });
                }
                if (Auth::user()->can('Ban giám đốc duyệt hàng mượn')) {
                    $result = $result->orWhere(function ($q) {
                        $q->where('status', 5)->where('company_id', auth()->user()->info->company_id);
                    });
                }
            } else {
                $result = $result->where('created_by', Auth::user()->id);
            }
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->productName)) {
            $product_export_request_ids = ProductExportRequestDetail::query()
                ->where('product_name', 'like', '%'.$request->productName.'%')
                ->pluck('parent_id')->toArray();

            $result = $result->whereIn('product_export_request_id', $product_export_request_ids);
        }

        if (!empty($request->modelName)) {
            $product_export_request_ids = ProductExportRequestDetail::query()
                ->where('model_name', 'like', '%'.$request->modelName.'%')
                ->pluck('parent_id')->toArray();

            $result = $result->whereIn('product_export_request_id', $product_export_request_ids);
        }

        if (!empty($request->product_export_request)) {
            $ids = ProductExportRequest::where('code', 'like', '%'.$request->product_export_request.'%')->pluck('id')->toArray();
            $result = $result->whereIn('product_export_request_id', $ids);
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

        $result = $result->where('company_id', Auth::user()->info->company_id);

        return $result;
    }

    public function generateCode() {
        $this->code = "PGHHM-".generateCode(5, $this->id);
        $this->save();
    }

    public function canView() {
        if (Auth::user()->can('Kế toán kho')) return true;
        if (Auth::user()->can('Ban giám đốc duyệt hàng mượn')) return true;
        if (Auth::user()->can('Trưởng phòng duyệt hàng mượn')) {
            $departments = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();

            return in_array($this->department_id, $departments);
        }
        if ($this->created_by == Auth::user()->id) return true;
        return false;
    }

    public function canApprove() {
        return $this->status == 2 && Auth::user()->can('Kế toán kho');
    }

    public function canBGDApprove() {
        return $this->status == 5 && Auth::user()->can('Ban giám đốc duyệt hàng mượn');
    }

    public function canTPApprove() {
        $departments = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();
        return $this->status == 4 && Auth::user()->can('Trưởng phòng duyệt hàng mượn') && in_array($this->department_id, $departments);
    }

    public function approve($status) {
        if ($status == 2) {
            $this->status = 1;
            $this->approver_id = Auth::user()->id;
            $this->approved_time = Carbon::now();
            $this->save();
            $this->product_export_request->return_date = $this->new_return_date;
            $this->product_export_request->save();

            $notification = new Notification();
            $notification->url = route("borrowExtendRequest.show", $this->id, false);
            $notification->content = Auth::user()->fullname.' vừa duyệt yêu cầu gia hạn hàng mượn: <b>'.$this->code.'</b>';
            $notification->status = 0;
            $notification->receiver_id = $this->created_by;
            $notification->created_by = Auth::user()->id;
            $notification->save();

            Redis::publish("user_notification_".$this->created_by, messageFromNotification($notification));
        } elseif ($status == 4) {
            if ($this->checkSwitchApprove()) {
                $this->status = 5;
            } else {
                $this->status = 2;
            }
            $this->manager_approver_id = Auth::user()->id;
            $this->manager_approved_time = Carbon::now();
            $this->save();
            $this->send();
        } elseif ($status == 5) {
            $this->status = 2;
            $this->board_of_manager_approver_id = Auth::user()->id;
            $this->board_of_manager_approved_time = Carbon::now();
            $this->save();
            $this->send();
        }
    }

    public function send() {
        if ($this->status == 2) {
            foreach(Employee::withPermission('Kế toán kho') as $user) {
                $notification = Notification::create([
                    'url' => route("borrowExtendRequest.show", $this->id, false),
                    'content' => "Phiếu yêu cầu gia hạn hàng mượn cần duyệt: <b>".$this->code."</b>",
                    'status' => 0,
                    'receiver_id' => $user,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]);

                Redis::publish("user_notification_".$user, messageFromNotification($notification));
            }
        }
        if ($this->status == 5) {
            foreach(Employee::withPermission('Ban giám đốc duyệt hàng mượn') as $user) {
                $notification = Notification::create([
                    'url' => route("borrowExtendRequest.show", $this->id, false),
                    'content' => "Phiếu yêu cầu gia hạn hàng mượn cần duyệt: <b>".$this->code."</b>",
                    'status' => 0,
                    'receiver_id' => $user,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]);
                Redis::publish("user_notification_".$user, messageFromNotification($notification));
            }
        }
    }

    // Kiểm tra chuyển duyệt gia hạn hàng mượn
    public function checkSwitchApprove() {
        $switch = false;
        $total_amount = 0;
        if ($this->status != 5) {
            if ($this->product_export_request && $this->product_export_request->products) {
                foreach ($this->product_export_request->products as $product) {
                    $total_amount += (($product->base_exported_qty - $product->borrow_returned_qty) * $product->price);
                }
                $borrow_limit_value = auth()->user()->info->company->borrow_limit_value;
                if ($total_amount > $borrow_limit_value) {
                    $switch = true;
                }
            }
        }
        return $switch;
    }
}
