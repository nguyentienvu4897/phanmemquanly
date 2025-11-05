<?php

namespace App;

use App\Model\Accounting\AccountDetail;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\EmployeeHistory;
use App\Model\Common\EmployeeInfo;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Common\Part;
use App\Model\Common\Permission;
use App\Model\Common\Province;
use App\Model\Common\Role;
use App\Model\Sale\ContractHasQuotation;
use App\Model\Sale\CustomerRegister;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use App\Model\Sale\ServiceContractHasQuotation;
use App\Model\Warehouse\PrepickDetail;
use App\Model\Warehouse\PrepickStockDetail;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\WarehouseAccountant;
use App\Model\Warehouse\WarehouseStocker;
use App\Traits\CheckDeadlineBillAssignEmployeeTrait;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use stdClass;
use Tymon\JWTAuth\Contracts\JWTSubject;

/**
 * @property-read EmployeeInfo $info
 */
class Employee extends Authenticatable implements JWTSubject
{
    use Notifiable;
    use HasRoles;
    use CheckDeadlineBillAssignEmployeeTrait;

    protected $table = 'employees';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'email', 'password'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function info()
    {
        return $this->belongsTo('App\Model\Common\EmployeeInfo', 'employee_info_id', 'id');
    }

    public function quotations()
    {
        return $this->hasMany('App\Quotation', 'created_by', 'id');
    }

    public function getFullnameAttribute($value)
    {
        if ($this->info) return $this->info->fullname;
        return "UNKNOWN";
    }

    public function employee_create()
    {
        return $this->belongsTo('App\Employee', 'created_by', 'id');
    }

    public function employee_update()
    {
        return $this->belongsTo('App\Employee', 'updated_by', 'id');
    }

    public function departments()
    {
        return $this->belongsToMany('App\Model\Common\Department', 'App\Model\Common\EmployeeManageDepartment', 'employee_id', 'department_id');
    }

    public function parts()
    {
        return $this->belongsToMany('App\Model\Common\Part', 'App\Model\Common\EmployeeManagePart', 'employee_id', 'part_id');
    }

    public function getMoneyDebtCurrent($request)
    {
        return AccountDetail::getDebtEmployee($this->id, $request->startDate, $request->endDate);
    }


    public function getEmployeeAttribute($value)
    {
        if ($this->employee_update) return $this->employee_update;
        return $this->employee_create;
    }

    public function companies()
    {
        return $this->belongsToMany(Company::class, 'company_employees');
    }

    public function getPartMembersAttribute($value)
    {
        return Part::where('parts.id', $this->info->part_id)
            ->leftJoin('employee_infos', 'parts.id', '=', 'employee_infos.part_id')
            ->leftJoin('employees', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id as id'])->pluck('id')->toArray();
    }

    public function getDepartmentMembersAttribute($value)
    {
        $department_ids = EmployeeManageDepartment::query()
            ->where('employee_id', $this->id)
            ->pluck('department_id')
            ->toArray();
        $department_ids[] = $this->info->department_id;
        return Department::query()
            ->whereIn('departments.id', $department_ids)
            ->leftJoin('employee_infos', 'departments.id', '=', 'employee_infos.department_id')
            ->leftJoin('employees', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id as id'])->pluck('id')->toArray();
    }

    public function getManageDepartmentsAttribute($value)
    {
        $department_ids = EmployeeManageDepartment::query()
            ->where('employee_id', $this->id)
            ->pluck('department_id')
            ->toArray();
        $department_ids[] = $this->info->department_id;
        return $department_ids;
    }

    public function getCompanyMembersAttribute($value)
    {
        return Company::where('companies.id', $this->info->company_id)
            ->leftJoin('employee_infos', 'companies.id', '=', 'employee_infos.company_id')
            ->leftJoin('employees', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id as id'])->pluck('id')->toArray();
    }

    public function canViewQuotation($quotation)
    {
        if ($this->hasRole('Super Admin')) return true;
        if ($quotation->created_by == $this->id) return true;
        if(get_class($quotation) == FirmQuotation::class) {
            if ($quotation->status != 0 && $quotation->status != 1) {
                if ($this->can('Xem tất cả báo giá')) return true;
                if ($this->can('Xem báo giá công ty') && in_array($quotation->created_by, $this->company_members)) return true;
                if ($this->can('Xem báo giá phòng') && in_array($quotation->created_by, $this->department_members)) return true;
                if ($this->can('Xem báo giá bộ phận') && in_array($quotation->created_by, $this->part_members)) return true;
            }
        } else {
            if ($quotation->status != 0 && $quotation->status != 3) {
                if ($this->can('Xem tất cả báo giá')) return true;
                if ($this->can('Xem báo giá công ty') && in_array($quotation->created_by, $this->company_members)) return true;
                if ($this->can('Xem báo giá phòng') && in_array($quotation->created_by, $this->department_members)) return true;
                if ($this->can('Xem báo giá bộ phận') && in_array($quotation->created_by, $this->part_members)) return true;
            }
        }
        return false;
    }

    public function canApproveQuotation($quotation)
    {
        if ($quotation->status != 2) return false;
        if ($this->can('Duyệt báo giá') && $quotation->approver_id == $this->id) return true;
        return false;
    }

    public function canEditQuotation($quotation)
    {
        if ($quotation->status != 3) return false;
        if ($quotation->created_by == $this->id) return true;
        return false;
    }

    public function canRegisterCustomer($quotation)
    {
        if(get_class($quotation) == FirmQuotation::class) {
            if (! in_array($quotation->status, [2,3])) return false;
        } else {
            if ($quotation->status != 1) return false;
        }

        $exist = CustomerRegister::where('customer_id', $quotation->customer_id);
        if ($quotation->customer_type == 2) {
            $exist = $exist->where('customer_contact_id', $quotation->customer_contact_id);
        }
        $exist = $exist->where('employee_id', '!=', Auth::user()->id)->where('expired_date', '>=', Carbon::now())->first();
        if ($exist) return false;
        if ($quotation->created_by == $this->id) return true;
        return false;
    }

    public function registedCustomer($quotation)
    {
        $exist = CustomerRegister::where('customer_id', $quotation->customer_id);
        if ($quotation->customer_type == 2) {
            $exist = $exist->where('customer_contact_id', $quotation->customer_contact_id);
        }
        $exist = $exist->where('employee_id', Auth::user()->id)->where('expired_date', '>=', Carbon::now())->first();
        if ($exist) return true;
        return false;
    }

    public function canEditContact($contact)
    {
        if ($this->hasRole('Super Admin')) return true;
        if ($contact->created_by == $this->id) return true;
        return false;
    }

    public function canEditDeliveryPlace($place)
    {
        if ($this->can('Sửa khách hàng')) return true;
        if ($place->created_by == $this->id) return true;
        return false;
    }

    public function getIsStockerAttribute()
    {
        $exist = WarehouseStocker::where('stocker_id', $this->id)->first();
        return !!$exist;
    }

    public function getIsWarehouseAccountantAttribute()
    {
        $exist = WarehouseAccountant::where('accountant_id', $this->id)->first();
        return !!$exist;
    }

    public function getDashboardInfosAttribute($value)
    {

        $result = new stdClass();
        $start_week = Carbon::now()->startOfWeek()->startOfDay();
        $end_week = Carbon::now()->endOfWeek()->endOfDay();
        $start_day = Carbon::now()->startOfDay();
        $end_day = Carbon::now()->endOfDay();

        $week_quotation = Quotation::where('status', '!=', 0)
            ->where('created_by', '!=', config('admin'))
            ->where('created_at', '>=', $start_week)
            ->where('created_at', '<=', $end_week);

        $week_firm_quotation = FirmQuotation::where('status', '!=', 0)
            ->where('status', '!=', 3)
            ->where('created_by', '!=', config('admin'))
            ->where('created_at', '>=', $start_week)
            ->where('created_at', '<=', $end_week);

        $day_quotation = Quotation::where('status', '!=', 0)
            ->where('created_by', '!=', config('admin'))
            ->where('created_at', '>=', $start_day)
            ->where('created_at', '<=', $end_day);

        $day_firm_quotation = FirmQuotation::where('status', '!=', 0)
            ->where('status', '!=', 3)
            ->where('created_by', '!=', config('admin'))
            ->where('created_at', '>=', $start_day)
            ->where('created_at', '<=', $end_day);


        $week_contract = Contract::where('status', '!=', 0)
            ->where('created_by', '!=', config('admin'))
            ->where('created_at', '>=', $start_week)
            ->where('created_at', '<=', $end_week);

        $week_firm_contract = FirmContract::where('status', '!=', 0)
            ->where('created_by', '!=', config('admin'))
            ->where('created_at', '>=', $start_week)
            ->where('created_at', '<=', $end_week);

        $day_contract = Contract::where('status', '!=', 0)
            ->where('created_by', '!=', config('admin'))
            ->where('created_at', '>=', $start_day)
            ->where('created_at', '<=', $end_day);

        $day_firm_contract = FirmContract::where('status', '!=', 0)
            ->where('created_by', '!=', config('admin'))
            ->where('created_at', '>=', $start_day)
            ->where('created_at', '<=', $end_day);

        if ($this->can('Xem thống kê dashboard theo tổng công ty')) {
            $week_quotation = $week_quotation
                ->select([DB::raw('COUNT(*) as sl'), DB::raw('SUM(total_cost) as gt')])
                ->first();

            $week_firm_quotation = $week_firm_quotation
                ->select([DB::raw('COUNT(*) as sl'), DB::raw('SUM(total_cost) as gt')])
                ->first();

            $week_contract = $week_contract
                ->select([DB::raw('COUNT(*) as sl'), DB::raw('SUM(total_cost) as gt')])
                ->first();

            $week_firm_contract = $week_firm_contract
                ->select([DB::raw('COUNT(*) as sl'), DB::raw('SUM(total_cost) as gt')])
                ->first();

        } else if ($this->can('Xem thống kê dashboard theo công ty')) {
            $week_quotation = $week_quotation
                ->whereIn('created_by', $this->company_members)
                ->select([DB::raw('COUNT(*) as sl'), DB::raw('SUM(total_cost) as gt')])
                ->first();

            $week_firm_quotation = $week_firm_quotation
                ->whereIn('created_by', $this->company_members)
                ->select([DB::raw('COUNT(*) as sl'), DB::raw('SUM(total_cost) as gt')])
                ->first();

            $day_quotation = $day_quotation
                ->whereIn('created_by', $this->company_members);

            $day_firm_quotation = $day_firm_quotation
                ->whereIn('created_by', $this->company_members);

            $week_contract = $week_contract
                ->whereIn('created_by', $this->company_members)
                ->select([DB::raw('COUNT(*) as sl'), DB::raw('SUM(total_cost) as gt')])
                ->first();

            $week_firm_contract = $week_firm_contract
                ->whereIn('created_by', $this->company_members)
                ->select([DB::raw('COUNT(*) as sl'), DB::raw('SUM(total_cost) as gt')])
                ->first();

            $day_contract = $day_contract
                ->whereIn('created_by', $this->company_members);

            $day_firm_contract = $day_firm_contract
                ->whereIn('created_by', $this->company_members);

        } else if ($this->can('Xem thống kê dashboard theo phòng ban')) {
            $week_quotation = $week_quotation
                ->whereIn('created_by', $this->department_members)
                ->select([DB::raw('COUNT(*) as sl'), DB::raw('SUM(total_cost) as gt')])
                ->first();

            $week_firm_quotation = $week_firm_quotation
                ->whereIn('created_by', $this->department_members)
                ->select([DB::raw('COUNT(*) as sl'), DB::raw('SUM(total_cost) as gt')])
                ->first();

            $day_quotation = $day_quotation
                ->whereIn('created_by', $this->department_members);


            $day_firm_quotation = $day_firm_quotation
                ->whereIn('created_by', $this->department_members);

            $week_contract = $week_contract
                ->whereIn('created_by', $this->department_members)
                ->select([DB::raw('COUNT(*) as sl'), DB::raw('SUM(total_cost) as gt')])
                ->first();

            $week_firm_contract = $week_firm_contract
                ->whereIn('created_by', $this->department_members)
                ->select([DB::raw('COUNT(*) as sl'), DB::raw('SUM(total_cost) as gt')])
                ->first();

            $day_contract = $day_contract
                ->whereIn('created_by', $this->department_members);

            $day_firm_contract = $day_firm_contract
                ->whereIn('created_by', $this->department_members);
        } else if ($this->can('Xem thống kê dashboard theo bộ phận')) {
            $week_quotation = $week_quotation
                ->whereIn('created_by', $this->part_members)
                ->select([DB::raw('COUNT(*) as sl'), DB::raw('SUM(total_cost) as gt')])
                ->first();

            $week_firm_quotation = $week_firm_quotation
                ->whereIn('created_by', $this->part_members)
                ->select([DB::raw('COUNT(*) as sl'), DB::raw('SUM(total_cost) as gt')])
                ->first();

            $day_quotation = $day_quotation
                ->whereIn('created_by', $this->part_members);

            $day_firm_quotation = $day_firm_quotation
                ->whereIn('created_by', $this->part_members);

            $week_contract = $week_contract
                ->whereIn('created_by', $this->part_members)
                ->select([DB::raw('COUNT(*) as sl'), DB::raw('SUM(total_cost) as gt')])
                ->first();

            $week_firm_contract = $week_firm_contract
                ->whereIn('created_by', $this->part_members)
                ->select([DB::raw('COUNT(*) as sl'), DB::raw('SUM(total_cost) as gt')])
                ->first();

            $day_contract = $day_contract
                ->whereIn('created_by', $this->part_members);

            $day_firm_contract = $day_firm_contract
                ->whereIn('created_by', $this->part_members);
        } else {
            $week_quotation = $week_quotation
                ->where('created_by', $this->id)
                ->select([DB::raw('COUNT(*) as sl'), DB::raw('SUM(total_cost) as gt')])
                ->first();

            $week_firm_quotation = $week_firm_quotation
                ->where('created_by', $this->id)
                ->select([DB::raw('COUNT(*) as sl'), DB::raw('SUM(total_cost) as gt')])
                ->first();

            $day_quotation = $day_quotation
                ->where('created_by', $this->id);

            $day_firm_quotation = $day_firm_quotation
                ->where('created_by', $this->id);

            $week_contract = $week_contract
                ->where('created_by', $this->id)
                ->select([DB::raw('COUNT(*) as sl'), DB::raw('SUM(total_cost) as gt')])
                ->first();

            $week_firm_contract = $week_firm_contract
                ->where('created_by', $this->id)
                ->select([DB::raw('COUNT(*) as sl'), DB::raw('SUM(total_cost) as gt')])
                ->first();

            $day_contract = $day_contract
                ->where('created_by', $this->id);

            $day_firm_contract = $day_firm_contract
                ->where('created_by', $this->id);
        }

        $result->sl_bao_gia = $week_quotation->sl + $week_firm_quotation->sl;
        $result->gt_bao_gia = formatCurrency($week_quotation->gt + $week_firm_quotation->gt);
        $result->quotation = $day_quotation->pluck('status');
        $result->firm_quotation = $day_firm_quotation->pluck('status');
        $result->sl_hop_dong = $week_contract->sl + $week_firm_contract->sl;
        $result->gt_hop_dong = formatCurrency($week_contract->gt + $week_firm_contract->gt);
        $result->contract = $day_contract->pluck('status');
        $result->firm_contract = $day_firm_contract->pluck('status');

        return $result;
    }

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [
            'id' => $this->id,
            'permissions' => $this->getAllPermissions()->pluck('name'),
            'roles' => $this->getRoleNames(),
            'company_id' => $this->info->company_id,
            'department_id' => $this->info->department_id,
            'accounting_warehouses' => $this->accounting_warehouse_ids,
            'stocker_warehouses' => $this->stocker_warehouse_ids
        ];
    }



    public static function getForSelect() {
        $employees = Employee::where('status', 1)
        ->select(['id', 'employee_info_id'])
        ->with([
            'roles' => function($q) {
                $q->select(['id', 'display_name']);
            },
            'info' => function($q) {
                $q->select(['id', 'fullname', 'department_id'])
                    ->with([
                        'department' => function($q1) {
                            $q1->select(['id', 'name', 'code']);
                        }
                    ]);
            },
        ])
        ->get();
        return $employees;
    }

    public static function getDataEmployees($employees)
    {
        $result = [];
        foreach ($employees as $employee) {
            $object = [
                'id' => $employee->id,
                'code' => $employee->info->code,
                'fullname' => $employee->info->fullname,
                'roles' => $employee->getRoleNames()
            ];
            array_push($result, $object);
        }
        return $result;
    }

    // Lấy ảnh đại diện của nhân viên
    public function getAvatarAttribute($value)
    {
        if ($this->image) return $this->image;
        if ($this->info && $this->info->image) return $this->info->image;
        return '/images/default-avatar.png';
    }

    // Lấy danh sách nhân viên để làm báo cáo doanh thu
    public static function revenueReport($startDate, $endDate, $department, $role, $employee)
    {
        $employees = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->leftJoin('quotations', 'employees.id', '=', 'quotations.created_by')
            ->select([
                "employees.id", "employee_infos.fullname as name", "employee_infos.email",
                DB::raw("COUNT(*) as sl_bao_gia"),
                DB::raw("SUM(quotations.payed_cost) as tong_gt_bao_gia"),
                DB::raw("SUM(quotations.sale_cost + quotations.sale_invoice) as tong_giam_gia"),
                DB::raw("SUM(quotations.total_extra_cost) as tong_gui_gia"),
            ])
            ->where('quotations.status', 1)
            ->where('quotations.created_by', '!=', config('admin'));

        if (!empty($department)) {
            $employees = $employees->where('employee_infos.department_id', $department);
        }

        if (!empty($role)) {
            $employees = $employees->with(['roles'])->whereHas('roles', function ($q) use ($role) {
                $q->where('roles.id', '=', $role);
            });
        }

        if (!empty($employee)) {
            $employees = $employees->where('employees.id', $employee);
        }

        if (!empty($startDate)) {
            $employees = $employees->where('quotations.created_at', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $employees = $employees->where('quotations.created_at', '<=', $endDate);
        }

        $employees = $employees->groupBy(["employees.id", "employee_infos.fullname", "employee_infos.email"]);
        return $employees;
    }

    public static function summaryrevenueReport($startDate, $endDate, $department, $role, $employee)
    {
        $employees = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->leftJoin('quotations', 'employees.id', '=', 'quotations.created_by')
            ->select([
                DB::raw("COUNT(*) as sl_bao_gia"),
                DB::raw("SUM(quotations.payed_cost) as tong_gt_bao_gia"),
                DB::raw("SUM(quotations.sale_cost + quotations.sale_invoice) as tong_giam_gia"),
                DB::raw("SUM(quotations.total_extra_cost) as tong_gui_gia"),
            ])
            ->where('quotations.status', 1)
            ->where('quotations.created_by', '!=', config('admin'));

        if (!empty($department)) {
            $employees = $employees->where('employee_infos.department_id', $department);
        }

        if (!empty($role)) {
            $employees = $employees->with(['roles'])->whereHas('roles', function ($q) use ($role) {
                $q->where('roles.id', '=', $role);
            });
        }

        if (!empty($employee)) {
            $employees = $employees->where('employees.id', $employee);
        }

        if (!empty($startDate)) {
            $employees = $employees->where('quotations.created_at', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $employees = $employees->where('quotations.created_at', '<=', $endDate);
        }

        $employees = $employees->get();
        return $employees;
    }

    // Lấy danh sách nhân viên để thống kê trên dashboard
    public static function topSaleReport($startDate, $endDate, $company, $department, $sort)
    {
        $select = ["employee_infos.fullname as col_1", "employee_infos.email as col_2"];
        $select_union = ["employee_infos.fullname as col_1", "employee_infos.email as col_2"];
        // sort = 1: sắp xếp theo sl báo giá
        // sort = 2: sắp xếp theo doanh số
        if ($sort == 1) {
            array_push($select, DB::raw("COUNT(*) as col_3"));
            array_push($select_union, DB::raw("COUNT(*) as col_3"));
        } else {
            array_push($select, DB::raw("SUM(quotations.total_cost) as col_3"));
            array_push($select_union, DB::raw("SUM(firm_quotations.total_cost) as col_3"));
        }
        $employees = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->leftJoin('quotations', 'employees.id', '=', 'quotations.created_by')
            ->select($select)
            ->where('quotations.status', '!=', 0)
            ->where('quotations.created_by', '!=', config('admin'));

        $employees_union = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->leftJoin('firm_quotations', 'employees.id', '=', 'firm_quotations.created_by')
            ->select($select_union)
            ->where('firm_quotations.status', '!=', 0)
            ->where('firm_quotations.status', '!=', 3)
            ->where('firm_quotations.created_by', '!=', config('admin'));

        if (!empty($company)) {
            $employees = $employees->where('employee_infos.company_id', $company);
            $employees_union = $employees_union->where('employee_infos.company_id', $company);
        }

        if (!empty($department)) {
            $employees = $employees->where('employee_infos.department_id', $department);
            $employees_union = $employees_union->where('employee_infos.department_id', $department);
        }

        if (!empty($startDate)) {
            $employees = $employees->where('quotations.created_at', '>=', $startDate);
            $employees_union = $employees_union->where('firm_quotations.created_at', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $employees = $employees->where('quotations.created_at', '<=', $endDate);
            $employees_union = $employees_union->where('firm_quotations.created_at', '<=', $endDate);
        }

        $employees = $employees->groupBy(["employee_infos.fullname", "employee_infos.email"]);

        $employees_union = $employees_union->groupBy(["employee_infos.fullname", "employee_infos.email"]);

        $employees = $employees->unionAll($employees_union);

        return DB::query()->fromSub($employees, 'p_pn')
            ->select(['col_1', 'col_2', DB::raw('SUM(col_3) as col_3'),])
            ->groupBy(["col_2"])
            ->orderBy('col_3', 'DESC')
            ->take(10)->get();
    }

    public static function withPermission($permission, $company_id = null)
    {
        $super_admins = Employee::role('Super Admin')->pluck('id')->toArray();

        $users = Employee::permission($permission);

        if ($company_id) {
            $infos = EmployeeInfo::where('company_id', $company_id)->pluck('id')->toArray();
            $users = $users->whereIn('employee_info_id', $infos);
        }

        $users = $users->pluck('id')->toArray();

        return array_unique(array_merge($super_admins, $users));
    }

    public static function withPermissionRole($permission, $company_id = null)
    {
        // $users = Employee::permission($permission);
        // if ($company_id) {
        //     $infos = EmployeeInfo::where('company_id', $company_id)->pluck('id')->toArray();
        //     $users = $users->whereIn('employee_info_id', $infos);
        // }
        // $users = $users->pluck('id')->toArray();
        $employees = Employee::query();
        $permission = Permission::where('name', $permission)->first();
        $roleId = [];
        $companyId = [];
        if ($permission) {
            $role_has_permissions= \DB::table('role_has_permissions')->where('permission_id', $permission->id)
                ->where('company_id',  $company_id)
                ->get();
            foreach ($role_has_permissions as $p) {
                $roleId[] = $p->role_id;
                $companyId[] = $p->company_id;
            }
        }
        $employees->join('employee_has_roles', 'employee_has_roles.employee_id', '=', 'employees.id')
            ->whereIn('employee_has_roles.role_id', $roleId)
            ->whereIn('employee_has_roles.company_id', $companyId);
        $users = $employees->pluck('id')->toArray();
        return $users;
    }

    public function isRole($role)
    {
        if ($this->hasRole('Super Admin')) return true;
        return $this->hasRole($role);
    }

    public static function createHistoryRecord($version_id, $column_name, $old_value, $new_value, $employee, $company_id)
    {
        $history = new EmployeeHistory();
        $history->employee_version_id = $version_id;
        $history->column_name = $column_name;
        $history->old_value = $old_value;
        $history->new_value = $new_value;
        $history->employee_id = $employee->id;
        $history->employee_info_id = $employee->employee_info_id;
        $history->company_id = $company_id;
        $history->save();
    }

    public function getWarehousesOfCompanyAttribute()
    {
        $warehouses = Warehouse::where('company_id', $this->info->company_id)
            ->with([
                'stockers' => withInfo()
            ])
            ->get();
        return $warehouses;
    }

    public function getAccountingWarehouseIdsAttribute()
    {
        if ($this->hasRole('Super Admin')) return Warehouse::pluck('id')->toArray();
        $warehouse_ids = WarehouseAccountant::where('accountant_id', $this->id)->pluck('warehouse_id')->toArray();
        return $warehouse_ids;
    }

    public function getStockerWarehouseIdsAttribute()
    {
        if ($this->hasRole('Super Admin')) return Warehouse::pluck('id')->toArray();
        $warehouse_ids = WarehouseStocker::where('stocker_id', $this->id)->pluck('warehouse_id')->toArray();
        return $warehouse_ids;
    }

    public function getAccountingWarehousesAttribute()
    {
        $warehouses = Warehouse::whereIn('id', $this->accounting_warehouse_ids)
            ->with([
                'stockers' => withInfo()
            ])
            ->get();
        return $warehouses;
    }

    public function getDepartmentsOfCompanyAttribute()
    {
        $departments = Department::where('company_id', $this->info->company_id)
            ->select(['id', 'name'])
            ->get();
        return $departments;
    }

    public function isWarehouseAccountant($warehouse_id)
    {
        return in_array($warehouse_id, Auth::user()->accounting_warehouse_ids);
    }

    public function isCompanyWarehouseAccountant($company_id)
    {
        $company = Company::find($company_id);
        return in_array($this->id, $company->warehouse_accountants);
    }

    public function isWarehouseStocker($warehouse_id)
    {
        return in_array($warehouse_id, Auth::user()->stocker_warehouse_ids);
    }

    public static function getAll()
    {
        return self::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->leftJoin('departments', 'employee_infos.department_id', '=', 'departments.id')
            ->select(['employees.id', DB::raw('CONCAT(departments.code, " - ", employee_infos.fullname) as name'), 'departments.code as department_code', 'employee_infos.part_id', 'employee_infos.department_id', 'employee_infos.company_id'])
            ->distinct()
            ->get();
    }

    public static function getEmployeeActive()
    {
        return self::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->leftJoin('departments', 'employee_infos.department_id', '=', 'departments.id')
            ->select(['employees.id', DB::raw('CONCAT(departments.code, " - ", employee_infos.fullname) as name'), 'departments.code as department_code', 'employee_infos.part_id', 'employee_infos.department_id', 'employee_infos.company_id'])
            ->where('employees.status', 1)
            ->distinct()
            ->get();
    }

    public static function searchEmployeesByKeyWord($keyword, $department_id=null, $getByCompany=false)
    {
        $employees = self::query()->with(['departments', 'info', 'info.department'])
            ->whereHas('info', function (Builder $query) use ($keyword, $department_id, $getByCompany) {
                $query->where('status', 1);
                if ($department_id) {
                    $query->where('department_id', $department_id);
                }
                if($getByCompany) {
                    $query->where('company_id', auth()->user()->info->company_id);
                }
                $query->where(function ($q) use ($keyword) {
                    $q->orWhere('fullname', 'LIKE', '%' . $keyword . '%')
                        ->orWhere('code', $keyword);
                });
            })->orWhereHas('departments', function (Builder $query) use ($keyword, $department_id, $getByCompany) {
                $query->where('departments.code', $keyword);
                if ($department_id) {
                    $query->where('departments.id', $department_id);
                }
                if($getByCompany) {
                    $query->where('departments.company_id', auth()->user()->info->company_id);
                }
            })->orderBy('created_at', 'DESC')
            ->limit(20)
            ->get();

        return $employees->map(function ($employee) {
            $employee->text = $employee->info->department->code . ' - ' . $employee->info->fullname;
            return $employee;
        });
    }

    public static function getEmployeeByCompany($companyId) {
        $employees = Employee::query()->with(['departments', 'info.department'])->whereHas('info', function ($q) use ($companyId) {
            $q->where('company_id', $companyId);
        })->where('status', 1)->get();

        return $employees->map(function ($employee) {
            $employee->name = $employee->info->department->code . ' - ' . $employee->info->fullname;
            return $employee;
        });
    }

    public static function getEmployeeData($companyId = null) {
        $employees = self::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->leftJoin('departments', 'employee_infos.department_id', '=', 'departments.id')
            ->select(['employees.id', 'employee_infos.fullname as name', 'departments.code as code', 'employee_infos.company_id', 'employee_infos.department_id'])
            ->distinct();
        if ($companyId) {
            $employees = $employees->where('employee_infos.company_id', $companyId);
        }
        return $employees->get();
    }

    public function getCompanyWarehouseAccountantsAttribute()
    {
        return $this->info->company->warehouse_accountants;
    }

    public function checkCanExport()
    {
        $data = [
            'result' => true
        ];
        $prepick = PrepickDetail::where('qty', '>', 0)->where('expire_date', '<', date('Y-m-d'))->where('employee_id', $this->id)
        ->where('company_id', auth()->user()->info->company_id)->first();
        if ($prepick) {
            $data['result'] = false;
            $data['reason'] = 'Có hàng giữ hết hạn';
        }
        $borrow = ProductExportRequest::where('type', ProductExportRequest::XUAT_MUON)
            ->where('borrow_status', ProductExportRequest::DA_MUON)
            ->where('return_date', '<', date('Y-m-d'))
            ->where('created_by', $this->id)
            ->first();
        if ($borrow) {
            $data['result'] = false;
            $data['reason'] = 'Có hàng mượn hết hạn';
        }
        return $data;
    }

    public static function getEmployeeApprove($companyId = null) {
        $employees = self::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->leftJoin('departments', 'employee_infos.department_id', '=', 'departments.id')
            ->select(['employees.id', 'employee_infos.fullname as name', 'departments.code as code'])
            ->distinct();
        if ($companyId) {
            $employees = $employees->where('employee_infos.company_id', $companyId);
        }
        return $employees
            ->orderBy('employee_infos.created_at', 'DESC')
            ->get();
    }

    public function canViewMenuAll()
    {
        return $this->isRole('Tổng giám đốc') || $this->isRole('Giám đốc');
    }

    public function getMembersForSelect()
    {
        return Department::where('departments.id', $this->info->department_id)
            ->leftJoin('employee_infos', 'departments.id', '=', 'employee_infos.department_id')
            ->leftJoin('employees', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id as id', 'employee_infos.fullname as name'])
            ->orderBy('name', 'ASC')
            ->get();
    }

    public static function quotationSuccessRateFilter($query, $request, $target)
    {
        if (!empty($request->startDate)) {
            $query = $query->where($target . '.created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $query = $query->where($target . '.created_at', '<', addDay($request->endDate));
        }

        if (!empty($request->companies)) {
            $query = $query->whereIn('ei.company_id', $request->companies);
        }

        if (!empty($request->departments)) {
            $query = $query->whereIn('ei.department_id', $request->departments);
        }

//        if (!empty($request->parts)) {
//            $query = $query->whereIn('ei.part_id', $request->parts);
//        }
        if (!empty($request->parts)) {
            if (!in_array('not_in_part', $request->parts)) {
                $query->whereIn('ei.part_id', $request->parts);
            } else {
                $request->parts = array_diff($request->parts, ['not_in_part']);
                if(count($request->parts)) {
                    $query = $query->where(function ($q) use ($request) {
                        return $q->whereIn('ei.part_id', $request->parts);
                    });
                }

            }
        }

        if (!empty($request->employees)) {
            $query = $query->whereIn('e.id', $request->employees);
        }

        return $query;
    }

    public static function quotationSuccessRateSearchData($request)
    {
        $quotation = self::from('employees as e')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('quotations as q', 'q.created_by', '=', 'e.id')
            ->where('q.status', 1)
            ->select([
                'e.id as employee_id', 'ei.company_id as company_id', 'ei.fullname as employee_name',
                'ei.department_id as department_id', 'ei.part_id as part_id',
                DB::raw('SUM(q.payed_cost) as quotation_value'),
                DB::raw('COUNT(q.id) as quotation_qty'),
            ])
            ->groupBy(['e.id', 'ei.company_id', 'ei.department_id', 'ei.part_id', 'ei.fullname']);

        $quotation = self::quotationSuccessRateFilter($quotation, $request, 'q');

        $contract = self::from('employees as e')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('contracts as c', 'c.created_by', '=', 'e.id')
            ->where(function ($q) {
                $q->where(function ($q1) {
                    $q1->where('c.type', Contract::DON_HANG)->where('c.status', 1);
                })->orWhere(function ($q1) {
                    $q1->where('c.type', Contract::DON_HANG_THANH_LY)->where('c.status', 1);
                })->orWhere(function ($q1) {
                    $q1->where('c.type', Contract::HOP_DONG)->where('c.status', 6);
                })->orWhere(function ($q1) {
                    $q1->where('c.type', Contract::HOP_DONG_THANH_LY)->where('c.status', 6);
                })->orWhere(function ($q1) {
                    $q1->where('c.type', Contract::HOP_DONG_NGUYEN_TAC)->where('c.status', 1);
                });
            })
            ->select([
                'e.id as employee_id',
                DB::raw('SUM(c.payed_cost) as contract_value'),
                DB::raw('COUNT(c.id) as contract_qty'),
            ])
            ->groupBy(['e.id']);;

        $contract = self::quotationSuccessRateFilter($contract, $request, 'c');

        $result = DB::table(DB::raw("({$quotation->toRawSql()}) as quotation"))
            ->joinSub($contract, 'contract', function ($join) {
                $join->on('quotation.employee_id', '=', 'contract.employee_id');
            })
            ->leftJoin('companies as com', 'quotation.company_id', '=', 'com.id')
            ->leftJoin('departments as d', 'quotation.department_id', '=', 'd.id')
            ->leftJoin('parts as p', 'quotation.part_id', '=', 'p.id')
            ->select([
                'quotation.*', 'contract.contract_value', 'contract.contract_qty',
                'com.name as company', 'd.name as department', 'p.name as part'
            ])
            ->orderBy('quotation.employee_name', 'ASC');

        return $result;
    }

    public static function quotationSuccessRateSummary($request)
    {
        $quotation = self::from('employees as e')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('quotations as q', 'q.created_by', '=', 'e.id')
            ->whereIn('q.status', [1, 4])
            ->select([
                DB::raw('SUM(q.payed_cost) as quotation_value'),
                DB::raw('COUNT(q.id) as quotation_qty'),
            ]);
        $quotation = self::quotationSuccessRateFilter($quotation, $request, 'q');

        $unionQuotation = self::query()->from('employees as e')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('firm_quotations as fq', 'fq.created_by', '=', 'e.id')
            ->whereIn('fq.status', [2, 3])
            ->select([
                DB::raw('SUM(fq.total_after_vat) as quotation_value'),
                DB::raw('COUNT(fq.id) as quotation_qty'),
            ]);

        $unionQuotation = self::quotationSuccessRateFilter($unionQuotation, $request, 'fq');

        $quotation = $quotation->first();
        $unionQuotation = $unionQuotation->first();

        $contract = self::from('employees as e')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('contracts as c', 'c.created_by', '=', 'e.id')
            ->where(function ($q) {
                $q->where(function ($q1) {
                    $q1->where('c.type', Contract::DON_HANG)->where('c.status', 1);
                })->orWhere(function ($q1) {
                    $q1->where('c.type', Contract::DON_HANG_THANH_LY)->where('c.status', 1);
                })->orWhere(function ($q1) {
                    $q1->where('c.type', Contract::HOP_DONG)->where('c.status', 6);
                })->orWhere(function ($q1) {
                    $q1->where('c.type', Contract::HOP_DONG_THANH_LY)->where('c.status', 6);
                })->orWhere(function ($q1) {
                    $q1->where('c.type', Contract::HOP_DONG_NGUYEN_TAC)->where('c.status', 1);
                });
            })
            ->select([
                DB::raw('SUM(c.payed_cost) as contract_value'),
                DB::raw('COUNT(c.id) as contract_qty'),
            ]);
        $contract = self::quotationSuccessRateFilter($contract, $request, 'c');

        $unionContract = self::query()->from('employees as e')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('firm_contracts as fc', 'fc.created_by', '=', 'e.id')
            ->whereIn('fc.status', [3,6,7,8,9,10])
            ->select([
                DB::raw('SUM(fc.total_cost) as contract_value'),
                DB::raw('COUNT(fc.id) as contract_qty'),
            ]);

        $unionContract = self::quotationSuccessRateFilter($unionContract, $request, 'fc');

        $contract = $contract->first();
        $unionContract = $unionContract->first();

        return [
            'quotation_value' => $quotation->quotation_value + $unionQuotation->quotation_value,
            'quotation_qty' => $quotation->quotation_qty + $unionQuotation->quotation_qty,
            'contract_value' => $contract->contract_value + $unionContract->contract_value,
            'contract_qty' => $contract->contract_qty + $unionContract->contract_qty
        ];
    }

    /**
     * @param $data_by_companies
     */
    public function syncDataByCompany($data_by_companies)
    {
        $company_ids = [];
        foreach ($data_by_companies as $data_by_company) {
            $company_id = $data_by_company['company_id'];
            $role_ids = [];
            if (isset($data_by_company['roles'])) {
                foreach ($data_by_company['roles'] as $role) {
                    $role_ids[] = $role['id'];
                }
            }
            $this->syncRolesByCompany($company_id, $role_ids);
            $this->syncDepartmentsByCompany($company_id, $data_by_company['departments'] ?? []);
            $this->syncPatsByCompany($company_id, $data_by_company['parts'] ?? []);

            $company_ids[] = $company_id;
        }
        $old_companies = \DB::table('employee_has_roles')
            ->where([
                'employee_id' => $this->id
            ])
            ->distinct('company_id')
            ->pluck('company_id')
            ->toArray();
        $delete_company = array_diff($old_companies, $company_ids);
        if ($delete_company) {
            \DB::table('employee_has_roles')
                ->where([
                    'employee_id' => $this->id
                ])
                ->whereIn('company_id', $delete_company)
                ->delete();

            EmployeeManageDepartment::query()
                ->where([
                    'employee_id' => $this->id
                ])
                ->whereIn('company_id', $delete_company)
                ->delete();

            EmployeeManagePart::query()
                ->where([
                    'employee_id' => $this->id
                ])
                ->whereIn('company_id', $delete_company)
                ->delete();
        }
        $this->companies()->sync($company_ids);
    }

    /**
     * @param $company_id
     * @param $roles
     */
    public function syncRolesByCompany($company_id, $roles)
    {
        $old_roles = $this->roles()->where('company_id', $company_id)->pluck('roles.id')->toArray();
        $delete_roles = array_diff($old_roles, $roles);
        if ($delete_roles) {
            \DB::table('employee_has_roles')
                ->where([
                    'company_id' => $company_id,
                    'employee_id' => $this->id
                ])
                ->whereIn('role_id', $delete_roles)
                ->delete();
        }
        $new_roles = array_diff($roles, $old_roles);
        if ($new_roles) {
            $rows = [];
            foreach ($new_roles as $position => $role) {
                $rows[] = [
                    'company_id' => $company_id,
                    'role_id' => $role,
                    'employee_id' => $this->id,
                    'model_type' => Employee::class,
                    'position' => $position
                ];
            }
            \DB::table('employee_has_roles')->insert($rows);

            $new_roles_name = Role::whereIn('id', $roles)->pluck('display_name')->toArray();
            $old_roles_name = Role::whereIn('id', $old_roles)->pluck('display_name')->toArray();
            sort($new_roles_name);
            sort($old_roles_name);
            Employee::createHistoryRecord(1, 'roles', json_encode($old_roles_name), json_encode($new_roles_name), $this, $company_id);
        }
    }

    public function syncDepartmentsByCompany($company_id, $departments)
    {
        $old_departments = $this->departments()->where('employee_manage_departments.company_id', $company_id)->pluck('departments.id')->toArray();
        $delete_departments = array_diff($old_departments, $departments);
        if ($delete_departments) {
            EmployeeManageDepartment::query()
                ->where([
                    'company_id' => $company_id,
                    'employee_id' => $this->id
                ])
                ->whereIn('department_id', $delete_departments)
                ->delete();
        }
        $new_departments = array_diff($departments, $old_departments);
        if ($new_departments) {
            $rows = [];
            foreach ($new_departments as $department) {
                $rows[] = [
                    'company_id' => $company_id,
                    'department_id' => $department,
                    'employee_id' => $this->id
                ];
            }
            EmployeeManageDepartment::insert($rows);
        }
    }

    public function syncPatsByCompany($company_id, $parts)
    {
        $old_parts = $this->parts()->where('employee_manage_parts.company_id', $company_id)->pluck('parts.id')->toArray();
        $delete_parts = array_diff($old_parts, $parts);
        if ($delete_parts) {
            EmployeeManagePart::query()
                ->where([
                    'company_id' => $company_id,
                    'employee_id' => $this->id
                ])
                ->whereIn('part_id', $delete_parts)
                ->delete();
        }
        $new_parts = array_diff($parts, $old_parts);
        if ($new_parts) {
            $rows = [];
            foreach ($new_parts as $part) {
                $rows[] = [
                    'company_id' => $company_id,
                    'part_id' => $part,
                    'employee_id' => $this->id
                ];
            }
            EmployeeManagePart::insert($rows);
        }
    }

    /**
     * Custom function hasRole, add condition where company_id
     * @param $roles
     * @param string|null $guard
     * @return bool
     */
    public function hasRole($roles, string $guard = null): bool
    {
        $current_user = Auth::user();
        if ($current_user && $current_user->id == $this->id) {

            $current_company = session('current_company');
            if (!$current_company) {
                $companies = $current_user->companies;
                $current_company = $companies[0];
                if (count($companies) == 1) {
                    session(['current_company' => $current_company]);
                }

            }

            $employee_roles = $guard
                ? $this->roles()->where('guard_name', $guard)->where('company_id', $current_company->id)->get()
                : $this->roles()->where('company_id', $current_company->id)->get();
        } else {
            $employee_roles = $this->roles;
        }

        if ($employee_roles->contains('name', 'Super Admin')) {
            return true;
        }

        if (is_string($roles) && false !== strpos($roles, '|')) {
            $roles = $this->convertPipeToArray($roles);
        }

        if (is_string($roles)) {
            return $employee_roles->contains('name', $roles);
        }

        if (is_int($roles)) {
            return $employee_roles->contains('id', $roles);
        }

        if ($roles instanceof Role) {
            return $employee_roles->contains('id', $roles->id);
        }

        if (is_array($roles)) {
            foreach ($roles as $role) {
                if ($this->hasRole($role, $guard)) {
                    return true;
                }
            }

            return false;
        }

        return $roles->intersect($employee_roles)->isNotEmpty();
    }

    /**
     * @param array ...$abilities
     * @param array $arguments
     * @return bool
     * @throws \Exception
     */
    public function can($abilities, $arguments = [])
    {
        if ($this->hasRole('Super Admin')) return true;
        return $this->hasAnyPermission($abilities);
    }

    /**
     * Determine if the model has any of the given permissions.
     *
     * @param array ...$permissions
     *
     * @return bool
     * @throws \Exception
     */
    public function hasAnyPermission(...$permissions): bool
    {
        $permissions = collect($permissions)->flatten();

        foreach ($permissions as $abilities) {
            $permission = Permission::where('name', $abilities)->first();
            if ($permission) {
                $role_has_permission_exists = \DB::table('role_has_permissions')->where('permission_id', $permission->id)->where('company_id', $this->info->company_id)->exists();
                if ($role_has_permission_exists && $this->checkPermissionTo($abilities)) {
                    return true;
                }
            }
        }

        return false;
    }

    public static function quotationCountFilter($query, $request)
    {
        if (!empty($request->startDate)) {
            $query = $query->where('q.created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $query = $query->where('q.created_at', '<', addDay($request->endDate));
        }

        if (!empty($request->companies)) {
            $query = $query->whereIn('com.id', $request->companies);
        }

        if (!empty($request->departments)) {
            $query = $query->whereIn('d.id', $request->departments);
        }

        if (!empty($request->parts)) {
            if (!in_array('not_in_part', $request->parts)) {
                $query->whereIn('p.id', $request->parts);
            } else {
                $request->parts = array_diff($request->parts, ['not_in_part']);
                $query = $query->where(function ($q) use ($request) {
                    return $q->whereIn('p.id', $request->parts)->orWhereNull('p.id');
                });
            }
        }

        if (!empty($request->employees)) {
            $query = $query->whereIn('e.id', $request->employees);
        }

        return $query;
    }

    public static function applyQueryForEmployee($query)
    {
        $query->select([
            'e.id as employee_id', 'ei.fullname as employee_name',
            'com.name as company', 'd.name as department', 'p.name as part',
            DB::raw('COUNT(q.id) as quotation_qty'),
            DB::raw('SUM(q.payed_cost) as quotation_value')
        ])
            ->groupBy(['e.id', 'com.name', 'd.name', 'p.name', 'ei.fullname']);

        return $query->orderBy('p.name', 'ASC')
            ->orderBy('d.name', 'ASC')
            ->orderBy('com.name', 'ASC')
            ->orderBy('ei.fullname', 'ASC');
    }

    public static function applyQueryForDepartment($query)
    {
        return $query->select([
            'p.id', 'p.name as part', 'd.name as department',
            DB::raw('COUNT(q.id) as quotation_qty'),
            DB::raw('SUM(q.payed_cost) as quotation_value')
        ])
            ->groupBy(['p.id', 'p.name', 'd.name'])
            ->orderBy('d.name', 'ASC');
    }

    public static function applyQueryForCompany($query)
    {
        return $query->select([
            'com.id', 'com.name as company',
            DB::raw('COUNT(q.id) as quotation_qty'),
            DB::raw('SUM(q.payed_cost) as quotation_value')
        ])
            ->groupBy(['com.id', 'com.name'])
            ->orderBy('com.name', 'ASC');
    }

    public static function quotationCountOfCompany($request)
    {
        $logged_user = auth()->user();

        $query = self::from('employees as e')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('quotations as q', 'q.created_by', '=', 'e.id')
            ->leftJoin('companies as com', 'ei.company_id', '=', 'com.id')
            ->leftJoin('departments as d', 'ei.department_id', '=', 'd.id')
            ->leftJoin('parts as p', 'ei.part_id', '=', 'p.id')
            ->whereIn('q.status', [1, 4])
            ->select([
                'com.id', 'com.name as company',
                DB::raw('COUNT(q.id) as quotation_qty'),
                DB::raw('SUM(q.payed_cost) as quotation_value')
            ])
            ->groupBy(['com.id', 'com.name'])
            ->orderBy('quotation_qty', 'DESC');

        if ($logged_user->can('Xem tất cả báo giá')) {
        } else if ($logged_user->can('Xem báo giá công ty')) {
            $query = $query->where('com.id', $logged_user->info->company_id);
        } else if ($logged_user->can('Xem báo giá phòng')) {
            $department_ids = EmployeeManageDepartment::where('employee_id', $logged_user->id)->pluck('department_id')->toArray();
            $query = $query->whereIn('d.id', $department_ids);
        } else if ($logged_user->can('Xem báo giá bộ phận')) {
            $part_ids = EmployeeManagePart::where('employee_id', $logged_user->id)->pluck('part_id')->toArray();
            $query = $query->whereIn('p.id', $part_ids);
        }

        if (!empty($request->companies)) {
            $query->whereIn('com.id', $request->companies);
        }
        if (!empty($request->departments)) {
            $query->whereIn('d.id', $request->departments);
        }
        if (!empty($request->parts)) {
            if (!in_array('not_in_part', $request->parts)) {
                $query->whereIn('p.id', $request->parts);
            } else {
                $request->parts = array_diff($request->parts, ['not_in_part']);
                $query = $query->where(function ($q) use ($request) {
                    return $q->whereIn('p.id', $request->parts)->orWhereNull('p.id');
                });
            }
        }
        if (!empty($request->employees)) {
            $query->whereIn('e.id', $request->employees);
        }
        return self::quotationCountFilter($query, $request);
    }

    /**
     * @param $company_id
     * @param $request
     * @return mixed
     */
    public static function quotationCountOfDepartment($request, $company_id = null)
    {
        $query = self::from('employees as e')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('quotations as q', 'q.created_by', '=', 'e.id')
            ->leftJoin('companies as com', 'ei.company_id', '=', 'com.id')
            ->leftJoin('departments as d', 'ei.department_id', '=', 'd.id')
            ->leftJoin('parts as p', 'ei.part_id', '=', 'p.id')
            ->whereIn('q.status', [1, 4])
            ->select([
                'd.id', 'd.name as department',
                DB::raw('COUNT(q.id) as quotation_qty'),
                DB::raw('SUM(q.payed_cost) as quotation_value')
            ])
            ->groupBy(['d.id', 'd.name', 'com.name'])
            ->orderBy('quotation_qty', 'DESC');
        if ($company_id) {
            $query->where('com.id', $company_id);
        }
        if (!empty($request->departments)) {
            $query->whereIn('d.id', $request->departments);
        }
        return self::quotationCountFilter($query, $request);
    }

    /**
     * @param $department_id
     * @param $request
     * @return mixed
     */
    public static function quotationCountOfPart($request, $department_id = null)
    {
        $query = self::from('employees as e')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('quotations as q', 'q.created_by', '=', 'e.id')
            ->leftJoin('companies as com', 'ei.company_id', '=', 'com.id')
            ->leftJoin('departments as d', 'ei.department_id', '=', 'd.id')
            ->leftJoin('parts as p', 'ei.part_id', '=', 'p.id')
            ->whereIn('q.status', [1, 4])
            ->select([
                'p.id', 'p.name as part',
                DB::raw('COUNT(q.id) as quotation_qty'),
                DB::raw('SUM(q.payed_cost) as quotation_value')
            ])
            ->groupBy(['p.id', 'p.name'])
            ->orderBy('quotation_qty', 'DESC');
        if ($department_id) {
            $query->where('d.id', $department_id);
        }
        if (!empty($request->parts)) {
            if (!in_array('not_in_part', $request->parts)) {
                $query->whereIn('p.id', $request->parts);
            } else {
                $request->parts = array_diff($request->parts, ['not_in_part']);
                $query = $query->where(function ($q) use ($request) {
                    return $q->whereIn('p.id', $request->parts)->orWhereNull('p.id');
                });
            }
        }
        return self::quotationCountFilter($query, $request);
    }

    /**
     * @param $department_id
     * @param $request
     * @return mixed
     */
    public static function quotationCountOfEmployee($request, $department_id = null, $part_id = null)
    {
        $query = self::from('employees as e')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('quotations as q', 'q.created_by', '=', 'e.id')
            ->leftJoin('companies as com', 'ei.company_id', '=', 'com.id')
            ->leftJoin('departments as d', 'ei.department_id', '=', 'd.id')
            ->leftJoin('parts as p', 'ei.part_id', '=', 'p.id')
            ->whereIn('q.status', [1, 4]);
        $query->select([
            'e.id as employee_id', 'ei.fullname as employee_name',
            'com.name as company', 'd.name as department', 'p.name as part',
            DB::raw('COUNT(q.id) as quotation_qty'),
            DB::raw('SUM(q.payed_cost) as quotation_value')
        ])
            ->groupBy(['e.id', 'com.name', 'd.name', 'p.name', 'ei.fullname'])
            ->orderBy('quotation_qty', 'DESC')
            ->orderBy('p.name', 'ASC')
            ->orderBy('d.name', 'ASC')
            ->orderBy('com.name', 'ASC')
            ->orderBy('ei.fullname', 'ASC');

        if ($department_id) {
            $query->where('d.id', $department_id);
        }
        if ($part_id) {
            $query->where('p.id', $part_id);
        }
        if (!empty($request->employees)) {
            $query->whereIn('e.id', $request->employees);
        }
        return self::quotationCountFilter($query, $request);
    }

    public static function quotationCountSearchData($request)
    {
        $query = self::from('employees as e')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('quotations as q', 'q.created_by', '=', 'e.id')
            ->leftJoin('companies as com', 'ei.company_id', '=', 'com.id')
            ->leftJoin('departments as d', 'ei.department_id', '=', 'd.id')
            ->leftJoin('parts as p', 'ei.part_id', '=', 'p.id')
            ->whereIn('q.status', [1, 4]);

        $user = Auth::user();
        if ($user->hasPermissionTo('Xem báo cáo tổng hợp báo giá theo tổng công ty')) {
            if (!empty($request->employees)) {
                $query = self::applyQueryForEmployee($query);
            } elseif (!empty($request->parts)) {
                $query = self::applyQueryForEmployee($query);
            } elseif (!empty($request->departments)) {
                $query = self::applyQueryForDepartment($query);
            } elseif (!empty($request->companies)) {
                $query = self::applyQueryForCompany($query);
            } else {
                $query = self::applyQueryForCompany($query);
            }
        } elseif ($user->hasPermissionTo('Xem báo cáo tổng hợp báo giá theo công ty')) {
            $query->where('com.id', $user->info->company_id);
            if (!empty($request->employees)) {
                $query = self::applyQueryForEmployee($query);
            } elseif (!empty($request->parts)) {
                $query = self::applyQueryForEmployee($query);
            } elseif (!empty($request->departments)) {
                $query = self::applyQueryForDepartment($query);
            } else {
                $query = self::applyQueryForCompany($query);
            }
        } elseif ($user->hasPermissionTo('Xem báo cáo tổng hợp báo giá theo phòng ban')) {
            $query->where('d.id', $user->info->department_id);
            if (!empty($request->parts)) {
                $query = self::applyQueryForEmployee($query);
            } else {
                if (empty($request->employees)) {
                    $query = self::applyQueryForDepartment($query);
                } else {
                    $query = self::applyQueryForEmployee($query);
                }
            }
        } elseif ($user->hasPermissionTo('Xem báo cáo tổng hợp báo giá theo bộ phận')) {
            $query->where('p.id', $user->info->part_id);
            $query = self::applyQueryForEmployee($query);
        } else {
            $query->where('e.id', $user->id);
            $query = self::applyQueryForEmployee($query);
        }

        return self::quotationCountFilter($query, $request);
    }

    public static function quotationCountSummary($request)
    {
        $result = self::from('employees as e')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('quotations as q', 'q.created_by', '=', 'e.id')
            ->leftJoin('companies as com', 'ei.company_id', '=', 'com.id')
            ->leftJoin('departments as d', 'ei.department_id', '=', 'd.id')
            ->leftJoin('parts as p', 'ei.part_id', '=', 'p.id')
            ->whereIn('q.status', [1, 4])
            ->select([
                DB::raw('COUNT(q.id) as quotation_qty'),
                DB::raw('SUM(q.payed_cost) as quotation_value')
            ]);

        $logged_user = auth()->user();

        if ($logged_user->can('Xem tất cả báo giá')) {
        } else if ($logged_user->can('Xem báo giá công ty')) {
            $result = $result->where('com.id', $logged_user->info->company_id);
        } else if ($logged_user->can('Xem báo giá phòng')) {
            $department_ids = EmployeeManageDepartment::where('employee_id', $logged_user->id)->pluck('department_id')->toArray();
            $result = $result->whereIn('d.id', $department_ids);
        } else if ($logged_user->can('Xem báo giá bộ phận')) {
            $part_ids = EmployeeManagePart::where('employee_id', $logged_user->id)->pluck('part_id')->toArray();
            $result = $result->whereIn('p.id', $part_ids);
        }

        return self::quotationCountFilter($result, $request)->first();
    }


    public static function customerCareFrequencySearchData($request, $date_following, $date_taken_care)
    {

        $date_end = addDay(Carbon::now());

        $query = self::from('employees as e')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->leftJoin('companies as com', 'ei.company_id', '=', 'com.id')
            ->leftJoin('departments as d', 'ei.department_id', '=', 'd.id')
            ->leftJoin('parts as p', 'ei.part_id', '=', 'p.id');

        $query->select([
            'e.id as employee_id', 'ei.fullname as employee_name',
            'com.name as company', 'd.name as department', 'p.name as part',
            DB::raw("(SELECT COUNT(DISTINCT(project_quotations.customer_id)) FROM project_quotations
                                WHERE project_quotations.created_by = e.id
                                AND DATE(project_quotations.created_at) >= '$date_following' AND DATE(project_quotations.created_at) < '$date_end'
                                GROUP BY project_quotations.created_by) as total_customer_pro_following"),

            DB::raw("(SELECT COUNT(DISTINCT(project_quotations.customer_id)) FROM project_quotations
                                WHERE project_quotations.created_by = e.id
                                AND DATE(project_quotations.created_at) >= '$date_taken_care' AND DATE(project_quotations.created_at) < '$date_end'
                                GROUP BY project_quotations.created_by) as total_customer_pro_taken_care"),

            DB::raw("(SELECT COUNT(DISTINCT(quotations.customer_id)) FROM quotations
                                WHERE quotations.created_by = e.id
                                AND DATE(quotations.created_at) >= '$date_following' AND DATE(quotations.created_at) < '$date_end'
                                GROUP BY quotations.created_by) as total_customer_quotation_following"),

            DB::raw("(SELECT COUNT(DISTINCT(quotations.customer_id)) FROM quotations
                                WHERE quotations.created_by = e.id
                                AND DATE(quotations.created_at) >= '$date_taken_care' AND DATE(quotations.created_at) < '$date_end'
                                GROUP BY quotations.created_by) as total_customer_quotation_taken_care"),

            DB::raw("(SELECT COUNT(DISTINCT(service_quotations.customer_id)) FROM service_quotations
                                WHERE service_quotations.created_by = e.id
                                AND DATE(service_quotations.created_at) >= '$date_following' AND DATE(service_quotations.created_at) < '$date_end'
                                GROUP BY service_quotations.created_by) as total_customer_service_following"),
            DB::raw("(SELECT COUNT(DISTINCT(service_quotations.customer_id)) FROM service_quotations
                                WHERE service_quotations.created_by = e.id
                                AND DATE(service_quotations.created_at) >= '$date_taken_care' AND DATE(service_quotations.created_at) < '$date_end'
                                GROUP BY service_quotations.created_by) as total_customer_service_taken_care"),

            DB::raw("(SELECT COUNT(DISTINCT(customer_registers.customer_id)) FROM customer_registers
                                WHERE customer_registers.employee_id = e.id
                                AND DATE(customer_registers.expired_date) < '$date_end'
                                GROUP BY customer_registers.employee_id) as total_customer_register"),

        ])->groupBy(['e.id', 'com.name', 'd.name', 'p.name', 'ei.fullname']);

        return self::customerCareFrequencyFilter($query, $request);
    }

    public static function customerCareFrequencyFilter($query, $request)
    {

        if (!empty($request->companies)) {
            $query = $query->whereIn('com.id', $request->companies);
        }

        if (!empty($request->departments)) {
            $query = $query->whereIn('d.id', $request->departments);
        }

        if (!empty($request->parts)) {
            if (!in_array('not_in_part', $request->parts)) {
                $query->whereIn('p.id', $request->parts);
            } else {
                $request->parts = array_diff($request->parts, ['not_in_part']);
                $query = $query->where(function ($q) use ($request) {
                    return $q->whereIn('p.id', $request->parts)->orWhereNull('p.id');
                });
            }
        }

        if (!empty($request->employees)) {
            $query = $query->whereIn('e.id', $request->employees);
        }

        return $query;
    }

    public static function summaryCustomerCareFrequency($request, $date_following, $date_taken_care)
    {
        $date_end = addDay(Carbon::now());

        $result_project_following = self::from('project_quotations as q')
            ->select("q.customer_id as customer_id_following")
            ->join('employees as e', 'q.created_by', '=', 'e.id')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->leftJoin('companies as com', 'ei.company_id', '=', 'com.id')
            ->leftJoin('departments as d', 'ei.department_id', '=', 'd.id')
            ->leftJoin('parts as p', 'ei.part_id', '=', 'p.id')
            ->whereDate('q.created_at', '>=', $date_following)
            ->whereDate('q.created_at', '<', $date_end)
            ->groupBy('customer_id_following');

        $result_quotation_following = self::from('quotations as q')
            ->select("q.customer_id as customer_id_following")
            ->join('employees as e', 'q.created_by', '=', 'e.id')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->leftJoin('companies as com', 'ei.company_id', '=', 'com.id')
            ->leftJoin('departments as d', 'ei.department_id', '=', 'd.id')
            ->leftJoin('parts as p', 'ei.part_id', '=', 'p.id')
            ->whereDate('q.created_at', '>=', $date_following)
            ->whereDate('q.created_at', '<', $date_end)
            ->groupBy('customer_id_following');

        $result_service_following = self::from('service_quotations as q')
            ->select("q.customer_id as customer_id_following")
            ->join('employees as e', 'q.created_by', '=', 'e.id')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->leftJoin('companies as com', 'ei.company_id', '=', 'com.id')
            ->leftJoin('departments as d', 'ei.department_id', '=', 'd.id')
            ->leftJoin('parts as p', 'ei.part_id', '=', 'p.id')
            ->whereDate('q.created_at', '>=', $date_following)
            ->whereDate('q.created_at', '<', $date_end)
            ->groupBy('customer_id_following');

        $result_project_taken = self::from('project_quotations as q')
            ->select("q.customer_id as customer_id_taken")
            ->join('employees as e', 'q.created_by', '=', 'e.id')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->leftJoin('companies as com', 'ei.company_id', '=', 'com.id')
            ->leftJoin('departments as d', 'ei.department_id', '=', 'd.id')
            ->leftJoin('parts as p', 'ei.part_id', '=', 'p.id')
            ->whereDate('q.created_at', '>=', $date_taken_care)
            ->whereDate('q.created_at', '<', $date_end)
            ->groupBy('customer_id_taken');

        $result_quotation_taken = self::from('quotations as q')
            ->select("q.customer_id as customer_id_taken")
            ->join('employees as e', 'q.created_by', '=', 'e.id')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->leftJoin('companies as com', 'ei.company_id', '=', 'com.id')
            ->leftJoin('departments as d', 'ei.department_id', '=', 'd.id')
            ->leftJoin('parts as p', 'ei.part_id', '=', 'p.id')
            ->whereDate('q.created_at', '>=', $date_taken_care)
            ->whereDate('q.created_at', '<', $date_end)
            ->groupBy('customer_id_taken');

        $result_service_taken = self::from('service_quotations as q')
            ->select("q.customer_id as customer_id_taken")
            ->join('employees as e', 'q.created_by', '=', 'e.id')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->leftJoin('companies as com', 'ei.company_id', '=', 'com.id')
            ->leftJoin('departments as d', 'ei.department_id', '=', 'd.id')
            ->leftJoin('parts as p', 'ei.part_id', '=', 'p.id')
            ->whereDate('q.created_at', '>=', $date_taken_care)
            ->whereDate('q.created_at', '<', $date_end)
            ->groupBy('customer_id_taken');

        $result_register = self::from('customer_registers as q')
            ->select("q.customer_id as customer_id_register")
            ->join('employees as e', 'q.employee_id', '=', 'e.id')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->leftJoin('companies as com', 'ei.company_id', '=', 'com.id')
            ->leftJoin('departments as d', 'ei.department_id', '=', 'd.id')
            ->leftJoin('parts as p', 'ei.part_id', '=', 'p.id')
            ->whereDate('q.expired_date', '<', $date_end)
            ->groupBy('customer_id_register');


        $result_project_following = self::quotationCountFilter($result_project_following, $request)->pluck('customer_id_following')->toArray();
        $result_quotation_following = self::quotationCountFilter($result_quotation_following, $request)->pluck('customer_id_following')->toArray();
        $result_service_following = self::quotationCountFilter($result_service_following, $request)->pluck('customer_id_following')->toArray();

        $total_following = count(array_unique(array_merge($result_project_following, $result_quotation_following, $result_service_following)));

        $result_project_taken = self::quotationCountFilter($result_project_taken, $request)->pluck('customer_id_taken')->toArray();
        $result_quotation_taken = self::quotationCountFilter($result_quotation_taken, $request)->pluck('customer_id_taken')->toArray();
        $result_service_taken = self::quotationCountFilter($result_service_taken, $request)->pluck('customer_id_taken')->toArray();

        $total_taken_care = count(array_unique(array_merge($result_project_taken, $result_quotation_taken, $result_service_taken)));

        $result_register = self::quotationCountFilter($result_register, $request)->pluck('customer_id_register')->toArray();

        $total = [
            'total_following' => $total_following,
            'total_taken_care' => $total_taken_care,
            'taken_care_percent' => 0,
            'total_register' => count($result_register),
            'customer_taken_care_percent' => 0,
            'customer_taken_following_percent' => 0,
        ];
        return $total;
    }

    public static function makeQuerySuccessRateQuotation()
    {
        return self::query()->from('employees as e')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('quotations as q', 'q.created_by', '=', 'e.id')
            ->whereIn('q.status', [1, 4]);
    }

    public static function makeQuerySuccessRateQuotationTmp()
    {
        return self::query()->from('employees as e')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('quotations as q', 'q.created_by', '=', 'e.id')
            ->whereNotIn('q.status', [3]);
    }

    public static function makeQuerySuccessRateFirmQuotation()
    {
        return self::query()->from('employees as e')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('firm_quotations as fq', 'fq.created_by', '=', 'e.id')
            ->whereIn('fq.status', [2,3]);
    }

    public static function makeQuerySuccessRateFirmQuotationTmp()
    {
        return self::query()->from('employees as e')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('firm_quotations as fq', 'fq.created_by', '=', 'e.id')
            ->whereNotIn('fq.status', [1]);
    }

    public static function makeQuerySuccessRateServiceQuotationTmp()
    {
        return self::query()->from('employees as e')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('service_quotations as sq', 'sq.created_by', '=', 'e.id')
            ->whereNotIn('sq.status', [3]);
    }

    public static function makeQuerySuccessRateContract()
    {
        return self::query()->from('employees as e')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('contracts as c', 'c.created_by', '=', 'e.id')
            ->where(function ($q) {
                $q->where(function ($q1) {
                    $q1->where('c.type', Contract::DON_HANG)->where('c.status', 1);
                })->orWhere(function ($q1) {
                    $q1->where('c.type', Contract::DON_HANG_THANH_LY)->where('c.status', 1);
                })->orWhere(function ($q1) {
                    $q1->where('c.type', Contract::HOP_DONG)->where('c.status', 6);
                })->orWhere(function ($q1) {
                    $q1->where('c.type', Contract::HOP_DONG_THANH_LY)->where('c.status', 6);
                })->orWhere(function ($q1) {
                    $q1->where('c.type', Contract::HOP_DONG_NGUYEN_TAC)->where('c.status', 1);
                });
            });
    }

    public static function makeQuerySuccessRateContractTmp()
    {
        return self::query()->from('employees as e')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('contracts as c', 'c.created_by', '=', 'e.id')
            ->whereNotIn('c.status', [1,3]);
    }

    public static function quotationSuccessRateByCompany($request)
    {
        $query_quotation = self::makeQuerySuccessRateQuotation();
        $query_quotation = self::quotationSuccessRateFilter($query_quotation, $request, 'q');

        $query_quotation->leftJoin('companies as com', 'ei.company_id', '=', 'com.id')
            ->select([
                'ei.company_id as company_id', 'com.name as company',
                DB::raw('SUM(q.payed_cost)  as quotation_value'),
                DB::raw('COUNT(q.id) as quotation_qty'),
            ])
            ->groupBy(['company_id', 'company'])
            ->orderBy('company');

        $unionQuotation = self::makeQuerySuccessRateFirmQuotation();
        $unionQuotation = self::quotationSuccessRateFilter($unionQuotation, $request, 'fq');

        $unionQuotation = $unionQuotation
            ->leftJoin('companies as com', 'ei.company_id', '=', 'com.id')
            ->select([
                'ei.company_id as company_id', 'com.name as company',
                DB::raw('SUM(fq.total_after_vat) as quotation_value'),
                DB::raw('COUNT(fq.id) as quotation_qty'),
            ])
            ->groupBy(['company_id', 'company'])
            ->orderBy('company');

        $query_quotation = $query_quotation->union($unionQuotation);

        $query_quotation = DB::query()->fromSub($query_quotation, 'p_pn')
            ->select([
                'company_id', 'company',
                DB::raw('SUM(quotation_value) as quotation_value'),
                DB::raw('SUM(quotation_qty) as quotation_qty'),
            ])
            ->groupBy(['company_id', 'company']);


        $query_contract = self::makeQuerySuccessRateContract();
        $query_contract = self::quotationSuccessRateFilter($query_contract, $request, 'c');

        $query_contract = $query_contract->select([
            'ei.company_id as company_id',
            DB::raw('SUM(c.payed_cost) as contract_value'),
            DB::raw('COUNT(c.id)  as contract_qty'),
        ])->groupBy(['company_id']);

        $unionContract = self::query()->from('employees as e')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('firm_contracts as fc', 'fc.created_by', '=', 'e.id')
            ->whereIn('fc.status', [3,6,7,8,9,10]);
        $unionContract = self::quotationSuccessRateFilter($unionContract, $request, 'fc');

        $unionContract = $unionContract->select([
            'ei.company_id as company_id',
            DB::raw('SUM(fc.total_cost) as contract_value'),
            DB::raw('COUNT(fc.id) as contract_qty'),
        ])->groupBy(['company_id']);


        $query_contract = $query_contract->union($unionContract);

        $query_contract = DB::query()->fromSub($query_contract, 'qc')
            ->select([
                'company_id',
                DB::raw('SUM(contract_value) as contract_value'),
                DB::raw('SUM(contract_qty) as contract_qty'),
            ])
            ->groupBy(['company_id']);

//        $query_contract->select([
//            'ei.company_id as company_id',
//            DB::raw('SUM(c.payed_cost) as contract_value'),
//            DB::raw('COUNT(c.id)  as contract_qty'),
//        ])->groupBy(['company_id']);


        return DB::table(DB::raw("({$query_quotation->toRawSql()}) as quotation"))
            ->joinSub($query_contract, 'contract', function ($join) {
                $join->on('quotation.company_id', '=', 'contract.company_id');
            })
            ->select([
                'quotation.*', 'contract.contract_value', 'contract.contract_qty'
            ])->orderBy('contract_qty', 'desc');
    }

    public static function quotationSuccessRateByDepartment($request, $company_id = null)
    {
        $query_quotation = self::makeQuerySuccessRateQuotation();
        if ($company_id) {
            $query_quotation->where('ei.company_id', $company_id);
        }

        $query_quotation = self::quotationSuccessRateFilter($query_quotation, $request, 'q');

        $query_quotation->leftJoin('departments as d', 'ei.department_id', '=', 'd.id')
            ->select([
                'ei.department_id as department_id', 'd.name as department',
                DB::raw('SUM(q.payed_cost) as quotation_value'),
                DB::raw('COUNT(q.id) as quotation_qty'),
            ])
            ->groupBy(['department_id', 'department'])
            ->orderBy('department');

        $unionQuotation = self::makeQuerySuccessRateFirmQuotation();
        if ($company_id) {
            $unionQuotation->where('ei.company_id', $company_id);
        }
        $unionQuotation = self::quotationSuccessRateFilter($unionQuotation, $request, 'fq');

        $unionQuotation = $unionQuotation
            ->leftJoin('departments as d', 'ei.department_id', '=', 'd.id')
            ->select([
                'ei.department_id as department_id', 'd.name as department',
                DB::raw('SUM(fq.total_after_vat) as quotation_value'),
                DB::raw('COUNT(fq.id) as quotation_qty'),
            ])
            ->groupBy(['department_id', 'department'])
            ->orderBy('department');

        $query_quotation = $query_quotation->union($unionQuotation);

        $query_quotation = \Illuminate\Support\Facades\DB::query()->fromSub($query_quotation, 'p_pn')
            ->select([
                'department_id', 'department',
                DB::raw('SUM(quotation_value) as quotation_value'),
                DB::raw('SUM(quotation_qty) as quotation_qty'),
            ])
            ->groupBy(['department_id']);

        $query_contract = self::makeQuerySuccessRateContract()
            ->select([
                'ei.department_id as department_id',
                DB::raw('SUM(c.payed_cost) as contract_value'),
                DB::raw('COUNT(c.id) as contract_qty'),
            ])->groupBy(['department_id']);

        $query_contract = self::quotationSuccessRateFilter($query_contract, $request, 'c');

        $unionContract = self::query()->from('employees as e')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('firm_contracts as fc', 'fc.created_by', '=', 'e.id')
            ->whereIn('fc.status', [3,6,7,8,9,10])
            ->select([
                'ei.department_id as department_id',
                DB::raw('SUM(fc.total_cost) as contract_value'),
                DB::raw('COUNT(fc.id) as contract_qty'),
            ])->groupBy(['department_id']);

        $unionContract = self::quotationSuccessRateFilter($unionContract, $request, 'fc');

        $query_contract = $query_contract->union($unionContract);

        $query_contract = DB::query()->fromSub($query_contract, 'qc')
            ->select([
                'department_id',
                DB::raw('SUM(contract_value) as contract_value'),
                DB::raw('SUM(contract_qty) as contract_qty'),
            ])
            ->groupBy(['department_id']);


//        $query_contract->select([
//            'ei.department_id as department_id',
//            DB::raw('SUM(c.payed_cost) + SUM(fc.total_cost)as contract_value'),
//            DB::raw('COUNT(c.id) + COUNT(fc.id) as contract_qty'),
//        ])->groupBy(['department_id']);

        return DB::table(DB::raw("({$query_quotation->toRawSql()}) as quotation"))
            ->joinSub($query_contract, 'contract', function ($join) {
                $join->on('quotation.department_id', '=', 'contract.department_id');
            })
            ->select([
                'quotation.*', 'contract.contract_value', 'contract.contract_qty'
            ])->orderBy('contract_qty', 'desc');
    }

    public static function quotationSuccessRateByPart($request, $department_id = null)
    {
        $query_quotation = self::makeQuerySuccessRateQuotation();
        if ($department_id) {
            $query_quotation->where('ei.department_id', $department_id);
        }
        $query_quotation = self::quotationSuccessRateFilter($query_quotation, $request, 'q');

        $query_quotation->leftJoin('parts as p', 'ei.part_id', '=', 'p.id')
            ->select([
                'ei.part_id as part_id', 'p.name as part',
                DB::raw('SUM(q.payed_cost) as quotation_value'),
                DB::raw('COUNT(q.id) as quotation_qty'),
            ])
            ->groupBy(['part_id', 'part'])
            ->orderBy('part');

        $unionQuotation = self::makeQuerySuccessRateFirmQuotation();
        if ($department_id) {
            $unionQuotation->where('ei.department_id', $department_id);
        }
        $unionQuotation = self::quotationSuccessRateFilter($unionQuotation, $request, 'fq');

        $unionQuotation = $unionQuotation
            ->leftJoin('parts as p', 'ei.part_id', '=', 'p.id')
            ->select([
                'ei.part_id as part_id', 'p.name as part',
                DB::raw('SUM(fq.total_after_vat) as quotation_value'),
                DB::raw('COUNT(fq.id) as quotation_qty'),
            ])
            ->groupBy(['part_id', 'part'])
            ->orderBy('part');


        $query_quotation = $query_quotation->union($unionQuotation);
        $query_quotation = \Illuminate\Support\Facades\DB::query()->fromSub($query_quotation, 'p_pn')
            ->select([
                'part_id', 'part',
                DB::raw('SUM(quotation_value) as quotation_value'),
                DB::raw('SUM(quotation_qty) as quotation_qty'),
            ])
            ->groupBy(['part_id', 'part'])
            ->orderBy('part');

        $query_contract = self::makeQuerySuccessRateContract()->select([
            'ei.part_id as part_id',
            DB::raw('SUM(c.payed_cost) as contract_value'),
            DB::raw('COUNT(c.id)  as contract_qty'),
        ])->groupBy(['part_id']);

        $query_contract = self::quotationSuccessRateFilter($query_contract, $request, 'c');

        $unionContract = self::query()->from('employees as e')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('firm_contracts as fc', 'fc.created_by', '=', 'e.id')
            ->whereIn('fc.status', [3,6,7,8,9,10])
            ->select([
                'ei.part_id as part_id',
                DB::raw('SUM(fc.total_cost) as contract_value'),
                DB::raw('COUNT(fc.id) as contract_qty'),
            ])->groupBy(['part_id']);

        $unionContract = self::quotationSuccessRateFilter($unionContract, $request, 'fc');

        $query_contract = $query_contract->union($unionContract);

        $query_contract = DB::query()->fromSub($query_contract, 'qc')
            ->select([
                'part_id',
                DB::raw('SUM(contract_value) as contract_value'),
                DB::raw('SUM(contract_qty) as contract_qty'),
            ])
            ->groupBy(['part_id']);

        return DB::table(DB::raw("({$query_quotation->toRawSql()}) as quotation"))
            ->joinSub($query_contract, 'contract', function ($join) {
                $join->on('quotation.part_id', '=', 'contract.part_id');
            })
            ->select([
                'quotation.*', 'contract.contract_value', 'contract.contract_qty'
            ])->orderBy('contract_qty', 'desc');
    }

    public static function quotationSuccessRateByEmployee($request, $department_id = null, $part_id = null)
    {
        $query_quotation = self::makeQuerySuccessRateQuotation();
        if ($department_id) {
            $query_quotation->where('ei.department_id', $department_id);
        }
        if ($part_id) {
            $query_quotation->where('ei.part_id', $part_id);
        }
        $query_quotation
            ->select([
                'e.id as employee_id', 'ei.fullname as employee_name',
                DB::raw('SUM(q.payed_cost) as quotation_value'),
                DB::raw('COUNT(q.id) as quotation_qty'),
            ])
            ->groupBy(['employee_id', 'employee_name'])
            ->orderBy('employee_name');

        $query_quotation = self::quotationSuccessRateFilter($query_quotation, $request, 'q');

        $unionQuotation = self::makeQuerySuccessRateFirmQuotation();
        if ($department_id) {
            $unionQuotation->where('ei.department_id', $department_id);
        }
        if ($part_id) {
            $unionQuotation->where('ei.part_id', $part_id);
        }

        $unionQuotation = $unionQuotation
            ->select([
                'e.id as employee_id', 'ei.fullname as employee_name',
                DB::raw('SUM(fq.total_after_vat) as quotation_value'),
                DB::raw('COUNT(fq.id) as quotation_qty'),
            ])
            ->groupBy(['employee_id', 'employee_name'])
            ->orderBy('employee_name');

        $unionQuotation = self::quotationSuccessRateFilter($unionQuotation, $request, 'fq');

        $query_quotation = $query_quotation->union($unionQuotation);
        $query_quotation = \Illuminate\Support\Facades\DB::query()->fromSub($query_quotation, 'p_pn')
            ->select([
                'employee_id', 'employee_name',
                DB::raw('SUM(quotation_value) as quotation_value'),
                DB::raw('SUM(quotation_qty) as quotation_qty'),
            ])
            ->groupBy(['employee_id', 'employee_name'])
            ->orderBy('employee_name');

        $query_contract = self::makeQuerySuccessRateContract()->select([
            'e.id as employee_id',
            DB::raw('SUM(c.payed_cost) as contract_value'),
            DB::raw('COUNT(c.id) as contract_qty'),
        ])->groupBy(['employee_id']);


        $query_contract = self::quotationSuccessRateFilter($query_contract, $request, 'c');

        $unionContract = self::query()->from('employees as e')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('firm_contracts as fc', 'fc.created_by', '=', 'e.id')
            ->whereIn('fc.status', [3,6,7,8,9,10])
            ->select([
                'e.id as employee_id',
                DB::raw('SUM(fc.total_cost) as contract_value'),
                DB::raw('COUNT(fc.id) as contract_qty'),
            ])->groupBy(['employee_id']);

        $unionContract = self::quotationSuccessRateFilter($unionContract, $request, 'fc');

        $query_contract = $query_contract->union($unionContract);

        $query_contract = DB::query()->fromSub($query_contract, 'qc')
            ->select([
                'employee_id',
                DB::raw('SUM(contract_value) as contract_value'),
                DB::raw('SUM(contract_qty) as contract_qty'),
            ])
            ->groupBy(['employee_id']);

        return DB::table(DB::raw("({$query_quotation->toRawSql()}) as quotation"))
            ->joinSub($query_contract, 'contract', function ($join) {
                $join->on('quotation.employee_id', '=', 'contract.employee_id');
            })
            ->select(['quotation.*', 'contract.contract_value', 'contract.contract_qty'])
            ->orderBy('contract_qty', 'desc');
    }

    /**
     * @param $request
     * @param $department_id
     * @param $part_id
     * @return mixed
     * xuất excel tỉ lệ báo giá thành công từng nhân viên
     */
    public static function quotationSuccessRateByEmployeeTpm($request, $department_id = null, $part_id = null)
    {
        $from = date('2022-01-01');
        $to = date('2022-12-31');

        $query_quotation = self::makeQuerySuccessRateQuotationTmp();
        $query_quotation->whereBetween('q.created_at', [$from, $to]);
        $query_quotation = self::quotationSuccessRateFilter($query_quotation, $request, 'q');

        if ($department_id) {
            $query_quotation->where('ei.department_id', $department_id);
        }
        if ($part_id) {
            $query_quotation->where('ei.part_id', $part_id);
        }
        $query_quotation
            ->select([
                'e.id as employee_id', 'ei.fullname as employee_name', 'ei.code as employee_code',
                DB::raw('SUM(q.payed_cost) as quotation_value'),
                DB::raw('COUNT(q.id) as quotation_qty'),
            ])
            ->groupBy(['employee_id'])
            ->orderBy('employee_name');


        $unionQuotation = self::makeQuerySuccessRateFirmQuotationTmp();
        $unionQuotation->whereBetween('fq.created_at', [$from, $to]);
        $unionQuotation = self::quotationSuccessRateFilter($unionQuotation, $request, 'fq');

        if ($department_id) {
            $unionQuotation->where('ei.department_id', $department_id);
        }
        if ($part_id) {
            $unionQuotation->where('ei.part_id', $part_id);
        }

        $unionQuotation = $unionQuotation
            ->select([
                'e.id as employee_id', 'ei.fullname as employee_name', 'ei.code as employee_code',
                DB::raw('SUM(fq.total_after_vat) as quotation_value'),
                DB::raw('COUNT(fq.id) as quotation_qty'),
            ])
            ->groupBy(['employee_id'])
            ->orderBy('employee_name');

        $unionServiceQuotation = self::makeQuerySuccessRateServiceQuotationTmp();
        $unionServiceQuotation->whereBetween('sq.created_at', [$from, $to]);
        $unionServiceQuotation = self::quotationSuccessRateFilter($unionServiceQuotation, $request, 'sq');
        if ($department_id) {
            $unionServiceQuotation->where('ei.department_id', $department_id);
        }
        if ($part_id) {
            $unionServiceQuotation->where('ei.part_id', $part_id);
        }

        $unionServiceQuotation = $unionServiceQuotation
            ->select([
                'e.id as employee_id', 'ei.fullname as employee_name', 'ei.code as employee_code',
                DB::raw('SUM(sq.payed_cost) as quotation_value'),
                DB::raw('COUNT(sq.id) as quotation_qty'),
            ])
            ->groupBy(['employee_id'])
            ->orderBy('employee_name');


        $query_quotation = $query_quotation->union($unionQuotation)->union($unionServiceQuotation);
        $query_quotation = \Illuminate\Support\Facades\DB::query()->fromSub($query_quotation, 'p_pn')
            ->select([
                'employee_id', 'employee_name', 'employee_code',
                DB::raw('SUM(quotation_value) as quotation_value'),
                DB::raw('SUM(quotation_qty) as quotation_qty'),
            ])
            ->groupBy(['employee_id'])
            ->orderBy('employee_name');

        $ids_contracts = ContractHasQuotation::query()
            ->select(DB::raw('*, max(contract_id) as id'))
            ->groupBy('quotation_id')
            ->get()->pluck('id')->toArray();

        $query_contract = self::makeQuerySuccessRateContractTmp()
            ->whereIn('c.id', $ids_contracts)
            ->whereBetween('c.created_at', [$from, $to])
            ->select([
            'e.id as employee_id',
            'ei.code as employee_code',
            DB::raw('SUM(c.payed_cost) as contract_value'),
            DB::raw('COUNT(c.id) as contract_qty'),
        ])->groupBy(['employee_id']);


        $query_contract = self::quotationSuccessRateFilter($query_contract, $request, 'c');

        $unionContract = self::query()->from('employees as e')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('firm_contracts as fc', 'fc.created_by', '=', 'e.id')
            ->whereNotIn('fc.status', [1,3])
            ->whereBetween('fc.created_at', [$from, $to])
            ->select([
                'e.id as employee_id',
                'ei.code as employee_code',
                DB::raw('SUM(fc.total_cost) as contract_value'),
                DB::raw('COUNT(fc.id) as contract_qty'),
            ])->groupBy(['employee_id']);

        $unionContract = self::quotationSuccessRateFilter($unionContract, $request, 'fc');

        $ids_service_contracts = ServiceContractHasQuotation::query()
            ->select(DB::raw('*, max(service_contract_id) as id'))
            ->groupBy('service_quotation_id')
            ->get()->pluck('id')->toArray();

        $unionServiceContract = self::query()->from('employees as e')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('service_contracts as sc', 'sc.created_by', '=', 'e.id')
            ->whereIn('sc.id', $ids_service_contracts)
            ->whereNotIn('sc.status', [1,3])
            ->whereBetween('sc.created_at', [$from, $to])
            ->select([
                'e.id as employee_id',
                'ei.code as employee_code',
                DB::raw('SUM(sc.payed_cost) as contract_value'),
                DB::raw('COUNT(sc.id) as contract_qty'),
            ])->groupBy(['employee_id']);

        $query_contract = $query_contract->union($unionContract)->union($unionServiceContract);

        $query_contract = DB::query()->fromSub($query_contract, 'qc')
            ->select([
                'employee_id',
                DB::raw('SUM(contract_value) as contract_value'),
                DB::raw('SUM(contract_qty) as contract_qty'),
            ])
            ->groupBy(['employee_id']);

        return DB::table(DB::raw("({$query_quotation->toRawSql()}) as quotation"))
            ->joinSub($query_contract, 'contract', function ($join) {
                $join->on('quotation.employee_id', '=', 'contract.employee_id');
            })
            ->select([
                'quotation.*', 'contract.contract_value', 'contract.contract_qty',
                \Illuminate\Support\Facades\DB::raw('contract.contract_qty / quotation.quotation_qty * 100 as rate')
            ])->orderBy('rate', 'desc');
    }


    public static function saveHistoryPosition($fieldOriginal, $fieldChange, $employee_info) {
        $employee = Employee::query()->where('employee_info_id', $employee_info->id)->first();

        if(@$fieldChange['employee_role_id']) {
            $history = new EmployeeHistory();
            $history->employee_version_id = 1;
            $history->column_name = 'employee_role_id';
            $history->old_value = @$fieldOriginal['employee_role_id'] ? json_encode([$fieldOriginal['employee_role_id']]) : json_encode([]);
            $history->new_value = json_encode([$fieldChange['employee_role_id']]);
            $history->employee_id = $employee->id;
            $history->employee_info_id = $employee_info->id;
            $history->company_id = $employee_info->company_id;
            $history->save();
        }

        if(@$fieldChange['employee_work_position_id']) {
            $history = new EmployeeHistory();
            $history->employee_version_id = 1;
            $history->column_name = 'employee_work_position_id';
            $history->old_value = @$fieldOriginal['employee_work_position_id'] ? json_encode([$fieldOriginal['employee_work_position_id']]) : json_encode([]);
            $history->new_value = json_encode([$fieldChange['employee_work_position_id']]);
            $history->employee_id = $employee->id;
            $history->employee_info_id = $employee_info->id;
            $history->company_id = $employee_info->company_id;
            $history->save();
        }

    }

    public static function getAccoungtingWarehouses($company_id = null)
    {
        if($company_id) {
            $employees = self::whereHas('info', function($query) use ($company_id){
                $query->where('company_id', $company_id);
            })->get();
        } else {
            $employees = self::all();
        }

        $arr = [];
        foreach($employees as $employee) {
            if($employee->can('Kế toán kho')) {
                array_push($arr, $employee->id);
            }
        }
        return $arr;
    }

    public static function withPermissionCompany($permissions)
    {
        $employees = Employee::query();
        $permission = Permission::where('name', $permissions)->first();
        $roleId = [];
        $companyId = [];
        if ($permission) {
            $role_has_permissions= \DB::table('role_has_permissions')->where('permission_id', $permission->id)
                ->where('company_id',  auth()->user()->info->company_id)
                ->get();
            foreach ($role_has_permissions as $p) {
                $roleId[] = $p->role_id;
                $companyId[] = $p->company_id;
            }
        }
        $employees->join('employee_has_roles', 'employee_has_roles.employee_id', '=', 'employees.id')
            ->whereIn('employee_has_roles.role_id', $roleId)
            ->whereIn('employee_has_roles.company_id', $companyId);
        return $employees;
    }
}
