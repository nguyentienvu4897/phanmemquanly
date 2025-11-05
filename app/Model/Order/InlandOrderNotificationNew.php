<?php

namespace App\Model\Order;
use App\BaseModel;
use Auth;
use App\Product;
use DB;
use App\Employee;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use Carbon\Carbon;

class InlandOrderNotificationNew extends BaseModel
{
    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            if (\Auth::user()) {
                $model->company_id = \Auth::user()->info->company_id;
                $model->department_id = \Auth::user()->info->department_id;
                $model->part_id = \Auth::user()->info->part_id;
                $model->save();
            }
        });
    }

    public function requests() {
        return $this->hasMany('App\Model\Order\InlandOrderRequestNew', 'inland_order_notification_new_id', 'id');
    }

    public function brand() {
        return $this->belongsTo('App\Model\Product\Brand', 'brand_id', 'id');
    }

    public function manufacture() {
        return $this->belongsTo('App\Model\Product\Manufacture', 'manufacture_id', 'id');
    }

    public static function getDataForSummary($id) {
        $notification = self::where('id', $id)
            ->with([
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                },
                'manufacture' => function($q) {
                    $q->with([
                        'deputy' => withInfo()
                    ]);
                },
                'employee_create' => withInfo()
            ])
            ->firstOrFail();
        $requests = InlandOrderRequestNew::where('inland_order_notification_new_id', $id)->where('status', 1)->pluck('id')->toArray();
        $data = InlandOrderRequestNewProduct::from('inland_order_request_new_products as p')
            ->whereIn('p.parent_id', $requests)
            ->with([
                'order_request' => function($q) {
                    $q->select(['id', 'code', 'created_by'])
                        ->with([
                            'employee_create' => withInfo(true)
                        ]);
                },
                'customers' => function ($q) {
                    $q->with(['customer'])->where('status', 1);
                },
                'product' => function($q) {
                    $q->select(['id', 'english_name', 'name', 'code', 'min_buy_qty', 'manufacture_id', 'origin_id'])
                        ->with([
                            'manufacture', 'origin'
                        ]);
                },
                'unit' => function($q) {
                    $q->select(['id', 'english_name', 'name']);
                },
            ])
            ->leftJoin('product_units as pu', function($join) {
                $join->on('pu.product_id', '=', 'p.product_id')
                    ->on('pu.unit_id', '=', 'p.unit_id');
            })
            ->select(['p.*', 'pu.unit_coefficient'])
            ->get();
        foreach ($data as $key => $product) {
            if (count($product->customers) == 0 && ($product->order_company_qty == 0 || $product->status == 0)) {
                $data->forget($key);
                continue;
            }
            foreach($product->customers as $customer) {
                $customer->customer_code = $customer->customer->code;
                $customer->request_note = $customer->note;
            }
        }
        $notification->data = $data->values();

        return [
            'order_notifications' => [$notification],
            'notification' => $notification,
            'brand' => $notification->brand,
            'manufacture' => $notification->manufacture,
            'approver' => $notification->manufacture->deputy,
            'type' => $notification->type
        ];
    }

    public static function getDataForOrderRequest($brand_id = null, $manufacture_id = null) {
        $query = self::query()->where('expired_date', '>=', date('Y-m-d'))
            ->where('status', 2)
            ->with([
                'employee_create' => withInfo(),
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                },
                'manufacture' => function($q) {
                    $q->select(['id', 'name']);
                }
            ]);
        if ($brand_id) {
            $query->where('brand_id', $brand_id);
        }
        if ($manufacture_id) {
            $query->where('manufacture_id', $manufacture_id);
        }
        return $query->get();
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
            'brand' => function($query) {
                $query->select(['id', 'name']);
            },
            'manufacture' => function($q) {
                $q->select(['id', 'name']);
            },
            'requests' => function($q) {
                $q->select(['id', 'inland_order_notification_new_id', 'status', 'created_by']);
            }
        ]);
        $assign_histories = AssignHistory::where(['company_id'=>auth()->user()->info->company_id, 'buy_employee_id'=>auth()->user()->id])->whereNull('employee_date_to')->get();
        $ids = [];
        foreach ($assign_histories as $item) {
            $parent_ids = self::where('brand_id', $item->brand_id)->where('manufacture_id', $item->manufactures_id)->pluck('id')->toArray();
            foreach ($parent_ids as $parent_id) {
                if (!in_array($parent_id, $ids)) {
                    $ids[] = $parent_id;
                }
            }
        }
        $departments = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)->pluck('department_id')->toArray();

        if ($request->_type == 'all') {
            if (auth()->user()->can('Xem luồng mua trong nước theo tổng công ty')) {
            } else if (auth()->user()->can('Xem luồng mua trong nước theo công ty')) {
                $result = $result->where('company_id', auth()->user()->info->company_id);
            } else if (auth()->user()->can('Xem luồng mua trong nước theo phòng ban')) {
                $result = $result->whereIn('department_id', $departments);
            } else {
                $result = $result->where(function($sql) use ($ids) {
                    $sql->whereIn('id', $ids)->orWhere('created_by', auth()->user()->id);
                });
            }
        } else if (Auth::user()->can('Tổng hợp đặt hàng trong nước')) {
            $result = $result->whereIn('id', $ids);
            if (!$request->status) {
                $result = $result->where(function ($sql) {
                    $sql->where('status', 2)->orWhere(function ($sql2) {
                        $sql2->where('status', 2)->where('expired_date', '<', Carbon::now()->format('Y-m-d'));
                    });
                });
            }
        } else {
            $result = $result->where(function($sql) use ($ids) {
                $sql->whereIn('id', $ids)->orWhere('created_by', auth()->user()->id);
            });
        }

        if (!empty($request->status)) {
            if ($request->status == 4){
                // lấy all trạng thái
            } else if ($request->status == 5) {
                $result = $result->where('status', 2)->where('expired_date', '<', Carbon::now()->format('Y-m-d'));
            } else if ($request->status == 2) {
                $result = $result->where('status', 2)->where('expired_date', '>=', Carbon::now()->format('Y-m-d'));
            } else {
                $result = $result->where('status', $request->status);
            }
        }

        if (!empty($request->type)) {
            $result = $result->where('type', $request->type);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->department)) {
            $result = $result->whereIn('created_by', Department::getMembers($request->department));
        }

        if (!empty($request->company)) {
            $result = $result->whereIn('created_by', Company::getMembers($request->company));
        }

        if (!empty($request->brand)) {
            $result = $result->where('brand_id', $request->brand);
        }

        if (!empty($request->manufacture)) {
            $result = $result->where('manufacture_id', $request->manufacture);
        }

        if(!empty($request->startDate)) {
            $result = $result->where('expired_date', '>=', $request->startDate);
        }

        if(!empty($request->endDate)) {
            $result = $result->where('expired_date', '<=', $request->endDate);
        }

        if(!empty($request->approver_id)) {
            $result = $result->where('approver_id', '=', $request->approver_id);
        }

        if(!empty($request->code)) {
            $ids = InlandOrderRequestNew::query()->where('code', 'like', "%$request->code%")->pluck('inland_order_notification_new_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if(!empty($request->order_created_by)) {
            $ids = InlandOrderRequestNew::query()->where('created_by', '=', $request->order_created_by)->pluck('inland_order_notification_new_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }


        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function getCreatedRequestsAttribute() {
        $result = [];
        foreach($this->requests as $req) {
            if ($req->created_by == Auth::user()->id) {
                array_push($result, $req);
            }
        }
        return $result;
    }

    public function getApprovedRequestsAttribute() {
        $result = [];
        foreach($this->requests as $req) {
            if ($req->status == 1) {
                array_push($result, $req);
            }
        }
        return $result;
    }

    public function getIsClosedAttribute() {
        return $this->status != 2 || $this->expired_date < date('Y-m-d');
    }

    public function canEdit() {
        $assign_history = AssignHistory::where([
            'company_id'=>$this->employee_create->info->company_id,
            'brand_id'=>$this->brand_id,
            'manufactures_id'=>$this->manufacture_id
            ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();
        if ($assign_history) {
            if (Auth::user()->id == $assign_history->buy_employee_id && $this->status == 2) return true;
        }
        return false;
    }

    public function canResponse() {
        return $this->status == 2 && $this->created_by != Auth::user()->id && $this->expired_date >= date('Y-m-d');
    }

    public function canSummary() {
        if (count($this->approved_requests) == 0) return false;
        $assign_history = AssignHistory::where([
            'company_id'=>$this->employee_create->info->company_id,
            'brand_id'=>$this->brand_id,
            'manufactures_id'=>$this->manufacture_id
            ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();
        if ($assign_history) {
            if ((Auth::user()->id == $assign_history->buy_employee_id || auth()->user()->hasRole('Super Admin')) && $this->status == 2) return true;
        }
        return false;
    }
}
