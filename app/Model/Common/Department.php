<?php

namespace App\Model\Common;

use App\BaseModel;
use App\Http\Traits\RegulationTrait;
use DB;
use App\Employee;
use Auth;

class Department extends BaseModel
{
    use RegulationTrait;

    public function parts() {
        return $this->hasMany('App\Model\Common\Part','department_id','id');
    }

    public function teams() {
        return $this->hasMany('App\Model\Common\Team','department_id','id');
    }

    public function members() {
        return $this->hasMany(EmployeeInfo::class,'department_id','id');
    }

    public function company() {
        return $this->belongsTo('App\Model\Common\Company','company_id','id');
    }

    public function department_lead() {
        return $this->belongsTo(Employee::class, 'department_lead_id', 'id');
    }

    public function lead() {
        return $this->belongsTo(Employee::class, 'department_lead_id', 'id');
    }

    public function group() {
        return $this->belongsTo(DepartmentGroup::class,'group_id');
    }

    public function canDelete() {
        $employee_count = EmployeeInfo::where('department_id', $this->id)->count();
        if ($employee_count > 0) return false;
        $part_count = Part::where('department_id', $this->id)->count();
        if ($part_count > 0) return false;
        $team_count = Team::where('department_id', $this->id)->count();
        if ($team_count > 0) return false;
        return true;
    }

    // Lấy danh sách phòng ban để thống kê trên dashboard
    public static function topSaleReport($startDate, $endDate, $company, $sort, $department = null) {
        $select = ["departments.name as col_1"];
        $select_union = ["departments.name as col_1"];
        $group = ["departments.name"];
        if (!empty($company)) {
            array_push($select, "departments.email as col_2");
            array_push($select_union, "departments.email as col_2");
            array_push($group, "departments.email");
        } else {
            array_push($select, "companies.name as col_2");
            array_push($select_union, "companies.name as col_2");
            array_push($group, "companies.name");
        }

        // sort = 1: sắp xếp theo sl báo giá
        // sort = 2: sắp xếp theo doanh số
        if ($sort == 1) {
            array_push($select, DB::raw("COUNT(*) as col_3"));
            array_push($select_union, DB::raw("COUNT(*) as col_3"));
        } else {
            array_push($select, DB::raw("SUM(quotations.total_cost) as col_3"));
            array_push($select_union, DB::raw("SUM(firm_quotations.total_cost) as col_3"));
        }

        $data = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->leftJoin('departments', 'departments.id', '=', 'employee_infos.department_id')
            ->leftJoin('companies', 'departments.company_id', '=', 'companies.id')
            ->leftJoin('quotations', 'employees.id', '=', 'quotations.created_by')
            ->select($select)
            ->where('quotations.status', '!=', 0)
            ->where('quotations.created_by', '!=', config('admin'));

        $data_union = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->leftJoin('departments', 'departments.id', '=', 'employee_infos.department_id')
            ->leftJoin('companies', 'departments.company_id', '=', 'companies.id')
            ->leftJoin('firm_quotations', 'employees.id', '=', 'firm_quotations.created_by')
            ->select($select_union)
            ->where('firm_quotations.status', '!=', 0)
            ->where('firm_quotations.status', '!=', 3)
            ->where('firm_quotations.created_by', '!=', config('admin'));

        if (!empty($company)) {
            $data = $data->where('departments.company_id', $company);
            $data_union = $data_union->where('departments.company_id', $company);
        }

        if (!empty($department)) {
            $data = $data->where('departments.id', $department);
            $data_union = $data_union->where('departments.id', $department);
        }

        if (!empty($startDate)) {
            $data = $data->where('quotations.created_at', '>=', $startDate);
            $data_union = $data_union->where('firm_quotations.created_at', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $data = $data->where('quotations.created_at', '<=', $endDate);
            $data_union = $data_union->where('firm_quotations.created_at', '<=', $endDate);
        }
        $data = $data->groupBy($group);
        $data_union = $data_union->groupBy($group);

        $data = $data->unionAll($data_union);

        return DB::query()->fromSub($data, 'p_pn')
            ->select(['col_1', 'col_2', DB::raw('SUM(col_3) as col_3'),])
            ->groupBy(["col_2"])
            ->orderBy('col_3', 'DESC')
            ->take(10)->get();

//        $data = $data->groupBy($group)
//            ->orderBy('col_3', 'DESC')
//            ->take(10)->get();
//
//        return $data;
    }

    public static function searchByFilter($filter) {
        $departments = Department::with(['company'])->withCount('regulations');
        $logged_user = Auth::user();

        if ($logged_user->isRole('Tổng giám đốc')) {
            if (!empty($filter->company))
                $departments = $departments->where('company_id', '=', $filter->company);
        } else {
            $departments = $departments->where('company_id', '=', $logged_user->info->company_id);
        }

        if (!empty($filter->name)) {
            $departments = $departments->where('name', 'like', '%'.$filter->name.'%');
        }

        if (!empty($filter->telephone)) {
            $departments = $departments->where('telephone', 'like', '%'.$filter->telephone.'%');
        }

        if (!empty($filter->email)) {
            $departments = $departments->where('email', 'like', '%'.$filter->email.'%');
        }

        if ($filter->status === 0 || $filter->status === '0' || !empty($filter->status)) {
            $departments = $departments->where('status', $filter->status);
        }

        if (empty($filter->get('order'))) {
            $departments = $departments->orderBy('created_at', 'DESC');
        }

        return $departments;
    }

    public static function getMembers($id) {
        return self::where('departments.id', $id)
            ->leftJoin('employee_infos', 'departments.id', '=', 'employee_infos.department_id')
            ->leftJoin('employees', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id as id'])->pluck('id')->toArray();
    }

    // Lấy danh sách phòng ban đang hoạt động
    public static function getForSelect($is_company_current = false) {
        $query = self::where('status', 1)
        ->select(['id', 'name', 'code', 'company_id'])
        ->orderBy('name', 'ASC');
        if ($is_company_current) {
            $query->where('company_id', auth()->user()->info->company_id);
        }
        return $query->get();
    }

    // Lấy danh sách phòng ban kể cả những phòng đã đóng
    public static function getForSelectAll($is_company_current = false) {
        $query = self::select(['id', 'name', 'code', 'company_id'])
        ->orderBy('name', 'ASC');
        if ($is_company_current) {
            $query->where('company_id', auth()->user()->info->company_id);
        }
        return $query->get();
    }

    public static function getForPerSelect($is_company_current = false) {
        $info = auth()->user()->info;
        $departments = EmployeeManageDepartment::query()
                ->select(['departments.id', 'departments.name', 'departments.code', 'departments.company_id'])
                ->join('departments', 'departments.id', '=', 'employee_manage_departments.department_id')
                ->where('employee_manage_departments.employee_id', auth()->user()->id)
                ->where('departments.status', 1)
                ->where('employee_manage_departments.company_id', $info->company_id)->get();
        return $departments;
    }
}
