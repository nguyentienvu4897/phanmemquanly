<?php

namespace App\Model\Assign;

use App\BaseModel;
use App\Model\Order\AssignDepartmentBallot\AssignDepartmentBallot;
use App\Model\Order\AssignDepartmentBallot\AssignDepartmentManufacture;
use Illuminate\Database\Eloquent\Model;
use Auth;
use Illuminate\Support\Facades\DB;

class AssignEmployeeBallot extends BaseModel {

    protected $guarded = [];
    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $model->company_id = auth()->user()->info->company_id;
            $model->department_id = auth()->user()->info->department_id;
            $model->part_id = auth()->user()->info->part_id;
            $model->save();
        });
    }

    public const DANG_TAO = 1;
	public const DA_DUYET = 2;
	public const DA_HUY = 6;

    public CONST STATUSES = [
        [
            'id' => 1,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => 2,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
    ];

    /**
     * @return BelongsTo
     */
    public function approve_created()
    {
        return $this->belongsTo('App\Employee', 'approved_by', 'id');
    }

    public function generateCode() {
        $this->code = auth()->user()->info->company->code . ".PCNPTH.".generateCode(5, $this->id);
        $this->save();
    }

    public function brands() {
        return $this->hasMany('App\Model\Assign\AssignEmployeeBrand', 'assign_employee_ballot_id', 'id');
    }

    public static function searchByFilter($request)
    {
        $query = self::query();
        $logged_user = auth()->user();

        if ($request->type == 'all') {
            if ($logged_user->hasPermissionTo('Xem phiếu phân công nhân viên phụ trách theo tổng công ty')) {
            } else if ($logged_user->hasPermissionTo('Xem phiếu phân công nhân viên phụ trách theo công ty')) {
                $query->whereHas('employee_create.info', function ($q) use ($logged_user) {
                    $q->where('company_id', $logged_user->info->company_id);
                });
            } else {
                $query->where('created_by', $logged_user->id);
            }
            $query->where(function ($q) {
                $q->where('status', '!=', self::DANG_TAO)->orWhere(function ($q1) {
                    $q1->where('status', self::DANG_TAO)->where('created_by', auth()->user()->id);
                });
            });
        } else {
            $query->where('created_by', $logged_user->id);
        }


        if (!empty($request->startDate)) {
            $query->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $query->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        if (!empty($request->brands)) {
            $query->whereHas('brands', function ($q) use ($request) {
                $q->whereIn('brand_id', $request->brands);
            });
        }

        if (!empty($request->manufactures)) {
            $query->whereHas('brands.manufactures', function ($q) use ($request) {
                $q->whereIn('manufactures_id', $request->manufactures);
            });
        }

        if (!empty($request->buy_employee_id)) {
            $query->whereHas('brands.manufactures', function ($q) use ($request) {
                $q->where('buy_employee_id', $request->buy_employee_id);
            });
        }

        if (!empty($request->brand_employee_id)) {
            $query->whereHas('brands.manufactures', function ($q) use ($request) {
                $q->where('brand_employee_id', $request->brand_employee_id);
            });
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        return $query;
    }

    public static function getDataForEmployee($department_id) {
        $objects = self::with([
                'brands' => function($q) {
                    $q->with(['manufactures']);
                },
                'employee_create'=> withInfo(true),
            ])
            ->where('department_in_charge_id', $department_id)
            ->select(['*'])
            ->get();
        $data = [];
        if ($objects->count() < 1) {
            return $data;
        }
        foreach ($objects as $o) {
            foreach ($o->brands ?? [] as $k => $b) {
                $data[$k]['brand_id'] = $b->brand_id;
                foreach ($b->manufactures ?? [] as $km => $m) {
                    $data[$k]['manufactures_id'][$km] = $m->manufactures_id;
                }
            }
        }
		return $data;
    }

    public static function getDataChecking($department_id) {
        $objects = AssignDepartmentBallot::select(
            'assign_department_ballots.status',
            'assign_department_ballots.approved_time',
            'assign_department_manufactures.brand_id',
            'assign_department_manufactures.manufactures_id',
            'assign_department_manufactures.buy_department_id',
            'assign_department_manufactures.brand_department_id',
            'assign_department_manufactures.brand_department_name',
            'assign_department_manufactures.buy_department_name',
            'assign_department_manufactures.assign_department_ballot_id'
        )
        ->join('assign_department_brands', 'assign_department_brands.assign_department_ballot_id', '=', 'assign_department_ballots.id')
        ->join('assign_department_manufactures', 'assign_department_manufactures.assign_department_brand_id', '=', 'assign_department_brands.id')
        ->whereNotExists(function ($query) {
            $query->select(DB::raw(1))
                ->from('assign_department_ballots as adb1')
                ->join('assign_department_brands as adbr1', 'adbr1.assign_department_ballot_id', '=', 'adb1.id')
                ->join('assign_department_manufactures as adm1', 'adm1.assign_department_brand_id', '=', 'adbr1.id')
                ->whereColumn('assign_department_manufactures.brand_id', '=', 'adm1.brand_id')
                ->whereColumn('assign_department_manufactures.manufactures_id', '=', 'adm1.manufactures_id')
                ->whereColumn('assign_department_ballots.approved_time', '<', 'adb1.approved_time');
        })
        ->where('assign_department_ballots.status', AssignDepartmentBallot::DA_DUYET)
        ->get();

        $data = [];
        if ($objects->count() < 1) {
            return $data;
        }
        $m = [];
        $assign_department_ballot_id = [];
        foreach ($objects as $o) {
            if ($o->buy_department_id == $department_id || $o->brand_department_id == $department_id) {
                $data[] = $o->brand_id;
                $m[] = $o->manufactures_id;
                $assign_department_ballot_id[] = $o->assign_department_ballot_id;
            }
        }
        return [
            'brands' => $data,
            'manufactures' => $m,
            'assign_department_ballot_id' => $assign_department_ballot_id,
        ];
    }

    public function syncBrands($brands) {
        foreach ($this->brands as $brandOrigin) {
            $brandOrigin->manufactures()->delete();
        }

        $this->brands()->delete();

        foreach ($brands as $brandRequest) {
               $assignBrand = new AssignEmployeeBrand();
               $assignBrand->assign_employee_ballot_id = $this->id;
               $assignBrand->brand_id = $brandRequest['brand_id'] ?? null;
               $assignBrand->brand_name = $brandRequest['brand_name'] ?? null;
               $assignBrand->save();

               if (isset($brandRequest['manufactures'])) {
                   $assignBrand->syncManufactures($brandRequest['manufactures'], $this);
               }
        }
    }

    public function canEdit() {
        return $this->status == self::DANG_TAO && $this->created_by == auth()->user()->id;
    }
}
