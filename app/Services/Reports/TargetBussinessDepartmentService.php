<?php
namespace App\Services\Reports;

use App\Model\Customers\WrServiceQuotation;
use App\Model\Plan\Market\MarketCompanyPlan;
use App\Model\Plan\Market\MarketDepartmentPlan;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use App\Model\Target\BusinessTargetCompany;
use App\Model\Target\BusinessTargetDepartmentDetail;
use App\Model\Target\Department\BusinessTargetForDepartment;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TargetBussinessDepartmentService {

    public static function getTargetEmployeeReportSearchData($request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo tổng công ty'),
            'is_company' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo công ty'),
            'is_department' => auth()->user()->can('Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo phòng ban'),
            'is_part' => false,
        ];
        // Get Market Plan
        if ($request->type == 1) {
            $datas = self::getTagetBussinessDepartment($request, $permissions, ['d.department_id']);
            $province = self::getTagetBussinessProvince($request, $permissions, ['d.department_id', 'p.province_id']);
            $datas = $datas->map(function ($department) use ($request, $permissions, $province) {
                $d_business_target_department_id = json_decode($department['d_business_target_department_id'] ?? '', true) ?? [];
                $customers = BusinessTargetDepartmentDetail::whereIn('business_target_department_id', $d_business_target_department_id)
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
                    ->where('department_id', $department['department_id'])
                    ->values();
                $department_after_ary = static::getProcessMarket($co_province);
                $department['sub1'] = $department_after_ary;
                $department['sub1']->map(function ($sub) {
                    $d_business_target_department_id = json_decode($sub['d_business_target_department_id'] ?? '', true) ?? [];
                    $customers = BusinessTargetDepartmentDetail::whereIn('business_target_department_id', $d_business_target_department_id)
                    ->select(DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_product_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as p_customer_id'), DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_service_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as s_customer_id'))
                    ->first();
                    $p_number_customer = json_decode($customers['p_customer_id'] ?? '', true) ?? [];
                    $sub['p_customer_id'] = array_values(array_filter(array_unique($p_number_customer), function($item) {
                        return $item !== null;
                    })) ?? [];

                    $s_number_customer = json_decode($customers['s_customer_id'] ?? '', true) ?? [];
                    $sub['s_customer_id'] = array_values(array_filter(array_unique($s_number_customer), function($item) {
                        return $item !== null;
                    })) ?? [];
                    return $sub;
                });
                return $department;
            });
        } else {
            $datas = self::getTagetBussinessProvince($request, $permissions, ['p.province_id']);
            $department = self::getTagetBussinessDepartment($request, $permissions, ['p.province_id', 'd.department_id']);
            $datas = $datas->map(function ($province) use ($request, $permissions, $department) {
                $department_ary = $department->toArray();
                $d_business_target_department_id = json_decode($province['d_business_target_department_id'] ?? '', true) ?? [];
                $customers = BusinessTargetDepartmentDetail::whereIn('business_target_department_id', $d_business_target_department_id)
                ->select(DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_product_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as p_customer_id'), DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_service_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as s_customer_id'))
                ->first();
                $p_number_customer = json_decode($customers['p_customer_id'] ?? '', true) ?? [];
                $province['p_customer_id'] = array_values(array_filter(array_unique($p_number_customer), function($item) {
                    return $item !== null;
                })) ?? [];
                $s_number_customer = json_decode($customers['s_customer_id'] ?? '', true) ?? [];
                $province['s_customer_id'] = array_values(array_filter(array_unique($s_number_customer), function($item) {
                    return $item !== null;
                })) ?? [];
                $co_department = collect($department_ary)
                    ->where('province_id', $province['province_id'])
                    ->values();
                $department_after_ary = static::getProcessMarket($co_department);
                $province['sub1'] = $department_after_ary;
                $province['sub1']->map(function ($sub) {
                    $d_business_target_department_id = json_decode($sub['d_business_target_department_id'] ?? '', true) ?? [];
                    $customers = BusinessTargetDepartmentDetail::whereIn('business_target_department_id', $d_business_target_department_id)
                    ->select(DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_product_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as p_customer_id'), DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_service_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as s_customer_id'))
                    ->first();
                    $p_number_customer = json_decode($customers['p_customer_id'] ?? '', true) ?? [];
                    $sub['p_customer_id'] = array_values(array_filter(array_unique($p_number_customer), function($item) {
                        return $item !== null;
                    })) ?? [];

                    $s_number_customer = json_decode($customers['s_customer_id'] ?? '', true) ?? [];
                    $sub['s_customer_id'] = array_values(array_filter(array_unique($s_number_customer), function($item) {
                        return $item !== null;
                    })) ?? [];
                    return $sub;
                });
                return $province;
            });
        }
        return $datas;
    }

    public static function getProcessMarket($elements) {
        $mergedCollection = new Collection();
        foreach ($elements as $item) {
            $mergedCollection->push(collect($item));
        }
        return $mergedCollection;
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
        $datas = self::getTagetBussinessProvince($request, $permissions, ['p.province_id']);
        $datas = $datas->map(function ($department) {
            $d_business_target_department_id = json_decode($department['d_business_target_department_id'] ?? '', true) ?? [];
                $customers = BusinessTargetDepartmentDetail::whereIn('business_target_department_id', $d_business_target_department_id)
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
            $datas = self::getTagetBussinessDepartment($request, $permissions, ['d.plan_department_id', 'e.employee_id']);
            $province = self::getTagetBussinessProvince($request, $permissions, ['d.plan_department_id', 'e.employee_id', 'p.province_id']);
            $datas = $datas->map(function ($department) use ($request, $permissions, $province) {
                $d_business_target_department_id = json_decode($department['d_business_target_department_id'] ?? '', true) ?? [];
                $customers = BusinessTargetDepartmentDetail::whereIn('business_target_department_id', $d_business_target_department_id)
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
                $department['sub1'] = $co_province->map(function ($sub) {
                    $d_business_target_department_id = json_decode($sub['d_business_target_department_id'] ?? '', true) ?? [];
                    $customers = BusinessTargetDepartmentDetail::whereIn('business_target_department_id', $d_business_target_department_id)
                    ->select(DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_product_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as p_customer_id'), DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_service_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as s_customer_id'))
                    ->first();
                    $p_number_customer = json_decode($customers['p_customer_id'] ?? '', true) ?? [];
                    $sub['p_customer_id'] = array_values(array_filter(array_unique($p_number_customer), function($item) {
                        return $item !== null;
                    })) ?? [];

                    $s_number_customer = json_decode($customers['s_customer_id'] ?? '', true) ?? [];
                    $sub['s_customer_id'] = array_values(array_filter(array_unique($s_number_customer), function($item) {
                        return $item !== null;
                    })) ?? [];
                    return $sub;
                });
                return $department;
            });
        } else {
            $employee = self::getTagetBussinessDepartment($request, $permissions, ['d.plan_department_id', 'p.province_id', 'e.employee_id']);
            $datas = self::getTagetBussinessProvince($request, $permissions, ['d.plan_department_id', 'p.province_id']);
            $datas = $datas->map(function ($department) use ($request, $permissions, $employee) {
                $d_business_target_department_id = json_decode($department['d_business_target_department_id'] ?? '', true) ?? [];
                $customers = BusinessTargetDepartmentDetail::whereIn('business_target_department_id', $d_business_target_department_id)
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
                $department['sub1'] = $co_employee->map(function ($sub) {
                    $d_business_target_department_id = json_decode($sub['d_business_target_department_id'] ?? '', true) ?? [];
                    $customers = BusinessTargetDepartmentDetail::whereIn('business_target_department_id', $d_business_target_department_id)
                    ->select(DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_product_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as p_customer_id'), DB::raw('JSON_ARRAYAGG(CASE WHEN corporate_service_quantity_value IS NOT NULL THEN COALESCE(customer_id, customer_name) END) as s_customer_id'))
                    ->first();
                    $p_number_customer = json_decode($customers['p_customer_id'] ?? '', true) ?? [];
                    $sub['p_customer_id'] = array_values(array_filter(array_unique($p_number_customer), function($item) {
                        return $item !== null;
                    })) ?? [];

                    $s_number_customer = json_decode($customers['s_customer_id'] ?? '', true) ?? [];
                    $sub['s_customer_id'] = array_values(array_filter(array_unique($s_number_customer), function($item) {
                        return $item !== null;
                    })) ?? [];
                    return $sub;
                });
                return $department;
            });
        }
        return $datas;
    }

    public static function getTagetBussinessDepartment($request, $permissions, $groupBy) {
        $sortColumn = 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        return BusinessTargetCompany::fromSub(function($query) use ($request, $permissions, $groupBy) {
            $query->select([
                'cp.year',
                'cp.status',
                'd.department_name as name',
                'd.department_id',
                'cp.created_by',
                'cp.created_at',
                'p.province_id',
                'p.province_name',
                DB::raw('JSON_ARRAYAGG(d.id) as d_business_target_department_id'),
                DB::raw('SUM(d.corporate_product_customer_number) as corporate_product_customer_number'),
                DB::raw('SUM(d.corporate_product_quantity_value) as corporate_product_quantity_value'),
                DB::raw('SUM(d.corporate_service_customer_number) as corporate_service_customer_number'),
                DB::raw('SUM(d.corporate_service_quantity_value) as corporate_service_quantity_value'),
                DB::raw('SUM(d.external_product_customer_number) as external_product_customer_number'),
                DB::raw('SUM(d.external_product_quantity_value) as external_product_quantity_value'),
                DB::raw('SUM(d.external_service_customer_number) as external_service_customer_number'),
                DB::raw('SUM(d.external_service_quantity_value) as external_service_quantity_value')
            ])
            ->from('business_target_companies as cp')
            ->join('business_target_department_groups as dg', 'dg.business_target_company_id', '=', 'cp.id')
            ->join('business_target_provinces as p', 'p.business_target_department_group_id', '=', 'dg.id')
            ->join('business_target_departments as d', 'd.business_target_province_id', '=', 'p.id');
            $query = self::filterSearch($request, $permissions, $query);
            $query->groupBy($groupBy);
        }, 'sub')
        ->select(['*', DB::raw('(COALESCE(corporate_product_customer_number, 0) + COALESCE(external_product_customer_number, 0)) AS total_product_customer_number'),  DB::raw('(COALESCE(corporate_product_quantity_value, 0) + COALESCE(external_product_quantity_value, 0)) AS total_product_quantity_value'),  DB::raw('(COALESCE(corporate_service_customer_number, 0) + COALESCE(external_service_customer_number, 0)) AS total_service_customer_number'),  DB::raw('(COALESCE(corporate_service_quantity_value, 0) + COALESCE(external_service_quantity_value, 0)) AS total_service_quantity_value'),  DB::raw('(COALESCE(corporate_product_customer_number, 0) + COALESCE(corporate_service_customer_number, 0) + COALESCE(external_product_customer_number, 0) + COALESCE(external_service_customer_number, 0)) AS total_customer_number'), DB::raw('(COALESCE(corporate_product_quantity_value, 0) + COALESCE(corporate_service_quantity_value, 0) + COALESCE(external_product_quantity_value, 0) + COALESCE(external_service_quantity_value, 0)) AS total_quantity_value')])
        ->orderBy($sortColumn, $order)
        ->get();
    }

    public static function getTagetBussinessProvince($request, $permissions, $groupBY) {
        $sortColumn = 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        return BusinessTargetCompany::fromSub(function($query) use ($request, $permissions, $groupBY) {
            $query->select([
                'cp.year',
                'cp.status',
                'd.department_name',
                'd.department_id',
                'cp.created_at',
                'cp.created_by',
                'p.province_id',
                'p.province_name as name',
                DB::raw('JSON_ARRAYAGG(d.id) as d_business_target_department_id'),
                DB::raw('SUM(d.corporate_product_customer_number) as corporate_product_customer_number'),
                DB::raw('SUM(d.corporate_product_quantity_value) as corporate_product_quantity_value'),
                DB::raw('SUM(d.corporate_service_customer_number) as corporate_service_customer_number'),
                DB::raw('SUM(d.corporate_service_quantity_value) as corporate_service_quantity_value'),
                DB::raw('SUM(d.external_product_customer_number) as external_product_customer_number'),
                DB::raw('SUM(d.external_product_quantity_value) as external_product_quantity_value'),
                DB::raw('SUM(d.external_service_customer_number) as external_service_customer_number'),
                DB::raw('SUM(d.external_service_quantity_value) as external_service_quantity_value')
            ])
            ->from('business_target_companies as cp')
            ->join('business_target_department_groups as dg', 'dg.business_target_company_id', '=', 'cp.id')
            ->join('business_target_provinces as p', 'p.business_target_department_group_id', '=', 'dg.id')
            ->join('business_target_departments as d', 'd.business_target_province_id', '=', 'p.id');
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
            $query->where('cp.year', $request->year);
        }

        if ($permissions['is_all_company']) {
        } else if($permissions['is_company']) {
            $query->where('cp.company_id', '=', auth()->user()->info->company_id);
        } else if($permissions['is_department']) {
            $query->where('d.department_id', '=', auth()->user()->info->department_id);
        } else {
            $query->where('cp.created_by', '=', auth()->user()->id);
        }

        if ($request->company_id) {
            $query->where('cp.company_id', $request->company_id);
        }

        if ($request->department_id) {
            $query->whereIn('d.department_id', $request->department_id);
        }

        if ($request->province_id) {
            $query->whereIn('p.province_id', $request->province_id);
        }
        return $query;
    }

    public static function printTargetBussinessDepartment($data, $request)
    {
        $rows = '';
        $result = '';
        $title_total = '';
        if ($request->type == 1) {
            foreach ($data['data'] as $departmentIndex => $department) {
                if (isset($request->expand) && $request->expand) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($departmentIndex + 1) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $department['name'] ).'</b></td>';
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
                } else {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($departmentIndex + 1) .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $department['name'] ).'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($department['corporate_product_customer_number']) && $department['corporate_product_customer_number'] != 0 ? formatCurrency($department['corporate_product_customer_number']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($department['corporate_product_quantity_value']) && $department['corporate_product_quantity_value'] != 0 ? formatCurrency($department['corporate_product_quantity_value']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($department['corporate_service_customer_number']) && $department['corporate_service_customer_number'] != 0 ? formatCurrency($department['corporate_service_customer_number']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($department['corporate_service_quantity_value']) && $department['corporate_service_quantity_value'] != 0 ? formatCurrency($department['corporate_service_quantity_value']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($department['external_product_customer_number']) && $department['external_product_customer_number'] != 0 ? formatCurrency($department['external_product_customer_number']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($department['external_product_quantity_value']) && $department['external_product_quantity_value'] != 0 ? formatCurrency($department['external_product_quantity_value']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($department['external_service_customer_number']) && $department['external_service_customer_number'] != 0 ? formatCurrency($department['external_service_customer_number']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($department['external_service_quantity_value']) && $department['external_service_quantity_value'] != 0 ? formatCurrency($department['external_service_quantity_value']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($department['total_product_customer_number']) && $department['total_product_customer_number'] != 0 ? formatCurrency($department['total_product_customer_number']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($department['total_product_quantity_value']) && $department['total_product_quantity_value'] != 0 ? formatCurrency($department['total_product_quantity_value']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($department['total_service_customer_number']) && $department['total_service_customer_number'] != 0 ? formatCurrency($department['total_service_customer_number']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($department['total_service_quantity_value']) && $department['total_service_quantity_value'] != 0 ? formatCurrency($department['total_service_quantity_value']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($department['total_customer_number']) && $department['total_customer_number'] != 0 ? formatCurrency($department['total_customer_number']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($department['total_quantity_value']) && $department['total_quantity_value'] != 0 ? formatCurrency($department['total_quantity_value']) : '-') .'</td>';
                    $rows .= '</tr>';
                }
            }
        } else {
            foreach ($data['data'] as $provinceIndex => $province) {
                if (isset($request->expand) && $request->expand) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($provinceIndex + 1) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $province['name'] ).'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['corporate_product_customer_number']) && $province['corporate_product_customer_number'] != 0 ? formatCurrency($province['corporate_product_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['corporate_product_quantity_value']) && $province['corporate_product_quantity_value'] != 0 ? formatCurrency($province['corporate_product_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['corporate_service_customer_number']) && $province['corporate_service_customer_number'] != 0 ? formatCurrency($province['corporate_service_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['corporate_service_quantity_value']) && $province['corporate_service_quantity_value'] != 0 ? formatCurrency($province['corporate_service_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['external_product_customer_number']) && $province['external_product_customer_number'] != 0 ? formatCurrency($province['external_product_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['external_product_quantity_value']) && $province['external_product_quantity_value'] != 0 ? formatCurrency($province['external_product_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['external_service_customer_number']) && $province['external_service_customer_number'] != 0 ? formatCurrency($province['external_service_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['external_service_quantity_value']) && $province['external_service_quantity_value'] != 0 ? formatCurrency($province['external_service_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['total_product_customer_number']) && $province['total_product_customer_number'] != 0 ? formatCurrency($province['total_product_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['total_product_quantity_value']) && $province['total_product_quantity_value'] != 0 ? formatCurrency($province['total_product_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['total_service_customer_number']) && $province['total_service_customer_number'] != 0 ? formatCurrency($province['total_service_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['total_service_quantity_value']) && $province['total_service_quantity_value'] != 0 ? formatCurrency($province['total_service_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['total_customer_number']) && $province['total_customer_number'] != 0 ? formatCurrency($province['total_customer_number']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['total_quantity_value']) && $province['total_quantity_value'] != 0 ? formatCurrency($province['total_quantity_value']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    foreach ($province['sub1'] as $departmentIndex => $department) {
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($departmentIndex + 1).'.'.($departmentIndex + 1) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $department['name'] ).'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($department['corporate_product_customer_number']) && $department['corporate_product_customer_number'] != 0 ? formatCurrency($department['corporate_product_customer_number']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($department['corporate_product_quantity_value']) && $department['corporate_product_quantity_value'] != 0 ? formatCurrency($department['corporate_product_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($department['corporate_service_customer_number']) && $department['corporate_service_customer_number'] != 0 ? formatCurrency($department['corporate_service_customer_number']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($department['corporate_service_quantity_value']) && $department['corporate_service_quantity_value'] != 0 ? formatCurrency($department['corporate_service_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($department['external_product_customer_number']) && $department['external_product_customer_number'] != 0 ? formatCurrency($department['external_product_customer_number']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($department['external_product_quantity_value']) && $department['external_product_quantity_value'] != 0 ? formatCurrency($department['external_product_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($department['external_service_customer_number']) && $department['external_service_customer_number'] != 0 ? formatCurrency($department['external_service_customer_number']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($department['external_service_quantity_value']) && $department['external_service_quantity_value'] != 0 ? formatCurrency($department['external_service_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($department['total_product_customer_number']) && $department['total_product_customer_number'] != 0 ? formatCurrency($department['total_product_customer_number']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($department['total_product_quantity_value']) && $department['total_product_quantity_value'] != 0 ? formatCurrency($department['total_product_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($department['total_service_customer_number']) && $department['total_service_customer_number'] != 0 ? formatCurrency($department['total_service_customer_number']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($department['total_service_quantity_value']) && $department['total_service_quantity_value'] != 0 ? formatCurrency($department['total_service_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($department['total_customer_number']) && $department['total_customer_number'] != 0 ? formatCurrency($department['total_customer_number']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($department['total_quantity_value']) && $department['total_quantity_value'] != 0 ? formatCurrency($department['total_quantity_value']) : '-') .'</td>';
                        $rows .= '</tr>';
                    }
                } else {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($provinceIndex + 1) .'</td>';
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


        $title_total .= '<tr>
                <td style="border: 1px solid black; text-align: center;" colspan="2"><b>Tổng cộng</b></td>
                <td style="border: 1px solid black; text-align: right;"><b>'.($data['total']['corporate_product_customer_number'] != 0 ? formatCurrency($data['total']['corporate_product_customer_number']) : '-').'</b></td>
                <td style="border: 1px solid black; text-align: right;"><b>'.($data['total']['corporate_product_quantity_value'] != 0 ? formatCurrency($data['total']['corporate_product_quantity_value']) : '-').'</b></td>
                <td style="border: 1px solid black; text-align: right;"><b>'.($data['total']['corporate_service_customer_number'] != 0 ? formatCurrency($data['total']['corporate_service_customer_number']) : '-').'</b></td>
                <td style="border: 1px solid black; text-align: right;"><b>'.($data['total']['corporate_service_quantity_value'] != 0 ? formatCurrency($data['total']['corporate_service_quantity_value']) : '-').'</b></td>
                <td style="border: 1px solid black; text-align: right;"><b>'.($data['total']['external_product_customer_number'] != 0 ? formatCurrency($data['total']['external_product_customer_number']) : '-').'</b></td>
                <td style="border: 1px solid black; text-align: right;"><b>'.($data['total']['external_product_quantity_value'] != 0 ? formatCurrency($data['total']['external_product_quantity_value']) : '-').'</b></td>
                <td style="border: 1px solid black; text-align: right;"><b>'.($data['total']['external_service_customer_number'] != 0 ? formatCurrency($data['total']['external_service_customer_number']) : '-').'</b></td>
                <td style="border: 1px solid black; text-align: right;"><b>'.($data['total']['external_service_quantity_value'] != 0 ? formatCurrency($data['total']['external_service_quantity_value']) : '-').'</b></td>
                <td style="border: 1px solid black; text-align: right;"><b>'.($data['total']['total_product_customer_number'] != 0 ? formatCurrency($data['total']['total_product_customer_number']) : '-').'</b></td>
                <td style="border: 1px solid black; text-align: right;"><b>'.($data['total']['total_product_quantity_value'] != 0 ? formatCurrency($data['total']['total_product_quantity_value']) : '-').'</b></td>
                <td style="border: 1px solid black; text-align: right;"><b>'.($data['total']['total_service_customer_number'] != 0 ? formatCurrency($data['total']['total_service_customer_number']) : '-').'</b></td>
                <td style="border: 1px solid black; text-align: right;"><b>'.($data['total']['total_service_quantity_value'] != 0 ? formatCurrency($data['total']['total_service_quantity_value']) : '-').'</b></td>
                <td style="border: 1px solid black; text-align: right;"><b>'.($data['total']['total_customer_number'] != 0 ? formatCurrency($data['total']['total_customer_number']) : '-').'</b></td>
                <td style="border: 1px solid black; text-align: right;"><b>'.($data['total']['total_quantity_value'] != 0 ? formatCurrency($data['total']['total_quantity_value']) : '-').'</b></td>
            </tr>';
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
                '.$title_total.'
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

    public static function printTargetBussinessCustomerDetail($data)
    {
        $rows = '';
        foreach ($data['data'] as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: center; word-wrap: break-word;">'. ($index + 1) .'</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: left; word-wrap: break-word;">'. str_replace('&', ' &amp; ', $item['code']). '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: left; word-wrap: break-word;">'. str_replace('&', ' &amp; ', $item['fullname']). '</td>';
            $rows .= '</tr>';
        }
        $result = '<table style="width: 100%; table-layout: auto; font-size: 13px;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Mã khách</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 450px"><b>Tên khách</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }
}
