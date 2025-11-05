<?php
namespace App\Services\Reports;

use App\Model\Customers\WrServiceQuotation;
use App\Model\Plan\Market\MarketCompanyPlan;
use App\Model\Plan\Market\MarketDepartmentPlan;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use App\Model\Target\Department\BusinessTargetForCustomer;
use App\Model\Target\Department\BusinessTargetForDepartment;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TargetBussinessEmployeeService {

    public static function getTargetEmployeeReportSearchData($request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo tổng công ty'),
            'is_company' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo công ty'),
            'is_department' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo phòng ban'),
            'is_part' => false,
        ];
        // Get Market Plan
        $datas = self::getTagetBussinessDepartment($request, $permissions);
        if ($request->type == 1) {
            $employee = self::getTagetBussinessEmployee($request, $permissions, ['d.plan_department_id', 'e.employee_id']);
            $province = self::getTagetBussinessProvince($request, $permissions, ['d.plan_department_id', 'e.employee_id', 'p.province_id']);
            $datas = $datas->map(function ($department) use ($request, $permissions, $employee, $province) {
                $e_business_target_for_employee_id = json_decode($department['e_business_target_for_employee_id'] ?? '', true) ?? [];
                $customers = BusinessTargetForCustomer::whereIn('business_target_for_employee_id', $e_business_target_for_employee_id)
                ->select(DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_product_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as p_customer_id'), DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_service_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as s_customer_id'))
                ->first();
                $p_number_customer = json_decode($customers['p_customer_id'] ?? '', true) ?? [];
                $department['p_customer_id'] = array_values(array_filter(array_unique($p_number_customer), function($item) {
                    return $item !== null;
                })) ?? [];
                $s_number_customer = json_decode($customers['s_customer_id'] ?? '', true) ?? [];
                $department['s_customer_id'] = array_values(array_filter(array_unique($s_number_customer), function($item) {
                    return $item !== null;
                })) ?? [];

                $employee_ary = $employee->toArray();
                $co_employee = collect($employee_ary)
                    ->where('plan_department_id', $department['plan_department_id'])
                    ->values();
                $department['sub1'] = $co_employee->map(function ($emp) use ($province) {
                    $e_business_target_for_employee_id = json_decode($emp['e_business_target_for_employee_id'] ?? '', true) ?? [];
                    $customers = BusinessTargetForCustomer::whereIn('business_target_for_employee_id', $e_business_target_for_employee_id)
                    ->select(DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_product_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as p_customer_id'), DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_service_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as s_customer_id'))
                    ->first();
                    $p_number_customer = json_decode($customers['p_customer_id'] ?? '', true) ?? [];
                    $emp['p_customer_id'] = array_values(array_filter(array_unique($p_number_customer), function($item) {
                        return $item !== null;
                    })) ?? [];
                    $s_number_customer = json_decode($customers['s_customer_id'] ?? '', true) ?? [];
                    $emp['s_customer_id'] = array_values(array_filter(array_unique($s_number_customer), function($item) {
                        return $item !== null;
                    })) ?? [];
                    $province_ary = $province->toArray();
                    $co_province = collect($province_ary)
                        ->where('plan_department_id', $emp['plan_department_id'])
                        ->where('employee_id', $emp['employee_id'])
                        ->values();
                    $emp['sub2'] = $co_province->map(function ($pr) {
                        $e_business_target_for_employee_id = json_decode($pr['e_business_target_for_employee_id'] ?? '' , true) ?? [];
                        $customers = BusinessTargetForCustomer::whereIn('business_target_for_employee_id', $e_business_target_for_employee_id)
                        ->select(DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_product_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as p_customer_id'), DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_service_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as s_customer_id'))
                        ->first();
                        $p_number_customer = json_decode($customers['p_customer_id'] ?? '', true) ?? [];
                        $pr['p_customer_id'] = array_values(array_filter(array_unique($p_number_customer), function($item) {
                            return $item !== null;
                        })) ?? [];
                        $s_number_customer = json_decode($customers['s_customer_id'] ?? '', true) ?? [];
                        $pr['s_customer_id'] = array_values(array_filter(array_unique($s_number_customer), function($item) {
                            return $item !== null;
                        })) ?? [];
                        return $pr;
                    });
                    return $emp;
                });
                return $department;
            });
        } else {
            $employee = self::getTagetBussinessEmployee($request, $permissions, ['d.plan_department_id', 'p.province_id', 'e.employee_id']);
            $province = self::getTagetBussinessProvince($request, $permissions, ['d.plan_department_id', 'p.province_id']);
            $datas = $datas->map(function ($department) use ($request, $permissions, $employee, $province) {
                $e_business_target_for_employee_id = json_decode($department['e_business_target_for_employee_id'] ?? '', true) ?? [];
                $customers = BusinessTargetForCustomer::whereIn('business_target_for_employee_id', $e_business_target_for_employee_id)
                ->select(DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_product_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as p_customer_id'), DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_service_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as s_customer_id'))
                ->first();
                $p_number_customer = json_decode($customers['p_customer_id'] ?? '', true) ?? [];
                $department['p_customer_id'] = array_values(array_filter(array_unique($p_number_customer), function($item) {
                    return $item !== null;
                })) ?? [];
                $s_number_customer = json_decode($customers['s_customer_id'] ?? '', true) ?? [];
                $department['s_customer_id'] = array_values(array_filter(array_unique($s_number_customer), function($item) {
                    return $item !== null;
                })) ?? [];
                $province_ary = $province->toArray();
                $co_province = collect($province_ary)
                    ->where('plan_department_id', $department['plan_department_id'])
                    ->values();
                $department['sub1'] = $co_province->map(function ($emp) use ($employee) {
                    $e_business_target_for_employee_id = json_decode($emp['e_business_target_for_employee_id'] ?? '', true) ?? [];
                    $customers = BusinessTargetForCustomer::whereIn('business_target_for_employee_id', $e_business_target_for_employee_id)
                    ->select(DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_product_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as p_customer_id'), DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_service_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as s_customer_id'))
                    ->first();
                    $p_number_customer = json_decode($customers['p_customer_id'] ?? '', true) ?? [];
                    $emp['p_customer_id'] = array_values(array_filter(array_unique($p_number_customer), function($item) {
                        return $item !== null;
                    })) ?? [];
                    $s_number_customer = json_decode($customers['s_customer_id'] ?? '', true) ?? [];
                    $emp['s_customer_id'] = array_values(array_filter(array_unique($s_number_customer), function($item) {
                        return $item !== null;
                    })) ?? [];
                    $employee_ary = $employee->toArray();
                    $co_employee = collect($employee_ary)
                        ->where('plan_department_id', $emp['plan_department_id'])
                        ->where('province_id', $emp['province_id'])
                        ->values();
                    $emp['sub2'] = $co_employee->map(function ($pr) {
                        $e_business_target_for_employee_id = json_decode($pr['e_business_target_for_employee_id'] ?? '', true) ?? [];
                        $customers = BusinessTargetForCustomer::whereIn('business_target_for_employee_id', $e_business_target_for_employee_id)
                        ->select(DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_product_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as p_customer_id'), DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_service_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as s_customer_id'))
                        ->first();
                        $p_number_customer = json_decode($customers['p_customer_id'] ?? '', true) ?? [];
                        $pr['p_customer_id'] = array_values(array_filter(array_unique($p_number_customer), function($item) {
                            return $item !== null;
                        })) ?? [];
                        $s_number_customer = json_decode($customers['s_customer_id'] ?? '', true) ?? [];
                        $pr['s_customer_id'] = array_values(array_filter(array_unique($s_number_customer), function($item) {
                            return $item !== null;
                        })) ?? [];
                        return $pr;
                    });
                    return $emp;
                });
                return $department;
            });
        }
        return $datas;
    }

    public static function getTargetEmployeePermissionReportSearchData($request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo tổng công ty'),
            'is_company' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo công ty'),
            'is_department' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo phòng ban'),
            'is_part' => false,
        ];
        // Get Market Plan
        $datas = self::getTagetBussinessProvince($request, $permissions, ['d.plan_department_id', 'e.employee_id', 'p.province_id']);
        $datas = $datas->map(function ($department) {
            $e_business_target_for_employee_id = json_decode($department['e_business_target_for_employee_id'] ?? '', true) ?? [];
                $customers = BusinessTargetForCustomer::whereIn('business_target_for_employee_id', $e_business_target_for_employee_id)
                ->select(DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_product_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as p_customer_id'), DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_service_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as s_customer_id'))
                ->first();
                $p_number_customer = json_decode($customers['p_customer_id'] ?? '', true) ?? [];
                $department['p_customer_id'] = array_values(array_filter(array_unique($p_number_customer), function($item) {
                    return $item !== null;
                })) ?? [];
                $s_number_customer = json_decode($customers['s_customer_id'] ?? '', true) ?? [];
                $department['s_customer_id'] = array_values(array_filter(array_unique($s_number_customer), function($item) {
                    return $item !== null;
                })) ?? [];
            return $department;
        });
        return $datas;
    }

    public static function getTargetDepartmentPermissionReportSearchData($request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo tổng công ty'),
            'is_company' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo công ty'),
            'is_department' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo phòng ban'),
            'is_part' => false,
        ];
        // Get Market Plan
        if ($request->type == 1) {
            $datas = self::getTagetBussinessEmployee($request, $permissions, ['d.plan_department_id', 'e.employee_id']);
            $province = self::getTagetBussinessProvince($request, $permissions, ['d.plan_department_id', 'e.employee_id', 'p.province_id']);
            $datas = $datas->map(function ($department) use ($request, $permissions, $province) {
                $e_business_target_for_employee_id = json_decode($department['e_business_target_for_employee_id'] ?? '', true) ?? [];
                $customers = BusinessTargetForCustomer::whereIn('business_target_for_employee_id', $e_business_target_for_employee_id)
                ->select(DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_product_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as p_customer_id'), DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_service_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as s_customer_id'))
                ->first();
                $p_number_customer = json_decode($customers['p_customer_id'] ?? '', true) ?? [];
                $department['p_customer_id'] = array_values(array_filter(array_unique($p_number_customer), function($item) {
                    return $item !== null;
                })) ?? [];
                $s_number_customer = json_decode($customers['s_customer_id'] ?? '', true) ?? [];
                $department['s_customer_id'] = array_values(array_filter(array_unique($s_number_customer), function($item) {
                    return $item !== null;
                })) ?? [];
                $province_ary = $province->toArray();
                $co_province = collect($province_ary)
                    ->where('plan_department_id', $department['plan_department_id'])
                    ->where('employee_id', $department['employee_id'])
                    ->values();
                $department['sub1'] = $co_province->map(function ($pr) {
                    $e_business_target_for_employee_id = json_decode($pr['e_business_target_for_employee_id'] ?? '', true) ?? [];
                    $customers = BusinessTargetForCustomer::whereIn('business_target_for_employee_id', $e_business_target_for_employee_id)
                    ->select(DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_product_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as p_customer_id'), DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_service_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as s_customer_id'))
                    ->first();
                    $p_number_customer = json_decode($customers['p_customer_id'] ?? '', true) ?? [];
                    $pr['p_customer_id'] = array_values(array_filter(array_unique($p_number_customer), function($item) {
                        return $item !== null;
                    })) ?? [];
                    $s_number_customer = json_decode($customers['s_customer_id'] ?? '', true) ?? [];
                    $pr['s_customer_id'] = array_values(array_filter(array_unique($s_number_customer), function($item) {
                        return $item !== null;
                    })) ?? [];
                    return $pr;
                });
                return $department;
            });
        } else {
            $employee = self::getTagetBussinessEmployee($request, $permissions, ['d.plan_department_id', 'p.province_id', 'e.employee_id']);
            $datas = self::getTagetBussinessProvince($request, $permissions, ['d.plan_department_id', 'p.province_id']);
            $datas = $datas->map(function ($department) use ($request, $permissions, $employee) {
                $e_business_target_for_employee_id = json_decode($department['e_business_target_for_employee_id'] ?? '', true) ?? [];
                $customers = BusinessTargetForCustomer::whereIn('business_target_for_employee_id', $e_business_target_for_employee_id)
                ->select(DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_product_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as p_customer_id'), DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_service_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as s_customer_id'))
                ->first();
                $p_number_customer = json_decode($customers['p_customer_id'] ?? '', true) ?? [];
                $department['p_customer_id'] = array_values(array_filter(array_unique($p_number_customer), function($item) {
                    return $item !== null;
                })) ?? [];
                $s_number_customer = json_decode($customers['s_customer_id'] ?? '', true) ?? [];
                $department['s_customer_id'] = array_values(array_filter(array_unique($s_number_customer), function($item) {
                    return $item !== null;
                })) ?? [];
                $employee_ary = $employee->toArray();
                $co_employee = collect($employee_ary)
                    ->where('plan_department_id', $department['plan_department_id'])
                    ->where('province_id', $department['province_id'])
                    ->values();
                $department['sub1'] = $co_employee->map(function ($pr) {
                    $e_business_target_for_employee_id = json_decode($pr['e_business_target_for_employee_id'] ?? '', true) ?? [];
                    $customers = BusinessTargetForCustomer::whereIn('business_target_for_employee_id', $e_business_target_for_employee_id)
                    ->select(DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_product_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as p_customer_id'), DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_service_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as s_customer_id'))
                    ->first();
                    $p_number_customer = json_decode($customers['p_customer_id'] ?? '', true) ?? [];
                    $pr['p_customer_id'] = array_values(array_filter(array_unique($p_number_customer), function($item) {
                        return $item !== null;
                    })) ?? [];
                    $s_number_customer = json_decode($customers['s_customer_id'] ?? '', true) ?? [];
                    $pr['s_customer_id'] = array_values(array_filter(array_unique($s_number_customer), function($item) {
                        return $item !== null;
                    })) ?? [];
                    return $pr;
                });
                return $department;
            });
        }
        return $datas;
    }

    public static function getTagetBussinessDepartment($request, $permissions) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        return BusinessTargetForDepartment::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'plan_department_name',
                'd.plan_department_id',
                'd.created_at',
                'p.business_target_for_department_id',
                DB::raw('JSON_ARRAYAGG(e.id) as e_business_target_for_employee_id'),
                DB::raw('SUM(e.corporate_product_customer_number) as corporate_product_customer_number'),
                DB::raw('SUM(e.corporate_product_quantity_value) as corporate_product_quantity_value'),
                DB::raw('SUM(e.corporate_service_customer_number) as corporate_service_customer_number'),
                DB::raw('SUM(e.corporate_service_quantity_value) as corporate_service_quantity_value'),
                DB::raw('SUM(e.external_product_customer_number) as external_product_customer_number'),
                DB::raw('SUM(e.external_product_quantity_value) as external_product_quantity_value'),
                DB::raw('SUM(e.external_service_customer_number) as external_service_customer_number'),
                DB::raw('SUM(e.external_service_quantity_value) as external_service_quantity_value'),

            ])
            ->from('business_target_for_departments as d')
            ->join('business_target_for_provinces as p', 'd.id', '=', 'p.business_target_for_department_id')
            ->join('business_target_for_employees as e', 'e.business_target_for_province_id', '=', 'p.id');
            // ->where('d.status', BusinessTargetForDepartment::DANG_TAO);
            $query = self::filterSearch($request, $permissions, $query);
            $query->groupBy('d.plan_department_id');
        }, 'sub')
        ->select(['*', DB::raw('(COALESCE(corporate_product_customer_number, 0) + COALESCE(external_product_customer_number, 0)) AS total_product_customer_number'),  DB::raw('(COALESCE(corporate_product_quantity_value, 0) + COALESCE(external_product_quantity_value, 0)) AS total_product_quantity_value'),  DB::raw('(COALESCE(corporate_service_customer_number, 0) + COALESCE(external_service_customer_number, 0)) AS total_service_customer_number'),  DB::raw('(COALESCE(corporate_service_quantity_value, 0) + COALESCE(external_service_quantity_value, 0)) AS total_service_quantity_value'),  DB::raw('(COALESCE(corporate_product_customer_number, 0) + COALESCE(corporate_service_customer_number, 0) + COALESCE(external_product_customer_number, 0) + COALESCE(external_service_customer_number, 0)) AS total_customer_number'), DB::raw('(COALESCE(corporate_product_quantity_value, 0) + COALESCE(corporate_service_quantity_value, 0) + COALESCE(external_product_quantity_value, 0) + COALESCE(external_service_quantity_value, 0)) AS total_quantity_value')])
        ->orderBy($sortColumn, $order)
        ->get();
    }

    public static function getTagetBussinessEmployee($request, $permissions, $groupBY) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        return BusinessTargetForDepartment::fromSub(function($query) use ($request, $permissions, $groupBY) {
            $query->select([
                'plan_department_name',
                'd.plan_department_id',
                'd.created_at',
                'e.employee_id',
                'e.employee_code',
                'p.province_id',
                'p.province_name',
                'p.business_target_for_department_id',
                DB::raw('(CASE WHEN e.employee_id IS NOT NULL THEN e.employee_name ELSE e.fullname END) as name'),
                DB::raw('JSON_ARRAYAGG(e.id) as e_business_target_for_employee_id'),
                DB::raw('SUM(e.corporate_product_customer_number) as corporate_product_customer_number'),
                DB::raw('SUM(e.corporate_product_quantity_value) as corporate_product_quantity_value'),
                DB::raw('SUM(e.corporate_service_customer_number) as corporate_service_customer_number'),
                DB::raw('SUM(e.corporate_service_quantity_value) as corporate_service_quantity_value'),
                DB::raw('SUM(e.external_product_customer_number) as external_product_customer_number'),
                DB::raw('SUM(e.external_product_quantity_value) as external_product_quantity_value'),
                DB::raw('SUM(e.external_service_customer_number) as external_service_customer_number'),
                DB::raw('SUM(e.external_service_quantity_value) as external_service_quantity_value'),

            ])
            ->from('business_target_for_departments as d')
            ->join('business_target_for_provinces as p', 'd.id', '=', 'p.business_target_for_department_id')
            ->join('business_target_for_employees as e', 'e.business_target_for_province_id', '=', 'p.id');
            // ->where('d.status', BusinessTargetForDepartment::DANG_TAO);
            $query = self::filterSearch($request, $permissions, $query);
            $query->groupBy($groupBY);
        }, 'sub')
        ->select(['*', DB::raw('(COALESCE(corporate_product_customer_number, 0) + COALESCE(external_product_customer_number, 0)) AS total_product_customer_number'),  DB::raw('(COALESCE(corporate_product_quantity_value, 0) + COALESCE(external_product_quantity_value, 0)) AS total_product_quantity_value'),  DB::raw('(COALESCE(corporate_service_customer_number, 0) + COALESCE(external_service_customer_number, 0)) AS total_service_customer_number'),  DB::raw('(COALESCE(corporate_service_quantity_value, 0) + COALESCE(external_service_quantity_value, 0)) AS total_service_quantity_value'),  DB::raw('(COALESCE(corporate_product_customer_number, 0) + COALESCE(corporate_service_customer_number, 0) + COALESCE(external_product_customer_number, 0) + COALESCE(external_service_customer_number, 0)) AS total_customer_number'), DB::raw('(COALESCE(corporate_product_quantity_value, 0) + COALESCE(corporate_service_quantity_value, 0) + COALESCE(external_product_quantity_value, 0) + COALESCE(external_service_quantity_value, 0)) AS total_quantity_value')])
        ->orderBy($sortColumn, $order)
        ->get();
    }

    public static function getTagetBussinessProvince($request, $permissions, $groupBY) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        return BusinessTargetForDepartment::fromSub(function($query) use ($request, $permissions, $groupBY) {
            $query->select([
                'plan_department_name',
                'd.plan_department_id',
                'd.created_at',
                'e.employee_id',
                'e.employee_code',
                'e.employee_name',
                'p.province_id',
                'p.province_name as name',
                'p.business_target_for_department_id',
                DB::raw('JSON_ARRAYAGG(e.id) as e_business_target_for_employee_id'),
                DB::raw('SUM(e.corporate_product_customer_number) as corporate_product_customer_number'),
                DB::raw('SUM(e.corporate_product_quantity_value) as corporate_product_quantity_value'),
                DB::raw('SUM(e.corporate_service_customer_number) as corporate_service_customer_number'),
                DB::raw('SUM(e.corporate_service_quantity_value) as corporate_service_quantity_value'),
                DB::raw('SUM(e.external_product_customer_number) as external_product_customer_number'),
                DB::raw('SUM(e.external_product_quantity_value) as external_product_quantity_value'),
                DB::raw('SUM(e.external_service_customer_number) as external_service_customer_number'),
                DB::raw('SUM(e.external_service_quantity_value) as external_service_quantity_value'),

            ])
            ->from('business_target_for_departments as d')
            ->join('business_target_for_provinces as p', 'd.id', '=', 'p.business_target_for_department_id')
            ->join('business_target_for_employees as e', 'e.business_target_for_province_id', '=', 'p.id');
            // ->where('d.status', BusinessTargetForDepartment::DANG_TAO);
            $query = self::filterSearch($request, $permissions, $query);
            $query->groupBy($groupBY);
        }, 'sub')
        ->select(['*', DB::raw('(COALESCE(corporate_product_customer_number, 0) + COALESCE(external_product_customer_number, 0)) AS total_product_customer_number'),  DB::raw('(COALESCE(corporate_product_quantity_value, 0) + COALESCE(external_product_quantity_value, 0)) AS total_product_quantity_value'),  DB::raw('(COALESCE(corporate_service_customer_number, 0) + COALESCE(external_service_customer_number, 0)) AS total_service_customer_number'),  DB::raw('(COALESCE(corporate_service_quantity_value, 0) + COALESCE(external_service_quantity_value, 0)) AS total_service_quantity_value'),  DB::raw('(COALESCE(corporate_product_customer_number, 0) + COALESCE(corporate_service_customer_number, 0) + COALESCE(external_product_customer_number, 0) + COALESCE(external_service_customer_number, 0)) AS total_customer_number'), DB::raw('(COALESCE(corporate_product_quantity_value, 0) + COALESCE(corporate_service_quantity_value, 0) + COALESCE(external_product_quantity_value, 0) + COALESCE(external_service_quantity_value, 0)) AS total_quantity_value')])
        ->orderBy($sortColumn, $order)
        ->get();
    }

    public static function filterSearch($request, $permissions, $query)
    {
        if (isset($request->year)) {
            $query->where('d.year', $request->year);
        }

        if ($permissions['is_all_company']) {
        } else if($permissions['is_company']) {
            $query->where('d.company_id', '=', auth()->user()->info->company_id);
        } else if($permissions['is_department']) {
            $query->where('d.plan_department_id', '=', auth()->user()->info->department_id);
        } else if($permissions['is_part']) {
            $query->where('d.part_id', '=', auth()->user()->info->part_id);
        } else {
            $query->where('e.employee_id', '=', auth()->user()->id);
        }

        if ($request->company_id) {
            $query->where('d.company_id', $request->company_id);
        }

        if ($request->department_id) {
            $query->where('d.plan_department_id', $request->department_id);
        }

        if ($request->part_id) {
            $query->where('d.part_id', $request->part_id);
        }

        if ($request->employee_id) {
            $query->whereIn('e.employee_id', $request->employee_id);
        }
        if ($request->province_id) {
            $query->whereIn('p.province_id', $request->province_id);
        }
        return $query;
    }

    public static function printTargetBussinessEmployee($data, $request)
    {
        $rows = '';
        $result = '';
        if ($request->type == 1) {
            foreach ($data['data'] as $departmentIndex => $department) {
                if (isset($request->expand) && $request->expand) {
                    $rows .= '<tr style="font-size: 13px;">';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($departmentIndex + 1) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $department['plan_department_name'] ).'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['corporate_product_customer_number']) && $department['corporate_product_customer_number'] != 0 ? formatCurrency($department['corporate_product_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['corporate_product_quantity_value']) && $department['corporate_product_quantity_value'] != 0 ? formatCurrency($department['corporate_product_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['corporate_service_customer_number']) && $department['corporate_service_customer_number'] != 0 ? formatCurrency($department['corporate_service_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['corporate_service_quantity_value']) && $department['corporate_service_quantity_value'] != 0 ? formatCurrency($department['corporate_service_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['external_product_customer_number']) && $department['external_product_customer_number'] != 0 ? formatCurrency($department['external_product_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['external_product_quantity_value']) && $department['external_product_quantity_value'] != 0 ? formatCurrency($department['external_product_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['external_service_customer_number']) && $department['external_service_customer_number'] != 0 ? formatCurrency($department['external_service_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['external_service_quantity_value']) && $department['external_service_quantity_value'] != 0 ? formatCurrency($department['external_service_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_product_customer_number']) && $department['total_product_customer_number'] != 0 ? formatCurrency($department['total_product_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_product_quantity_value']) && $department['total_product_quantity_value'] != 0 ? formatCurrency($department['total_product_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_service_customer_number']) && $department['total_service_customer_number'] != 0 ? formatCurrency($department['total_service_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_service_quantity_value']) && $department['total_service_quantity_value'] != 0 ? formatCurrency($department['total_service_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_customer_number']) && $department['total_customer_number'] != 0 ? formatCurrency($department['total_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_quantity_value']) && $department['total_quantity_value'] != 0 ? formatCurrency($department['total_quantity_value']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    foreach ($department['sub1'] as $employeeIndex => $employee) {
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($departmentIndex + 1).'.'.($employeeIndex + 1) .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $employee['name'] ).'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['corporate_product_customer_number']) && $employee['corporate_product_customer_number'] != 0 ? formatCurrency($employee['corporate_product_customer_number']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['corporate_product_quantity_value']) && $employee['corporate_product_quantity_value'] != 0 ? formatCurrency($employee['corporate_product_quantity_value']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['corporate_service_customer_number']) && $employee['corporate_service_customer_number'] != 0 ? formatCurrency($employee['corporate_service_customer_number']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['corporate_service_quantity_value']) && $employee['corporate_service_quantity_value'] != 0 ? formatCurrency($employee['corporate_service_quantity_value']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['external_product_customer_number']) && $employee['external_product_customer_number'] != 0 ? formatCurrency($employee['external_product_customer_number']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['external_product_quantity_value']) && $employee['external_product_quantity_value'] != 0 ? formatCurrency($employee['external_product_quantity_value']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['external_service_customer_number']) && $employee['external_service_customer_number'] != 0 ? formatCurrency($employee['external_service_customer_number']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['external_service_quantity_value']) && $employee['external_service_quantity_value'] != 0 ? formatCurrency($employee['external_service_quantity_value']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['total_product_customer_number']) && $employee['total_product_customer_number'] != 0 ? formatCurrency($employee['total_product_customer_number']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['total_product_quantity_value']) && $employee['total_product_quantity_value'] != 0 ? formatCurrency($employee['total_product_quantity_value']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['total_service_customer_number']) && $employee['total_service_customer_number'] != 0 ? formatCurrency($employee['total_service_customer_number']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['total_service_quantity_value']) && $employee['total_service_quantity_value'] != 0 ? formatCurrency($employee['total_service_quantity_value']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['total_customer_number']) && $employee['total_customer_number'] != 0 ? formatCurrency($employee['total_customer_number']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['total_quantity_value']) && $employee['total_quantity_value'] != 0 ? formatCurrency($employee['total_quantity_value']) : '-') .'</b></td>';
                        $rows .= '</tr>';
                        foreach ($employee['sub2'] as $provinceIndex => $province) {
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($departmentIndex + 1).'.'.($employeeIndex + 1).'.'.($provinceIndex + 1) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $province['name'] ).'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($province['corporate_product_customer_number']) && $province['corporate_product_customer_number'] != 0 ? formatCurrency($province['corporate_product_customer_number']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($province['corporate_product_quantity_value']) && $province['corporate_product_quantity_value'] != 0 ? formatCurrency($province['corporate_product_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($province['corporate_service_customer_number']) && $province['corporate_service_customer_number'] != 0 ? formatCurrency($province['corporate_service_customer_number']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($province['corporate_service_quantity_value']) && $province['corporate_service_quantity_value'] != 0 ? formatCurrency($province['corporate_service_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($province['external_product_customer_number']) && $province['external_product_customer_number'] != 0 ? formatCurrency($province['external_product_customer_number']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($province['external_product_quantity_value']) && $province['external_product_quantity_value'] != 0 ? formatCurrency($province['external_product_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($province['external_service_customer_number']) && $province['external_service_customer_number'] != 0 ? formatCurrency($province['external_service_customer_number']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($province['external_service_quantity_value']) && $province['external_service_quantity_value'] != 0 ? formatCurrency($province['external_service_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($province['total_product_customer_number']) && $province['total_product_customer_number'] != 0 ? formatCurrency($province['total_product_customer_number']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($province['total_product_quantity_value']) && $province['total_product_quantity_value'] != 0 ? formatCurrency($province['total_product_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($province['total_service_customer_number']) && $province['total_service_customer_number'] != 0 ? formatCurrency($province['total_service_customer_number']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($province['total_service_quantity_value']) && $province['total_service_quantity_value'] != 0 ? formatCurrency($province['total_service_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($province['total_customer_number']) && $province['total_customer_number'] != 0 ? formatCurrency($province['total_customer_number']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($province['total_quantity_value']) && $province['total_quantity_value'] != 0 ? formatCurrency($province['total_quantity_value']) : '-') .'</td>';
                            $rows .= '</tr>';
                        }
                    }
                } else {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($departmentIndex + 1) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $department['plan_department_name'] ).'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['corporate_product_customer_number']) && $department['corporate_product_customer_number'] != 0 ? formatCurrency($department['corporate_product_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['corporate_product_quantity_value']) && $department['corporate_product_quantity_value'] != 0 ? formatCurrency($department['corporate_product_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['corporate_service_customer_number']) && $department['corporate_service_customer_number'] != 0 ? formatCurrency($department['corporate_service_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['corporate_service_quantity_value']) && $department['corporate_service_quantity_value'] != 0 ? formatCurrency($department['corporate_service_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['external_product_customer_number']) && $department['external_product_customer_number'] != 0 ? formatCurrency($department['external_product_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['external_product_quantity_value']) && $department['external_product_quantity_value'] != 0 ? formatCurrency($department['external_product_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['external_service_customer_number']) && $department['external_service_customer_number'] != 0 ? formatCurrency($department['external_service_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['external_service_quantity_value']) && $department['external_service_quantity_value'] != 0 ? formatCurrency($department['external_service_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_product_customer_number']) && $department['total_product_customer_number'] != 0 ? formatCurrency($department['total_product_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_product_quantity_value']) && $department['total_product_quantity_value'] != 0 ? formatCurrency($department['total_product_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_service_customer_number']) && $department['total_service_customer_number'] != 0 ? formatCurrency($department['total_service_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_service_quantity_value']) && $department['total_service_quantity_value'] != 0 ? formatCurrency($department['total_service_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_customer_number']) && $department['total_customer_number'] != 0 ? formatCurrency($department['total_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_quantity_value']) && $department['total_quantity_value'] != 0 ? formatCurrency($department['total_quantity_value']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    foreach ($department['sub1'] as $employeeIndex => $employee) {
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($departmentIndex + 1).'.'.($employeeIndex + 1) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $employee['name'] ).'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['corporate_product_customer_number']) && $employee['corporate_product_customer_number'] != 0 ? formatCurrency($employee['corporate_product_customer_number']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['corporate_product_quantity_value']) && $employee['corporate_product_quantity_value'] != 0 ? formatCurrency($employee['corporate_product_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['corporate_service_customer_number']) && $employee['corporate_service_customer_number'] != 0 ? formatCurrency($employee['corporate_service_customer_number']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['corporate_service_quantity_value']) && $employee['corporate_service_quantity_value'] != 0 ? formatCurrency($employee['corporate_service_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['external_product_customer_number']) && $employee['external_product_customer_number'] != 0 ? formatCurrency($employee['external_product_customer_number']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['external_product_quantity_value']) && $employee['external_product_quantity_value'] != 0 ? formatCurrency($employee['external_product_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['external_service_customer_number']) && $employee['external_service_customer_number'] != 0 ? formatCurrency($employee['external_service_customer_number']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['external_service_quantity_value']) && $employee['external_service_quantity_value'] != 0 ? formatCurrency($employee['external_service_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_product_customer_number']) && $employee['total_product_customer_number'] != 0 ? formatCurrency($employee['total_product_customer_number']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_product_quantity_value']) && $employee['total_product_quantity_value'] != 0 ? formatCurrency($employee['total_product_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_service_customer_number']) && $employee['total_service_customer_number'] != 0 ? formatCurrency($employee['total_service_customer_number']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_service_quantity_value']) && $employee['total_service_quantity_value'] != 0 ? formatCurrency($employee['total_service_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_customer_number']) && $employee['total_customer_number'] != 0 ? formatCurrency($employee['total_customer_number']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity_value']) && $employee['total_quantity_value'] != 0 ? formatCurrency($employee['total_quantity_value']) : '-') .'</td>';
                        $rows .= '</tr>';
                    }
                }
            }
        } else {
            foreach ($data['data'] as $departmentIndex => $department) {
                if (isset($request->expand) && $request->expand) {
                    $rows .= '<tr style="font-size: 13px;">';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($departmentIndex + 1) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $department['plan_department_name'] ).'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['corporate_product_customer_number']) && $department['corporate_product_customer_number'] != 0 ? formatCurrency($department['corporate_product_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['corporate_product_quantity_value']) && $department['corporate_product_quantity_value'] != 0 ? formatCurrency($department['corporate_product_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['corporate_service_customer_number']) && $department['corporate_service_customer_number'] != 0 ? formatCurrency($department['corporate_service_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['corporate_service_quantity_value']) && $department['corporate_service_quantity_value'] != 0 ? formatCurrency($department['corporate_service_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['external_product_customer_number']) && $department['external_product_customer_number'] != 0 ? formatCurrency($department['external_product_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['external_product_quantity_value']) && $department['external_product_quantity_value'] != 0 ? formatCurrency($department['external_product_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['external_service_customer_number']) && $department['external_service_customer_number'] != 0 ? formatCurrency($department['external_service_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['external_service_quantity_value']) && $department['external_service_quantity_value'] != 0 ? formatCurrency($department['external_service_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_product_customer_number']) && $department['total_product_customer_number'] != 0 ? formatCurrency($department['total_product_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_product_quantity_value']) && $department['total_product_quantity_value'] != 0 ? formatCurrency($department['total_product_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_service_customer_number']) && $department['total_service_customer_number'] != 0 ? formatCurrency($department['total_service_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_service_quantity_value']) && $department['total_service_quantity_value'] != 0 ? formatCurrency($department['total_service_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_customer_number']) && $department['total_customer_number'] != 0 ? formatCurrency($department['total_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_quantity_value']) && $department['total_quantity_value'] != 0 ? formatCurrency($department['total_quantity_value']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    foreach ($department['sub1'] as $provinceIndex => $province) {
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($departmentIndex + 1).'.'.($provinceIndex + 1) .'<b></b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $province['name'] ).'<b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['corporate_product_customer_number']) && $province['corporate_product_customer_number'] != 0 ? formatCurrency($province['corporate_product_customer_number']) : '-') .'<b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['corporate_product_quantity_value']) && $province['corporate_product_quantity_value'] != 0 ? formatCurrency($province['corporate_product_quantity_value']) : '-') .'<b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['corporate_service_customer_number']) && $province['corporate_service_customer_number'] != 0 ? formatCurrency($province['corporate_service_customer_number']) : '-') .'<b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['corporate_service_quantity_value']) && $province['corporate_service_quantity_value'] != 0 ? formatCurrency($province['corporate_service_quantity_value']) : '-') .'<b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['external_product_customer_number']) && $province['external_product_customer_number'] != 0 ? formatCurrency($province['external_product_customer_number']) : '-') .'<b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['external_product_quantity_value']) && $province['external_product_quantity_value'] != 0 ? formatCurrency($province['external_product_quantity_value']) : '-') .'<b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['external_service_customer_number']) && $province['external_service_customer_number'] != 0 ? formatCurrency($province['external_service_customer_number']) : '-') .'<b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['external_service_quantity_value']) && $province['external_service_quantity_value'] != 0 ? formatCurrency($province['external_service_quantity_value']) : '-') .'<b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['total_product_customer_number']) && $province['total_product_customer_number'] != 0 ? formatCurrency($province['total_product_customer_number']) : '-') .'<b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['total_product_quantity_value']) && $province['total_product_quantity_value'] != 0 ? formatCurrency($province['total_product_quantity_value']) : '-') .'<b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['total_service_customer_number']) && $province['total_service_customer_number'] != 0 ? formatCurrency($province['total_service_customer_number']) : '-') .'<b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['total_service_quantity_value']) && $province['total_service_quantity_value'] != 0 ? formatCurrency($province['total_service_quantity_value']) : '-') .'<b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['total_customer_number']) && $province['total_customer_number'] != 0 ? formatCurrency($province['total_customer_number']) : '-') .'<b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['total_quantity_value']) && $province['total_quantity_value'] != 0 ? formatCurrency($province['total_quantity_value']) : '-') .'<b></td>';
                        $rows .= '</tr>';
                        foreach ($province['sub2'] as $employeeIndex => $employee) {
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($departmentIndex + 1).'.'.($provinceIndex + 1).'.'.($employeeIndex + 1) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $employee['name'] ).'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['corporate_product_customer_number']) && $employee['corporate_product_customer_number'] != 0 ? formatCurrency($employee['corporate_product_customer_number']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['corporate_product_quantity_value']) && $employee['corporate_product_quantity_value'] != 0 ? formatCurrency($employee['corporate_product_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['corporate_service_customer_number']) && $employee['corporate_service_customer_number'] != 0 ? formatCurrency($employee['corporate_service_customer_number']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['corporate_service_quantity_value']) && $employee['corporate_service_quantity_value'] != 0 ? formatCurrency($employee['corporate_service_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['external_product_customer_number']) && $employee['external_product_customer_number'] != 0 ? formatCurrency($employee['external_product_customer_number']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['external_product_quantity_value']) && $employee['external_product_quantity_value'] != 0 ? formatCurrency($employee['external_product_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['external_service_customer_number']) && $employee['external_service_customer_number'] != 0 ? formatCurrency($employee['external_service_customer_number']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['external_service_quantity_value']) && $employee['external_service_quantity_value'] != 0 ? formatCurrency($employee['external_service_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_product_customer_number']) && $employee['total_product_customer_number'] != 0 ? formatCurrency($employee['total_product_customer_number']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_product_quantity_value']) && $employee['total_product_quantity_value'] != 0 ? formatCurrency($employee['total_product_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_service_customer_number']) && $employee['total_service_customer_number'] != 0 ? formatCurrency($employee['total_service_customer_number']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_service_quantity_value']) && $employee['total_service_quantity_value'] != 0 ? formatCurrency($employee['total_service_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_customer_number']) && $employee['total_customer_number'] != 0 ? formatCurrency($employee['total_customer_number']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity_value']) && $employee['total_quantity_value'] != 0 ? formatCurrency($employee['total_quantity_value']) : '-') .'</td>';
                            $rows .= '</tr>';
                        }
                    }
                } else {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($departmentIndex + 1) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $department['plan_department_name'] ).'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['corporate_product_customer_number']) && $department['corporate_product_customer_number'] != 0 ? formatCurrency($department['corporate_product_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['corporate_product_quantity_value']) && $department['corporate_product_quantity_value'] != 0 ? formatCurrency($department['corporate_product_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['corporate_service_customer_number']) && $department['corporate_service_customer_number'] != 0 ? formatCurrency($department['corporate_service_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['corporate_service_quantity_value']) && $department['corporate_service_quantity_value'] != 0 ? formatCurrency($department['corporate_service_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['external_product_customer_number']) && $department['external_product_customer_number'] != 0 ? formatCurrency($department['external_product_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['external_product_quantity_value']) && $department['external_product_quantity_value'] != 0 ? formatCurrency($department['external_product_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['external_service_customer_number']) && $department['external_service_customer_number'] != 0 ? formatCurrency($department['external_service_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['external_service_quantity_value']) && $department['external_service_quantity_value'] != 0 ? formatCurrency($department['external_service_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_product_customer_number']) && $department['total_product_customer_number'] != 0 ? formatCurrency($department['total_product_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_product_quantity_value']) && $department['total_product_quantity_value'] != 0 ? formatCurrency($department['total_product_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_service_customer_number']) && $department['total_service_customer_number'] != 0 ? formatCurrency($department['total_service_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_service_quantity_value']) && $department['total_service_quantity_value'] != 0 ? formatCurrency($department['total_service_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_customer_number']) && $department['total_customer_number'] != 0 ? formatCurrency($department['total_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_quantity_value']) && $department['total_quantity_value'] != 0 ? formatCurrency($department['total_quantity_value']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    foreach ($department['sub1'] as $provinceIndex => $province) {
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($departmentIndex + 1).'.'.($provinceIndex + 1) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $province['name'] ).'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($province['corporate_product_customer_number']) && $province['corporate_product_customer_number'] != 0 ? formatCurrency($province['corporate_product_customer_number']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($province['corporate_product_quantity_value']) && $province['corporate_product_quantity_value'] != 0 ? formatCurrency($province['corporate_product_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($province['corporate_service_customer_number']) && $province['corporate_service_customer_number'] != 0 ? formatCurrency($province['corporate_service_customer_number']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($province['corporate_service_quantity_value']) && $province['corporate_service_quantity_value'] != 0 ? formatCurrency($province['corporate_service_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($province['external_product_customer_number']) && $province['external_product_customer_number'] != 0 ? formatCurrency($province['external_product_customer_number']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($province['external_product_quantity_value']) && $province['external_product_quantity_value'] != 0 ? formatCurrency($province['external_product_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($province['external_service_customer_number']) && $province['external_service_customer_number'] != 0 ? formatCurrency($province['external_service_customer_number']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($province['external_service_quantity_value']) && $province['external_service_quantity_value'] != 0 ? formatCurrency($province['external_service_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($province['total_product_customer_number']) && $province['total_product_customer_number'] != 0 ? formatCurrency($province['total_product_customer_number']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($province['total_product_quantity_value']) && $province['total_product_quantity_value'] != 0 ? formatCurrency($province['total_product_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($province['total_service_customer_number']) && $province['total_service_customer_number'] != 0 ? formatCurrency($province['total_service_customer_number']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($province['total_service_quantity_value']) && $province['total_service_quantity_value'] != 0 ? formatCurrency($province['total_service_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($province['total_customer_number']) && $province['total_customer_number'] != 0 ? formatCurrency($province['total_customer_number']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($province['total_quantity_value']) && $province['total_quantity_value'] != 0 ? formatCurrency($province['total_quantity_value']) : '-') .'</td>';
                        $rows .= '</tr>';
                    }
                }
            }
        }

        $result .= '<table style="width: 100%; table-layout: auto; font-size: 12px;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="3"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 300px" rowspan="3"><b>Nhân viên</b></td>
                    <td style="border: 1px solid black; text-align: center;" colspan="4"><b>Khách hãng</b></td>
                    <td style="border: 1px solid black; text-align: center;" colspan="4"><b>Khách khác</b></td>
                    <td style="border: 1px solid black; text-align: center;" colspan="6"><b>Tổng cộng</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: center;" colspan="2"><b>Hàng hóa</b></td>
                    <td style="border: 1px solid black; text-align: center;" colspan="2"><b>Dịch vụ</b></td>
                    <td style="border: 1px solid black; text-align: center;" colspan="2"><b>Hàng hóa</b></td>
                    <td style="border: 1px solid black; text-align: center;" colspan="2"><b>Dịch vụ</b></td>
                    <td style="border: 1px solid black; text-align: center;" colspan="2"><b>Hàng hóa</b></td>
                    <td style="border: 1px solid black; text-align: center;" colspan="2"><b>Dịch vụ</b></td>
                    <td style="border: 1px solid black; text-align: center;" colspan="2"><b>Tổng cộng</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 90px;"><b>SL khách</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px;"><b>Doanh số</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 90px;"><b>SL khách</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px;"><b>Doanh số</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 90px;"><b>SL khách</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px;"><b>Doanh số</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 90px;"><b>SL khách</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px;"><b>Doanh số</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 90px;"><b>SL khách</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px;"><b>Doanh số</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 90px;"><b>SL khách</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px;"><b>Doanh số</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 90px;"><b>SL khách</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px;"><b>Doanh số</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    // public static function printMarketPlanQuotationDetail($data)
    // {
    //     $rows = '';
    //     foreach ($data['data'] as $index => $item) {
    //         $rows .= '<tr>';
    //         $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: center; word-wrap: break-word;">'. ($index + 1) .'</td>';
    //         $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: left; word-wrap: break-word;">'. str_replace('&', ' &amp; ', $item['code']). '</td>';
    //         $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: left; word-wrap: break-word;">'. str_replace('&', ' &amp; ', $item['customer_name']). '</td>';
    //         $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: right; word-wrap: break-word;">'. formatCurrency($item['total_after_vat']). '</td>';
    //         $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: left; word-wrap: break-word;">'. str_replace('&', ' &amp; ', $item['employee_name']). '</td>';
    //         $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: right; word-wrap: break-word;">'. $item['approved_time']. '</td>';
    //         $rows .= '</tr>';
    //     }
    //     $result = '<table style="width: 100%; table-layout: auto; font-size: 12px;">
    //         <thead>
    //             <tr>
    //                 <td style="border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
    //                 <td style="border: 1px solid black; text-align: center; width: 240px"><b>Số báo giá</b></td>
    //                 <td style="border: 1px solid black; text-align: center; width: 300px"><b>Khách hàng</b></td>
    //                 <td style="border: 1px solid black; text-align: center; width: 100px"><b>Tổng thanh toán</b></td>
    //                 <td style="border: 1px solid black; text-align: center; width: 150px"><b>Người lập</b></td>
    //                 <td style="border: 1px solid black; text-align: center; width: 100px"><b>Ngày duyệt</b></td>
    //             </tr>
    //         </thead>
    //         <tbody>'
    //         . $rows .
    //         '</tbody>
    //     </table>';

    //     return $result;
    // }

    // public static function printMarketPlanProvinceDetail($data)
    // {
    //     $rows = '';
    //     foreach ($data['data'] as $index => $item) {
    //         $rows .= '<tr>';
    //         $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: center; word-wrap: break-word;">'. ($index + 1) .'</td>';
    //         $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: left; word-wrap: break-word;">'. str_replace('&', ' &amp; ', $item['name']). '</td>';
    //         $rows .= '</tr>';
    //     }
    //     $result = '<table style="width: 100%; table-layout: auto; font-size: 14px;">
    //         <thead>
    //             <tr>
    //                 <td style="border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
    //                 <td style="border: 1px solid black; text-align: center; width: 450px"><b>Tỉnh/Thành phố</b></td>
    //             </tr>
    //         </thead>
    //         <tbody>'
    //         . $rows .
    //         '</tbody>
    //     </table>';

    //     return $result;
    // }

    // public static function printMarketPlanCustomerDetail($data)
    // {
    //     $rows = '';
    //     foreach ($data['data'] as $index => $item) {
    //         $rows .= '<tr>';
    //         $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: center; word-wrap: break-word;">'. ($index + 1) .'</td>';
    //         $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: left; word-wrap: break-word;">'. str_replace('&', ' &amp; ', $item['code']). '</td>';
    //         $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: left; word-wrap: break-word;">'. str_replace('&', ' &amp; ', $item['fullname']). '</td>';
    //         $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: left; word-wrap: break-word;">'. str_replace('&', ' &amp; ', $item['customer_type']). '</td>';
    //         $rows .= '</tr>';
    //     }
    //     $result = '<table style="width: 100%; table-layout: auto; font-size: 13px;">
    //         <thead>
    //             <tr>
    //                 <td style="border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
    //                 <td style="border: 1px solid black; text-align: center; width: 120px"><b>Mã khách</b></td>
    //                 <td style="border: 1px solid black; text-align: center; width: 350px"><b>Tên khách</b></td>
    //                 <td style="border: 1px solid black; text-align: center; width: 180px"><b>Phân loại khách</b></td>
    //             </tr>
    //         </thead>
    //         <tbody>'
    //         . $rows .
    //         '</tbody>
    //     </table>';

    //     return $result;
    // }

    // public static function printMarketPlanEmployeeDetail($data)
    // {
    //     $rows = '';
    //     foreach ($data['data'] as $index => $item) {
    //         $rows .= '<tr>';
    //         $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: center; word-wrap: break-word;">'. ($index + 1) .'</td>';
    //         $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: left; word-wrap: break-word;">'. str_replace('&', ' &amp; ', $item['info']['code']) .' - '. str_replace('&', ' &amp; ', $item['info']['fullname']). '</td>';
    //         $rows .= '</tr>';
    //     }
    //     $result = '<table style="width: 100%; table-layout: auto; font-size: 14px;">
    //         <thead>
    //             <tr>
    //                 <td style="border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
    //                 <td style="border: 1px solid black; text-align: center; width: 450px"><b>Nhân viên</b></td>
    //             </tr>
    //         </thead>
    //         <tbody>'
    //         . $rows .
    //         '</tbody>
    //     </table>';

    //     return $result;
    // }

    public static function getProcessMarket($elements) {
        $mergedCollection = new Collection();
        foreach ($elements as $item) {
            $mergedCollection->push(collect($item));
        }
        return $mergedCollection;
    }

}
