<?php

namespace App\Model\Common;

use App\BaseModel;
use App\Employee;
use App\Http\Traits\RegulationTrait;
use Auth;

class Part extends BaseModel
{
    use RegulationTrait;

    public static function boot() {
        parent::boot();

        self::saved(function($model){
            $employees = EmployeeInfo::where('part_id', $model->id)
                ->update([
                    'company_id' => $model->department->company_id,
                    'department_id' => $model->department_id,
                ]);
        });
    }

    public function department ()
    {
        return $this->belongsTo('App\Model\Common\Department','department_id','id');
    }

    public function part_lead() {
        return $this->belongsTo(Employee::class, 'part_lead_id', 'id');
    }

    public function lead() {
        return $this->belongsTo(Employee::class, 'part_lead_id', 'id');
    }

    public static function searchByFilter($filter) {
        $parts = Part::query()
            ->with('department.company')
            ->withCount('regulations');
        $logged_user = Auth::user();
        if (!$logged_user->isRole('Tổng giám đốc')) {
            $department_ids = Department::query()
                ->where('company_id', $logged_user->info->company_id)
                ->pluck('id')
                ->toArray();
            $parts->whereIn('department_id', $department_ids);
        }

        if (!empty($filter->name)) {
            $parts = $parts->where('name', 'like', '%'.$filter->name.'%');
        }

        if (!empty($filter->department)) {
            $parts = $parts->whereHas('department', function ($q) use ($filter) {
                $q->where('departments.id', $filter->department);
            });
        }

        if (!empty($filter->company)) {
            $parts = $parts->whereHas('department.company', function ($q) use ($filter) {
                $q->where('companies.id', $filter->company);
            });
        }

        if ($filter->status === 0 || $filter->status === '0' || !empty($filter->status)) {
            $parts = $parts->where('status', $filter->status);
        }

        if (empty($filter->get('order'))) {
            $parts = $parts->orderBy('created_at', 'DESC');
        }

        return $parts;
    }

    public static function getForSelect() {
        return self::where('status', 1)
            ->select(['id', 'name', 'department_id'])
            ->with([
                'department' => function($q) {
                    $q->select(['id', 'code', 'name']);
                }
            ])
            ->orderBy('name', 'ASC')
            ->get();
    }

    public static function getPartsOfCurrentUser() {
        return self::query()
            ->join('employee_manage_parts', 'employee_manage_parts.part_id', '=', 'parts.id')
            ->where('status', 1)
            ->where('employee_id', \Auth::user()->id)
            ->select(['parts.id', 'name', 'parts.department_id'])
            ->orderBy('name', 'ASC')
            ->get();
    }

    public static function getMembers($id) {
        return self::where('parts.id', $id)
            ->leftJoin('employee_infos', 'parts.id', '=', 'employee_infos.part_id')
            ->leftJoin('employees', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id as id'])->pluck('id')->toArray();
    }
}
