<?php

namespace App\Model\Warehouse;

use App\Helpers\FilterDepartmentHelper;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Employee;
use App\Helpers\NotificationHelper;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Product;
use App\Model\Product\Unit;
use Auth;
use \Carbon\Carbon;
use App\Model\Order\ProductArrivedNotify;
use App\Model\Common\Role;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;

class JoinExportRequest extends BaseModel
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

    public const DANG_DE_NGHI = 1;
    public const CHO_DUYET = 2;
    public const DANG_TAO = 3;
    public const DANG_XUAT_KHO = 4;
    public const DA_XUAT_KHO = 5;
    public const DA_HUY = 6;
    public const DA_DE_NGHI = 7;
    public const DANG_XUAT_HANG = 8;
    public const CHO_NHAP_HANG = 9;
    public const HOAN_THANH = 10;


    public CONST STATUSES = [
        [
            'id' => self::DANG_DE_NGHI,
            'name' => 'Đang đề nghị',
            'type' => 'success'
        ],
        [
            'id' => self::CHO_DUYET,
            'name' => 'Chờ duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::DANG_XUAT_KHO,
            'name' => 'Đang xuất kho',
            'type' => 'warning'
        ],
        [
            'id' => self::DA_XUAT_KHO,
            'name' => 'Đã xuất kho',
            'type' => 'warning'
        ],
        [
            'id' => self::DA_HUY,
            'name' => 'Đã hủy',
            'type' => 'danger'
        ],
        [
            'id' => self::DA_DE_NGHI,
            'name' => 'Đã đề nghị',
            'type' => 'warning'
        ],
        [
            'id' => self::DANG_XUAT_HANG,
            'name' => 'Đang xuất hàng',
            'type' => 'warning'
        ],
        [
            'id' => self::CHO_NHAP_HANG,
            'name' => 'Chờ nhập hàng',
            'type' => 'warning'
        ],
        [
            'id' => self::HOAN_THANH,
            'name' => 'Hoàn thành',
            'type' => 'success'
        ],
    ];


    public function approver () {
        return $this->belongsTo('App\Employee', 'approver_id','id');
    }

    public function products () {
        return $this->hasMany('App\Model\Warehouse\JoinExportRequestProduct', 'parent_id','id');
    }

    public function warehouse () {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'warehouse_id','id');
    }

    public function product_export () {
        return $this->hasOne(ProductExport::class, 'join_export_request_id', 'id');
    }

    public static function getDataForEdit($id) {
        return self::where('id', $id)
            ->with([
                'products' => function($q) {
                    $q->with([
                        'recipe_products',
                        'units' => withUnits()
                    ]);
                },
                'employee_create' => withInfo(true)
            ])->firstOrFail();
    }

    public static function getDataForShow($id) {
        $data = self::where('id', $id)
            ->with([
                'products' => function($q) {
                    $q->with([
                        'recipe_products' => function ($q1) {
                            $q1->with(['product.units'])->select([
                                'join_export_request_product_recipes.*',
                                'join_export_request_product_recipes.qty as request_qty'
                            ]);
                        }
                    ]);
                },
                'employee_create' => withInfo(true)
            ])->firstOrFail();
        $data->export_request_department = $data->employee_create->info->department->name;
        $data->export_requester = $data->employee_create->fullname;
        $data->export_requester_id = $data->employee_create->id;
        $data->is_export_direct = !!$data->is_export_direct;

        return $data;
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['SO_PHIEU'] = $this->code;
        $result['GHI_CHU'] = $this->note;
        $result['CHI_TIET'] = $this->product_table;
        return $result;
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
            'approver' => withInfo(),
            'warehouse' => function($q) {
                $q->select(['id', 'code', 'name']);
            }
        ]);

        $permissions = [
            'is_all_company' => (auth()->user()->can('Xem yêu cầu xuất ghép theo tổng công ty')),
            'is_company' => auth()->user()->can('Xem yêu cầu xuất ghép theo công ty'),
            'is_department' => auth()->user()->can('Xem yêu cầu xuất ghép theo phòng ban'),
            'is_part' => auth()->user()->can('Xem yêu cầu xuất ghép theo bộ phận'),
        ];

        if ($request->type === 'all') {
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
            } else {
                $result->where('created_by', auth()->user()->id);
            }
            $result->where(function ($q) {
                $q->where('status', '!=', 3)->orWhere(function ($q1) {
                    $q1->where('status', 3)->where('created_by', auth()->user()->id);
                });
            });
        } else if ($request->type == 'accounting') {
            $result = $result->where('company_id', Auth::user()->info->company_id)
				->where('status', '!=', 6)->where('status', '!=', 3);
        } else if ($request->type == 'for_approve') {
            $result = $result->where('company_id', Auth::user()->info->company_id)
				->where('status', '=', 2);
        } else $result = $result->where('created_by', Auth::user()->id);

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->department)) {
            $result = $result->where('department_id', $request->department);
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->warehouse)) {
            $result = $result->where('warehouse_id', $request->warehouse);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->productName)) {
            $ids = JoinExportRequestProduct::where('product_name', 'like', '%'.$request->productName.'%')->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', array_unique($ids));
        }

        if (!empty($request->productCode)) {
            $ids = JoinExportRequestProduct::where('code', 'like', '%'.$request->productCode.'%')->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', array_unique($ids));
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
        $result = $result->where(function ($q) {
            $q->where('created_by', Auth::user()->id)
                ->orWhere('status','!=',3);
        });

        return $result;
    }

    public function generateCode() {
        $this->code = "YCXG-".generateCode(5, $this->id);
        $this->save();
    }

    public function syncProducts($products) {
        JoinExportRequestProductRecipe::where('join_export_request_id', $this->id)->delete();
        JoinExportRequestProduct::where('parent_id', $this->id)->delete();
        foreach($products as $p) {
            $product = Product::find($p['product_id']);
            $unit = Unit::find($p['unit_id']);
            $request_product = new JoinExportRequestProduct();
            $request_product->parent_id = $this->id;
            $request_product->product_id = $p['product_id'];
            $request_product->product_name = $product->name;
            $request_product->code = $product->code;
            $request_product->model_id = $product->model_id;
            $request_product->model_name = $product->model->name;
            $request_product->brand_id = $product->brand_id;
            $request_product->brand_name = $product->brand->name;
            $request_product->unit_id = $unit->id;
            $request_product->unit_name = $unit->name;
            $request_product->qty = $p['qty'];
            $request_product->unit_coefficient = Product::getUnitCoefficient($p['product_id'], $p['unit_id']);
            $request_product->save();

            foreach($p['recipe_products'] as $rp) {
                $product = Product::find($rp['product_id']);
                $unit = Unit::find($rp['unit_id']);
                $recipe = new JoinExportRequestProductRecipe();
                $recipe->join_export_request_id = $this->id;
                $recipe->parent_id = $request_product->id;
                $recipe->product_id = $rp['product_id'];
                $recipe->product_name = $product->name;
                $recipe->code = $product->code;
                $recipe->model_id = $product->model_id;
                $recipe->model_name = $product->model->name;
                $recipe->brand_id = $product->brand_id;
                $recipe->brand_name = $product->brand->name;
                $recipe->unit_id = $unit->id;
                $recipe->unit_name = $unit->name;
                $recipe->qty = $rp['qty'];
                $recipe->base_qty = $rp['base_qty'];
                $recipe->unit_coefficient = Product::getUnitCoefficient($rp['product_id'], $rp['unit_id']);
                $recipe->base_unit_id = $product->units_info[0]->unit_id;
                $recipe->base_unit_name = $product->units_info[0]->name;
                $recipe->save();
            }
        }
    }

    public function canEdit() {
        return $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public function canDelete() {
        return $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public function canView() {
        if (Auth::user()->info->company_id == $this->company_id) return true;
        if ($this->created_by == Auth::user()->id) return true;
        return false;
    }

    public function canApprove() {
        if (!auth()->user()->can('Kế toán kho')) return false;
        if ($this->status != 2) return false;
        if (Auth::user()->info->company_id != $this->company_id) return false;
        return true;
    }

    public function send() {
        // $notifications = [];
        // foreach(Employee::withPermission('Kế toán kho', Auth::user()->info->company_id) as $user) {
        //     $notification = [
        //         'url' => route("joinExportRequest.show", $this->id, false),
        //         'content' => Auth::user()->fullname." vừa tạo yêu cầu xuất ghép: <b>".$this->code."</b>",
        //         'status' => 0,
        //         'receiver_id' => $user,
        //         'created_by' => Auth::user()->id,
        //         'created_at' => Carbon::now(),
        //         'updated_at' => Carbon::now()
        //     ];
        //     array_push($notifications, $notification);
        // }
        // Notification::insert($notifications);

        // $message = [
        //     'url' => route("joinExportRequest.show", $this->id, false),
        //     'content' => Auth::user()->fullname." vừa tạo yêu cầu xuất ghép: <b>".$this->code."</b>",
        //     'sender_name' => Auth::user()->fullname,
        //     'sender_avatar' => Auth::user()->avatar,
        //     'status' => 0,
        //     'created_at' => Carbon::now()
        // ];

        // Redis::publish("ke_toan_kho".$this->warehouse_id, json_encode($message));

        $content = "Bạn có yêu cầu xuất ghép cần duyệt từ " . auth()->user()->fullname;
        $url = route("joinExportRequest.show", $this->id, false);
        NotificationHelper::sendNotifyWithPermission('Kế toán kho', $url, $content);
    }

    public function approve() {
        $this->status = 1;
        $this->approver_id = Auth::user()->id;
        $this->approved_time = Carbon::now();
        $this->save();

        $notification = new Notification();
        $notification->url = route("joinExportRequest.show", $this->id, false);
        $notification->content = Auth::user()->fullname.' vừa duyệt yêu cầu xuất ghép: <b>'.$this->code.'</b>';
        $notification->status = 0;
        $notification->receiver_id = $this->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_".$this->created_by, messageFromNotification($notification));
    }
}
