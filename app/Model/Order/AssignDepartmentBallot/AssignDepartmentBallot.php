<?php

namespace App\Model\Order\AssignDepartmentBallot;
use App\BaseModel;
use App\Employee;
use App\Model\Assign\AssignEmployeeBallot;
use App\Model\Common\Company;
use App\Model\Product\Brand;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AssignDepartmentBallot extends BaseModel
{
    public const DANG_TAO = 1;
    public const CHO_DUYET = 2;
    public const DA_DUYET = 3;
    public const KHONG_DUYET = 4;

    public const STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'primary'
        ],
        [
            'id' => self::CHO_DUYET,
            'name' => 'Chờ duyệt',
            'type' => 'warning'
        ],
        [
            'id' => self::DA_DUYET,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => self::KHONG_DUYET,
            'name' => 'Không duyệt',
            'type' => 'danger'
        ],
    ];

    public function brands() {
        return $this->hasMany(AssignDepartmentBrand::class, 'assign_department_ballot_id', 'id');
    }

    public function approved() {
        return $this->belongsTo(Employee::class, 'approved_by');
    }

    public static function searchByFilter($request)
    {
        $query = self::query()->with(['brands.manufactures']);
        $logged_user = auth()->user();

        if ($logged_user->hasPermissionTo('Xem phiếu phân công phòng phụ trách theo tổng công ty')) {
        } else if ($logged_user->hasPermissionTo('Xem phiếu phân công phòng phụ trách theo công ty')) {
            $query->whereHas('employee_create.info', function ($q) use ($logged_user) {
                $q->where('company_id', $logged_user->info->company_id);
            });
        } else {
            $query->where('created_by', $logged_user->id);
        }

        if($request->type == 'waiting_approve') {
            $query->where('status', self::CHO_DUYET);
        }

        if($request->type == 'waiting_assign_employee') {
            $assignEmployeeBallots = AssignDepartmentBallot::query()->from('assign_department_ballots as adb')
                ->join('assign_department_manufactures as adm', 'adb.id', '=', 'adm.assign_department_ballot_id')
                ->where('adb.status', 3)->select('adm.brand_id', 'adm.manufactures_id')->distinct()->get()->groupBy('adm.brand_id');


            $assignEmployeeBallots = $assignEmployeeBallots->flatten()->toArray();

            $array_ids = [];
            foreach ($assignEmployeeBallots as $item) {
                $assignEmployeeBallot = AssignEmployeeBallot::query()->from('assign_employee_ballots as aeb')
                    ->join('assign_employee_manufactures as aem', 'aeb.id', '=', 'aem.assign_employee_ballot_id')
                    ->where('aeb.company_id', auth()->user()->info->company_id)
                    ->where([
                        'brand_id' => $item['brand_id'],
                        'manufactures_id' => $item['manufactures_id']
                    ])->where(function ($q) {
                        $q->whereNull('brand_employee_id')
                            ->orWhereNull('buy_employee_id');
                    });

                if(! $assignEmployeeBallot->exists()) {
                    $ids = AssignDepartmentBallot::query()->from('assign_department_ballots as adb')
                        ->join('assign_department_manufactures as adm', 'adb.id', '=', 'adm.assign_department_ballot_id')
                        ->where('adb.status', 3)->where([
                            'adm.brand_id' => $item['brand_id'],
                            'adm.manufactures_id' => $item['manufactures_id']
                        ])->select('adb.id')->pluck('id')->toArray();

                    array_push($array_ids, $ids);
                }
            }

            if(count($array_ids)) {
                $query->whereIn('id', array_merge(...$array_ids));
            }
        }


        if (!empty($request->startDate)) {
            $query->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $query->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->code)) {
            $query = $query->where('code', 'like', '%'.$request->code.'%');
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

        if (!empty($request->department_id)) {
            $query->whereHas('brands.manufactures', function ($q) use ($request) {
                $q->where('brand_department_id', $request->department_id);
            });
        }

        if (!empty($request->buy_department_id)) {
            $query->whereHas('brands.manufactures', function ($q) use ($request) {
                $q->where('buy_department_id', $request->buy_department_id);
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

    public function syncBrands($brands, $brandsCollect, $manufactureCollect, $departmentCollect) {
        foreach ($this->brands as $brandOrigin) {
            $brandOrigin->manufactures()->delete();
        }

        $this->brands()->delete();

        foreach ($brands as $brandRequest) {
                $brandName = null;

                if(@$brandRequest['brand_id']) {
                    $brandName = $brandsCollect[$brandRequest['brand_id']];
                }

               $assignBrand = new AssignDepartmentBrand();
               $assignBrand->assign_department_ballot_id = $this->id;
               $assignBrand->brand_id = @$brandRequest['brand_id'] ?? null;
               $assignBrand->brand_name = $brandName;
               $assignBrand->save();

               if (isset($brandRequest['manufactures'])) {
                   $assignBrand->syncManufactures($brandRequest['manufactures'], $this, $manufactureCollect, $departmentCollect);
               }
        }
    }

    public function canEdit() {
        return ($this->status == self::DANG_TAO || $this->status == self::KHONG_DUYET) && $this->created_by == auth()->user()->id;
    }

    public function canApprove() {
        return $this->status == self::CHO_DUYET && auth()->user()->can('Duyệt phiếu phân công phòng phụ trách thương hiệu hãng sản xuất');
    }

    public function generateCode() {
        $company = Company::query()->find(auth()->user()->info->company_id);
        $companyCode = $company ? $company->code : 'TPE';
        $this->code = $companyCode.".PCPPTH.".generateCode(5, $this->id);

        $this->save();
    }
}
