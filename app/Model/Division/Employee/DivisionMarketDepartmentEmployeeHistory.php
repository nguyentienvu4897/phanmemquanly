<?php

namespace App\Model\Division\Employee;

use App\BaseModel;
use App\Employee;
use App\Model\Common\Province;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DivisionMarketDepartmentEmployeeHistory extends BaseModel
{
    protected $guarded = [];
    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            if (auth()->user()) {
                $model->company_id = auth()->user()->info->company_id;
                $model->part_id = auth()->user()->info->part_id;
                $model->created_by = auth()->user()->id;
                $model->save();
            }
        });
    } 

	public const DANG_TAO = 1;
	public const DA_DUYET = 2;
	public const DA_HUY = 3;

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
        [
            'id' => 5,
            'name' => 'Hủy',
            'type' => 'danger'
        ],
    ];

    public function employees() {
        return $this->hasMany(DivisionMarketEmployeeHistory::class, 'parent_id');
    }

    /**
     * @return BelongsTo
     */
    public function approve_created()
    {
        return $this->belongsTo('App\Employee', 'approved_by', 'id');
    }


    public function department()
    {
        return $this->belongsTo('App\Model\Common\Department', 'division_department_id');
    }

    public function generateCode() {
        $this->code = auth()->user()->info->company->code . "_PCTTNV_" . generateCode(5, $this->id);
        $this->save();
    }

    public function canEdit() {
        return $this->status == 1 && $this->created_by == auth()->user()->id;
    }


    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if (Auth::user()->id == $this->approved_by) return true;
        if (Auth::user()->can('Xem phân chia thị trường nhân viên theo tổng công ty')) return true;
        if (Auth::user()->can('Xem phân chia thị trường nhân viên theo công ty') && Auth::user()->info->company_id == $this->company_id) return true;
        return false;
    }

    public function synEmployees($employees) {
        DivisionMarketEmployeeHistory::where('parent_id', $this->id)->delete();
        DivisionMarketEmployeeProvinceHistory::where('division_market_department_employee_id', $this->id)->delete();
        DivisionMarketEmployeeProvinceVehicleHistory::where('division_market_department_employee_id', $this->id)->delete();
        foreach ($employees as $e) {
            $info = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
                ->leftJoin('departments', 'employee_infos.department_id', '=', 'departments.id')
                ->select(['employees.id as employee_id','employee_infos.code',  'employee_infos.fullname as name', 'departments.code as department_code', 'employee_infos.part_id', 'employee_infos.department_id', 'employee_infos.company_id'])
                ->where('employees.status', 1)
                ->where('employees.id', $e['employee_id'])
                ->first();
            $emp = new DivisionMarketEmployeeHistory();
            $emp->parent_id = $this->id;
            $emp->employee_id = $e['employee_id'];
            $emp->fullname = (object_get($info, 'department_code') || object_get($info, 'name'))  ? object_get($info, 'department_code') . ' - ' . object_get($info, 'name') : '';
            $emp->save();
            foreach ($e['provinces'] as $p) {
                $province = Province::find($p['province_id']);
                $obj_provice = new DivisionMarketEmployeeProvinceHistory();
                $obj_provice->parent_id = $emp->id;
                $obj_provice->division_market_department_employee_id = $this->id;
                $obj_provice->province_id = $p['province_id'] ?? '';
                $obj_provice->province_name = object_get($province, 'name');
                $obj_provice->in_charge = $p['in_charge'] ?? null;
                $obj_provice->save();
                if (!$p['in_charge']) {
                    foreach (($p['vehicle_manufact_ids'] ?? []) as $v) {
                        $obj_vehicle = new DivisionMarketEmployeeProvinceVehicleHistory();
                        $obj_vehicle->parent_id = $obj_provice->id;
                        $obj_vehicle->division_market_department_employee_id = $this->id;
                        $obj_vehicle->division_market_employee_id = $emp->id;
                        $obj_vehicle->vehicle_manufact_id = $v;
                        $obj_vehicle->save();
                    }
                }
            }
        }
    }

    public static function getDataForEdit($id) {
        $object = self::where('id', $id)
            ->with([
                'employees' => function ($qe) {
                    $qe->select(['*', 'fullname as name'])
                        ->with([
                        'provinces' => function($q) {
                            $q->with([
                                'province',
                                'vehicles' => function ($q) {
                                    $q->with('vehicle');
                                }
                            ]);
                        }
                    ]);
                }
            ])
            ->first();

        foreach ($object->employees ?? [] as $e) {
            foreach ($e->provinces ?? [] as $p) {
                $vehicle_manufact_ids = [];
                $vehicle_manufact_name = [];
                if (object_get($p, 'vehicles')) {
                    foreach (object_get($p, 'vehicles') as $v) {
                        $vehicle_manufact_ids[] = $v->vehicle_manufact_id;
                        $vehicle_manufact_name[] = $v->vehicle->name;
                    }
                }
                $p->vehicle_manufact_ids =  $vehicle_manufact_ids;
                $p->vehicle_manufact_name =  implode(', ', $vehicle_manufact_name);
            }
        }
        return $object;
    }
}
