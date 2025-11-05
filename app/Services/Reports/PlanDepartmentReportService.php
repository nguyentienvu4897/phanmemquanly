<?php
namespace App\Services\Reports;

use App\Model\Customers\WrServiceQuotation;
use App\Model\Plan\Market\MarketCompanyPlan;
use App\Model\Plan\Market\MarketDepartmentPlan;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PlanDepartmentReportService {

    public static function getPlanDepartmentReportSearchData($request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        // Get Market Plan
        $marketPlan = self::getMarketPlanCompany($request, $permissions);
        $marketPlanDepartment = self::getMarketPlanDepartment($request, $permissions);
        $marketPlanEmpl = self::getMarketPlanEmployee($request, $permissions);
        $datas = new Collection();
        foreach ($marketPlan as $mp) {
            $company = new Collection();
            self::getMarketEmplementCompany($company, $request, $permissions, $mp->company_id, $mp->approved_time);
            $result = $mp->toArray();
            $kq = self::getProcessMarketParent($company, $result);
            $datas->push(collect($kq));
        }
        $datas = $datas->map(function ($company) use ($request, $permissions, $marketPlanDepartment, $marketPlanEmpl) {
            $department = new Collection();
            $employee = new Collection();
            self::getMarketEmplementDepartment($department, $request, $permissions, $company['company_id'], $company['approved_time']);
            self::getMarketEmplementEmployee($employee, $request, $permissions, $company['company_id'], $company['approved_time']);
            $department_ary = $marketPlanDepartment->toArray();
            $co_department = collect($department_ary)
                ->where('company_id', $company['company_id'])
                ->values();
            $el_department = $department
                ->where('company_id', $company['company_id'])
                ->values();
            $department_after_ary = static::getProcessMarket($co_department, $el_department, 'department_id');
            $company['department'] = $department_after_ary;
            $company['department']->map(function ($de) use ($company, $marketPlanEmpl, $employee) {
                $employee_ary = $marketPlanEmpl->toArray();
                $co_employee = collect($employee_ary)
                    ->where('company_id', $company['company_id'])
                    ->where('department_id', $de['department_id'])
                    ->values();
                $el_empl = $employee
                    ->where('company_id', $company['company_id'])
                    ->where('department_id', $de['department_id'])
                    ->values();
                $employee_after_ary = static::getProcessMarket($co_employee, $el_empl, 'created_by');
                $de['employee'] = $employee_after_ary;
                return $de;
            });
            return $company;
        });
        return $datas;
    }

    public static function getPlanDepartmentPermissionReportSearchData($request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        // Get Market Plan
        $marketPlanDepartment = self::getMarketPlanDepartment($request, $permissions);
        $marketPlanEmpl = self::getMarketPlanEmployee($request, $permissions);
        $datas = new Collection();
        foreach ($marketPlanDepartment as $mp) {
            $department = new Collection();
            $employee = new Collection();
            self::getMarketEmplementDepartment($department, $request, $permissions, $mp['company_id'], $mp['approved_time']);
            self::getMarketEmplementEmployee($employee, $request, $permissions, $mp['company_id'], $mp['approved_time']);
            $result = $mp->toArray();
            $kq = self::getProcessMarketParent($department, $result);
            $datas->push(collect($kq));
        }

        $datas = $datas->map(function ($de) use ($marketPlanEmpl, $employee) {
            $employee_ary = $marketPlanEmpl->toArray();
            $co_employee = collect($employee_ary)
                ->where('department_id', $de['department_id'])
                ->values();
            $el_empl = $employee
                ->where('department_id', $de['department_id'])
                ->values();
            $employee_after_ary = static::getProcessMarket($co_employee, $el_empl, 'created_by');
            $de['employee'] = $employee_after_ary;
            return $de;
        });
        return $datas;
    }

    public static function getPlanEmployeePermissionReportSearchData($request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        // Get Market Plan
        $marketPlanEmpl = self::getMarketPlanEmployee($request, $permissions);
        $datas = new Collection();
        foreach ($marketPlanEmpl as $mp) {
            $employee = new Collection();
            self::getMarketEmplementEmployee($employee, $request, $permissions, $mp['company_id'], $mp['approved_time']);
            $result = $mp->toArray();
            $kq = self::getProcessMarketParent($employee, $result);
            $datas->push(collect($kq));
        }

        return $datas;
    }

    public static function getMarketEmplementCompany(&$company, $request, $permissions, $company_id, $approved_time) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        // Firm quotations
        $firm_quotations = FirmQuotation::fromSub(function($query) use ($request, $permissions, $approved_time, $company_id) {
            $query->from('firm_quotations as f')
                ->select(
                    'f.company_id',
                    DB::raw('JSON_ARRAYAGG(f.id) as quotations_id'),
                    DB::raw('SUM(f.total_after_vat) as e_product_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_product_order_quantity'),
                    DB::raw('JSON_ARRAYAGG(f.created_by) as e_total_number_employee'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN e.created_at > ? THEN f.created_by END) as e_number_employee_new'),

//                    DB::raw('JSON_ARRAYAGG(CASE WHEN f.approved_time < ? THEN f.customer_id END) as e_number_customer_following'),
//                    DB::raw('JSON_ARRAYAGG(CASE WHEN f.approved_time >= ? THEN f.customer_id END) as e_number_customer_common'),
//                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at > ? THEN f.customer_id END) as e_number_customer_new'),

                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND f.approved_time < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_following'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND f.approved_time > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_common'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_new'),

                    DB::raw('JSON_ARRAYAGG(c.province_id) as e_number_province')
                )
                ->setBindings([$approved_time])
                ->leftJoin('customers as c', 'f.customer_id', '=', 'c.id')
                ->leftJoin('employees as e', 'e.id', '=', 'f.created_by')
                ->where(function($q) {
                    $q->where('f.status', FirmQuotation::DA_DUYET)
                        ->orWhere('f.status', FirmQuotation::DA_LAP_HD)
                        ->orWhere('f.status', FirmQuotation::KHONG_HIEU_LUC);
                })
                ->where('f.company_id', $company_id);
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy('f.company_id');
        }, 'sub')
        ->select(['*'])
        ->get()
        ->toArray();

        foreach ($firm_quotations as $item) {
            $quotations_id = json_decode($item['quotations_id'], true);
            $total_number_employee = json_decode($item['e_total_number_employee'], true);
            $new_number_employee = json_decode($item['e_number_employee_new'], true);
            $new_number_employee = array_filter($new_number_employee, function($item) {
                return $item !== null;
            });
            $e_number_customer_following = json_decode($item['e_number_customer_following'], true);
            $e_number_customer_following = array_filter($e_number_customer_following, function($item) {
                return $item !== null;
            });
            $e_number_customer_common = json_decode($item['e_number_customer_common'], true);
            $e_number_customer_common = array_filter($e_number_customer_common, function($item) {
                return $item !== null;
            });
            $e_number_customer_new = json_decode($item['e_number_customer_new'], true);
            $e_number_customer_new = array_filter($e_number_customer_new, function($item) {
                return $item !== null;
            });
            $e_number_province = json_decode($item['e_number_province'], true);
            unset($item['e_total_number_employee']);
            unset($item['e_number_employee_new']);
            unset($item['e_number_customer_following']);
            unset($item['e_number_customer_common']);
            unset($item['e_number_customer_new']);
            unset($item['e_number_province']);
            $item['e_number_customer_ary'] = array_values(array_filter(array_merge($e_number_customer_new,$e_number_customer_common, $e_number_customer_following))) ?? [];
            $item['e_total_number_employee_ary'] = array_values(array_filter(array_unique($total_number_employee))) ?? [];
            $item['e_total_number_employee'] = count($item['e_total_number_employee_ary']);
            $item['e_number_employee_new_ary'] = array_values(array_filter(array_unique($new_number_employee))) ?? [];
            $item['e_number_employee_new'] = count($item['e_number_employee_new_ary']);
            $item['e_number_customer_following_ary'] = array_values(array_filter(array_unique($e_number_customer_following))) ?? [];
            $item['e_number_customer_following'] = count($item['e_number_customer_following_ary']);
            $item['e_number_customer_common_ary'] = array_values(array_filter(array_unique($e_number_customer_common))) ?? [];
            $item['e_number_customer_common'] = count($item['e_number_customer_common_ary']);
            $item['e_number_customer_new_ary'] = array_values(array_filter(array_unique($e_number_customer_new))) ?? [];
            $item['e_number_customer_new'] = count($item['e_number_customer_new_ary']);
            $item['e_number_province_ary'] = array_values(array_filter(array_unique($e_number_province))) ?? [];
            $item['e_number_province'] = count($item['e_number_province_ary']);
            $item['quotations_id'] = $quotations_id;
            $item['wr_id'] = [];
            $item['e_service_order_quantity'] = 0;
            $item['e_service_order_quantity_value'] = 0;
            $company->push(collect($item));
        }

        $wr_quotations = WrServiceQuotation::fromSub(function($query) use ($request, $permissions, $approved_time, $company_id) {
            $query->from('wr_service_quotations as f')
                ->select(
                    'f.company_id',
                    DB::raw('JSON_ARRAYAGG(f.id) as wr_id'),
                    DB::raw('SUM(f.total_after_vat) as e_service_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_service_order_quantity'),
                    DB::raw('JSON_ARRAYAGG(f.created_by) as e_total_number_employee'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN e.created_at > ? THEN f.created_by END) as e_number_employee_new'),


                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND f.approved_time < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_following'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND f.approved_time > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_common'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_new'),

                    DB::raw('JSON_ARRAYAGG(c.province_id) as e_number_province')
                )
                ->setBindings([$approved_time])
                ->leftJoin('customers as c', 'f.customer_id', '=', 'c.id')
                ->leftJoin('employees as e', 'e.id', '=', 'f.created_by')
                ->where(function($q) {
                    $q->where('f.status', WrServiceQuotation::STATUS_QUOTATION_APPROVED)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_HAS_CONTRACT)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_INVALID);
                })
                ->where('f.company_id', $company_id);
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy('f.company_id');
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();
        foreach ($wr_quotations as $item) {
            $wr_id = json_decode($item['wr_id'], true);
            $total_number_employee = json_decode($item['e_total_number_employee'], true);
            $new_number_employee = json_decode($item['e_number_employee_new'], true);
            $new_number_employee = array_filter($new_number_employee, function($item) {
                return $item !== null;
            });
            $e_number_customer_following = json_decode($item['e_number_customer_following'], true);
            $e_number_customer_following = array_filter($e_number_customer_following, function($item) {
                return $item !== null;
            });
            $e_number_customer_common = json_decode($item['e_number_customer_common'], true);
            $e_number_customer_common = array_filter($e_number_customer_common, function($item) {
                return $item !== null;
            });
            $e_number_customer_new = json_decode($item['e_number_customer_new'], true);
            $e_number_customer_new = array_filter($e_number_customer_new, function($item) {
                return $item !== null;
            });
            $e_number_province = json_decode($item['e_number_province'], true);
            unset($item['e_total_number_employee']);
            unset($item['e_number_employee_new']);
            unset($item['e_number_customer_following']);
            unset($item['e_number_customer_common']);
            unset($item['e_number_customer_new']);
            unset($item['e_number_province']);
            $item['e_number_customer_ary'] = array_values(array_filter(array_merge($e_number_customer_new,$e_number_customer_common, $e_number_customer_following))) ?? [];
            $item['e_total_number_employee_ary'] = array_values(array_filter(array_unique($total_number_employee))) ?? [];
            $item['e_total_number_employee'] = count($item['e_total_number_employee_ary']);
            $item['e_number_employee_new_ary'] = array_values(array_filter(array_unique($new_number_employee))) ?? [];
            $item['e_number_employee_new'] = count($item['e_number_employee_new_ary']);
            $item['e_number_customer_following_ary'] = array_values(array_filter(array_unique($e_number_customer_following))) ?? [];
            $item['e_number_customer_following'] = count($item['e_number_customer_following_ary']);
            $item['e_number_customer_common_ary'] = array_values(array_filter(array_unique($e_number_customer_common))) ?? [];
            $item['e_number_customer_common'] = count($item['e_number_customer_common_ary']);
            $item['e_number_customer_new_ary'] = array_values(array_filter(array_unique($e_number_customer_new))) ?? [];
            $item['e_number_customer_new'] = count($item['e_number_customer_new_ary']);
            $item['e_number_province_ary'] = array_values(array_filter(array_unique($e_number_province))) ?? [];
            $item['e_number_province'] = count($item['e_number_province_ary']);
            $item['wr_id'] = $wr_id ?? [];
            // check type
            self::pushDatasCompany($company, $item);
        }
        return;
    }

    public static function getMarketEmplementDepartment(&$department, $request, $permissions, $company_id, $approved_time) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        // Firm quotations
        $firm_quotations = FirmQuotation::fromSub(function($query) use ($request, $permissions, $approved_time, $company_id) {
            $query->from('firm_quotations as f')
                ->select(
                    'f.company_id',
                    'f.department_id',
                    'departments.name',
                    DB::raw('JSON_ARRAYAGG(f.id) as quotations_id'),
                    DB::raw('SUM(f.total_after_vat) as e_product_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_product_order_quantity'),
                    DB::raw('JSON_ARRAYAGG(f.created_by) as e_total_number_employee'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN e.created_at > ? THEN f.created_by END) as e_number_employee_new'),

//                    DB::raw('JSON_ARRAYAGG(CASE WHEN f.approved_time < ? THEN f.customer_id END) as e_number_customer_following'),
//                    DB::raw('JSON_ARRAYAGG(CASE WHEN f.approved_time >= ? THEN f.customer_id END) as e_number_customer_common'),
//                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at > ? THEN f.customer_id END) as e_number_customer_new'),


                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND f.approved_time < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_following'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND f.approved_time > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_common'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_new'),

                    DB::raw('JSON_ARRAYAGG(c.province_id) as e_number_province')
                )
                ->setBindings([$approved_time])
                ->leftJoin('customers as c', 'f.customer_id', '=', 'c.id')
                ->leftJoin('employees as e', 'e.id', '=', 'f.created_by')
                ->join('departments', 'departments.id', '=', 'f.department_id')
                ->where(function($q) {
                    $q->where('f.status', FirmQuotation::DA_DUYET)
                        ->orWhere('f.status', FirmQuotation::DA_LAP_HD)
                        ->orWhere('f.status', FirmQuotation::KHONG_HIEU_LUC);
                })
                ->where('f.company_id', $company_id);
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy([
                'f.department_id',
                'f.company_id'
            ]);
        }, 'sub')
        ->select(['*'])
        ->get()
        ->toArray();
        foreach ($firm_quotations as $item) {
            $quotations_id = json_decode($item['quotations_id'], true);
            $total_number_employee = json_decode($item['e_total_number_employee'], true);
            $new_number_employee = json_decode($item['e_number_employee_new'], true);
            $e_number_customer_following = json_decode($item['e_number_customer_following'], true);
            $e_number_customer_common = json_decode($item['e_number_customer_common'], true);
            $e_number_customer_new = json_decode($item['e_number_customer_new'], true);
            $e_number_province = json_decode($item['e_number_province'], true);
            unset($item['e_total_number_employee']);
            unset($item['e_number_employee_new']);
            unset($item['e_number_customer_following']);
            unset($item['e_number_customer_common']);
            unset($item['e_number_customer_new']);
            unset($item['e_number_province']);
            $item['e_number_customer_ary'] = array_values(array_unique(array_filter(array_merge($e_number_customer_new,$e_number_customer_common, $e_number_customer_following), function($item) {
                return $item !== null;
            }))) ?? [];
            $item['e_total_number_employee_ary'] = array_values(array_filter(array_unique($total_number_employee), function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_total_number_employee'] = count($item['e_total_number_employee_ary']);
            $item['e_number_employee_new_ary'] = array_values(array_filter(array_unique($new_number_employee))) ?? [];
            $item['e_number_employee_new'] = count($item['e_number_employee_new_ary']);
            $item['e_number_customer_following_ary'] = array_values(array_filter(array_unique($e_number_customer_following), function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_following'] = count($item['e_number_customer_following_ary']);
            $item['e_number_customer_common_ary'] = array_values(array_filter(array_unique($e_number_customer_common), function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_common'] = count($item['e_number_customer_common_ary']);
            $item['e_number_customer_new_ary'] = array_values(array_filter(array_unique($e_number_customer_new), function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_new'] = count($item['e_number_customer_new_ary']);
            $item['e_number_province_ary'] = array_values(array_filter(array_unique($e_number_province))) ?? [];
            $item['e_number_province'] = count($item['e_number_province_ary']);
            $item['e_service_order_quantity'] = 0;
            $item['e_service_order_quantity_value'] = 0;
            $item['quotations_id'] = $quotations_id;
            $item['wr_id'] = [];
            $department->push(collect($item));
        }
        $wr_quotations = WrServiceQuotation::fromSub(function($query) use ($request, $permissions, $approved_time, $company_id) {
            $query->from('wr_service_quotations as f')
                ->select(
                    'f.company_id',
                    'f.department_id',
                    'departments.name',
                    DB::raw('JSON_ARRAYAGG(f.id) as wr_id'),
                    DB::raw('SUM(f.total_after_vat) as e_service_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_service_order_quantity'),
                    DB::raw('JSON_ARRAYAGG(f.created_by) as e_total_number_employee'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN e.created_at > ? THEN f.created_by END) as e_number_employee_new'),

//                    DB::raw('JSON_ARRAYAGG(CASE WHEN f.approved_time < ? THEN f.customer_id END) as e_number_customer_following'),
//                    DB::raw('JSON_ARRAYAGG(CASE WHEN f.approved_time >= ? THEN f.customer_id END) as e_number_customer_common'),
//                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at > ? THEN f.customer_id END) as e_number_customer_new'),


                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND f.approved_time < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_following'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND f.approved_time > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_common'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_new'),

                    DB::raw('JSON_ARRAYAGG(c.province_id) as e_number_province')
                )
                ->setBindings([$approved_time])
                ->join('departments', 'departments.id', '=', 'f.department_id')
                ->leftJoin('customers as c', 'f.customer_id', '=', 'c.id')
                ->leftJoin('employees as e', 'e.id', '=', 'f.created_by')
                ->where(function($q) {
                    $q->where('f.status', WrServiceQuotation::STATUS_QUOTATION_APPROVED)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_HAS_CONTRACT)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_INVALID);
                })
                ->where('f.company_id', $company_id);
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy([
                'f.department_id',
                'f.company_id'
            ]);
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();
        foreach ($wr_quotations as $item) {
            $wr_id = json_decode($item['wr_id'], true);
            $total_number_employee = json_decode($item['e_total_number_employee'], true);
            $new_number_employee = json_decode($item['e_number_employee_new'], true);
            $e_number_customer_following = json_decode($item['e_number_customer_following'], true);
            $e_number_customer_common = json_decode($item['e_number_customer_common'], true);
            $e_number_customer_new = json_decode($item['e_number_customer_new'], true);
            $e_number_province = json_decode($item['e_number_province'], true);
            unset($item['e_total_number_employee']);
            unset($item['e_number_employee_new']);
            unset($item['e_number_customer_following']);
            unset($item['e_number_customer_common']);
            unset($item['e_number_customer_new']);
            unset($item['e_number_province']);
            $item['e_number_customer_ary'] = array_values(array_unique(array_filter(array_merge($e_number_customer_new,$e_number_customer_common, $e_number_customer_following), function($item) {
                return $item !== null;
            }))) ?? [];
            $item['e_total_number_employee_ary'] = array_values(array_filter(array_unique($total_number_employee),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_total_number_employee'] = count($item['e_total_number_employee_ary']);
            $item['e_number_employee_new_ary'] = array_values(array_filter(array_unique($new_number_employee),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_employee_new'] = count($item['e_number_employee_new_ary']);
            $item['e_number_customer_following_ary'] = array_values(array_filter(array_unique($e_number_customer_following),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_following'] = count($item['e_number_customer_following_ary']);
            $item['e_number_customer_common_ary'] = array_values(array_filter(array_unique($e_number_customer_common),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_common'] = count($item['e_number_customer_common_ary']);
            $item['e_number_customer_new_ary'] = array_values(array_filter(array_unique($e_number_customer_new),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_new'] = count($item['e_number_customer_new_ary']);
            $item['e_number_province_ary'] = array_values(array_filter(array_unique($e_number_province))) ?? [];
            $item['e_number_province'] = count($item['e_number_province_ary']);
            $item['wr_id'] = $wr_id ?? [];
            // check type
            self::pushDatasDepartment($department, $item);
        }
        return;
    }

    public static function getMarketEmplementEmployee(&$employee, $request, $permissions, $company_id, $approved_time) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        // Firm quotations
        $firm_quotations = FirmQuotation::fromSub(function($query) use ($request, $permissions, $approved_time, $company_id) {
            $query->from('firm_quotations as f')
                ->select(
                    'f.company_id',
                    'f.department_id',
                    'f.created_by',
                    'ef.fullname',
                    DB::raw('JSON_ARRAYAGG(f.id) as quotations_id'),
                    DB::raw('SUM(f.total_after_vat) as e_product_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_product_order_quantity'),
                    DB::raw('JSON_ARRAYAGG(f.created_by) as e_total_number_employee'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN e.created_at > ? THEN f.created_by END) as e_number_employee_new'),

                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND f.approved_time < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_following'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND f.approved_time > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_common'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_new'),

                    DB::raw('JSON_ARRAYAGG(c.province_id) as e_number_province')
                )
                ->setBindings([$approved_time])
                ->leftJoin('customers as c', 'f.customer_id', '=', 'c.id')
                ->leftJoin('employees as e', 'e.id', '=', 'f.created_by')
                ->leftJoin('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
                ->where(function($q) {
                    $q->where('f.status', FirmQuotation::DA_DUYET)
                        ->orWhere('f.status', FirmQuotation::DA_LAP_HD)
                        ->orWhere('f.status', FirmQuotation::KHONG_HIEU_LUC);
                })
                ->where('f.company_id', $company_id);
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy([
                'f.created_by',
                'f.department_id',
                'f.company_id'
            ]);
        }, 'sub')
        ->select(['*'])
        ->get()
        ->toArray();

        foreach ($firm_quotations as $item) {
            $quotations_id = json_decode($item['quotations_id'], true);
            $total_number_employee = json_decode($item['e_total_number_employee'], true);
            $new_number_employee = json_decode($item['e_number_employee_new'], true);
            $e_number_customer_following = json_decode($item['e_number_customer_following'], true);
            $e_number_customer_common = json_decode($item['e_number_customer_common'], true);
            $e_number_customer_new = json_decode($item['e_number_customer_new'], true);
            $e_number_province = json_decode($item['e_number_province'], true);
            unset($item['e_total_number_employee']);
            unset($item['e_number_employee_new']);
            unset($item['e_number_customer_following']);
            unset($item['e_number_customer_common']);
            unset($item['e_number_customer_new']);
            unset($item['e_number_province']);
            $item['e_number_customer_ary'] = array_values(array_unique(array_filter(array_merge($e_number_customer_new,$e_number_customer_common, $e_number_customer_following), function($item) {
                return $item !== null;
            }))) ?? [];
            $item['e_total_number_employee_ary'] = array_values(array_filter(array_unique($total_number_employee))) ?? [];
            $item['e_total_number_employee'] = count($item['e_total_number_employee_ary']);
            $item['e_number_employee_new_ary'] = array_values(array_filter(array_unique($new_number_employee))) ?? [];
            $item['e_number_employee_new'] = count($item['e_number_employee_new_ary']);
            $item['e_number_customer_following_ary'] = array_values(array_filter(array_unique($e_number_customer_following), function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_following'] = count($item['e_number_customer_following_ary']);
            $item['e_number_customer_common_ary'] = array_values(array_filter(array_unique($e_number_customer_common), function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_common'] = count($item['e_number_customer_common_ary']);
            $item['e_number_customer_new_ary'] = array_values(array_filter(array_unique($e_number_customer_new), function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_new'] = count($item['e_number_customer_new_ary']);
            $item['e_number_province_ary'] = array_values(array_filter(array_unique($e_number_province))) ?? [];
            $item['e_number_province'] = count($item['e_number_province_ary']);
            $item['quotations_id'] = $quotations_id;
            $item['wr_id'] = [];
            $item['e_service_order_quantity_value'] = 0;
            $item['e_service_order_quantity'] = 0;
            $employee->push(collect($item));
        }

        $wr_quotations = WrServiceQuotation::fromSub(function($query) use ($request, $permissions, $approved_time, $company_id) {
            $query->from('wr_service_quotations as f')
                ->select(
                    'f.company_id',
                    'f.department_id',
                    'f.created_by',
                    'ef.fullname',
                    DB::raw('JSON_ARRAYAGG(f.id) as wr_id'),
                    DB::raw('SUM(f.total_after_vat) as e_service_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_service_order_quantity'),
                    DB::raw('JSON_ARRAYAGG(f.created_by) as e_total_number_employee'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN e.created_at > ? THEN f.created_by END) as e_number_employee_new'),

//                    DB::raw('JSON_ARRAYAGG(CASE WHEN f.approved_time < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_following'),
//                    DB::raw('JSON_ARRAYAGG(CASE WHEN f.approved_time >= "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_common'),
//                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_new'),

                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND f.approved_time < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_following'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND f.approved_time > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_common'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_new'),

                    DB::raw('JSON_ARRAYAGG(c.province_id) as e_number_province')
                )
                ->setBindings([$approved_time])
                ->leftJoin('customers as c', 'f.customer_id', '=', 'c.id')
                ->leftJoin('employees as e', 'e.id', '=', 'f.created_by')
                ->leftJoin('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
                ->where(function($q) {
                    $q->where('f.status', WrServiceQuotation::STATUS_QUOTATION_APPROVED)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_HAS_CONTRACT)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_INVALID);
                })
                ->where('f.company_id', $company_id);
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy([
                'f.created_by',
                'f.department_id',
                'f.company_id'
            ]);
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();
        foreach ($wr_quotations as $item) {
            $wr_id = json_decode($item['wr_id'], true);
            $total_number_employee = json_decode($item['e_total_number_employee'], true);
            $new_number_employee = json_decode($item['e_number_employee_new'], true);
            $e_number_customer_following = json_decode($item['e_number_customer_following'], true);
            $e_number_customer_common = json_decode($item['e_number_customer_common'], true);
            $e_number_customer_new = json_decode($item['e_number_customer_new'], true);
            $e_number_province = json_decode($item['e_number_province'], true);
            unset($item['e_total_number_employee']);
            unset($item['e_number_employee_new']);
            unset($item['e_number_customer_following']);
            unset($item['e_number_customer_common']);
            unset($item['e_number_customer_new']);
            unset($item['e_number_province']);
            $item['e_number_customer_ary'] = array_values(array_unique(array_filter(array_merge($e_number_customer_new,$e_number_customer_common, $e_number_customer_following), function($item) {
                return $item !== null;
            }))) ?? [];
            $item['e_total_number_employee_ary'] = array_values(array_filter(array_unique($total_number_employee))) ?? [];
            $item['e_total_number_employee'] = count($item['e_total_number_employee_ary']);
            $item['e_number_employee_new_ary'] = array_values(array_filter(array_unique($new_number_employee), function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_employee_new'] = count($item['e_number_employee_new_ary']);
            $item['e_number_customer_following_ary'] = array_values(array_filter(array_unique($e_number_customer_following), function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_following'] = count($item['e_number_customer_following_ary']);
            $item['e_number_customer_common_ary'] = array_values(array_filter(array_unique($e_number_customer_common), function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_common'] = count($item['e_number_customer_common_ary']);
            $item['e_number_customer_new_ary'] = array_values(array_filter(array_unique($e_number_customer_new), function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_new'] = count($item['e_number_customer_new_ary']);
            $item['e_number_province_ary'] = array_values(array_filter(array_unique($e_number_province))) ?? [];
            $item['e_number_province'] = count($item['e_number_province_ary']);
            $item['wr_id'] = $wr_id ?? [];
            // check type
            self::pushDatasEmployee($employee, $item);
        }
        return;
    }

    public static function getMarketPlanCompany($request, $permissions) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        return MarketCompanyPlan::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'c.company_id',
                'companies.name',
                'c.created_at',
                'c.approved_time',
                DB::raw('JSON_ARRAYAGG(p.province_id) as number_province_ary'),
                DB::raw('JSON_ARRAYAGG(e.employee_id) as number_employee_old_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NOT NULL THEN cu.customer_id END) AS number_customer_following_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NULL THEN cu.customer_id END) AS number_customer_common_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NULL THEN cu.customer_name END) AS number_customer_new_ary'),
                DB::raw('(c.number_employee_old + c.number_employee_new) as total_number_employee'),
                DB::raw('c.number_employee_new as number_employee_new'),
                DB::raw('SUM(cu.product_order_quantity) as product_order_quantity'),
                DB::raw('SUM(cu.product_order_quantity_value) as product_order_quantity_value'),
                DB::raw('SUM(cu.service_order_quantity) as service_order_quantity'),
                DB::raw('SUM(cu.service_order_quantity_value) as service_order_quantity_value'),
                DB::raw('SUM(cu.total_order_quantity) as total_order_quantity'),
                DB::raw('SUM(cu.total_order_quantity_value) as total_order_quantity_value'),
                DB::raw('COUNT(DISTINCT p.province_id) AS number_province'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NULL THEN cu.customer_id END) AS number_customer_common'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NULL THEN cu.customer_name END) AS number_customer_new'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NOT NULL THEN cu.customer_id END) AS number_customer_following'),
            ])
            ->from('market_company_plans as c')
            ->join('market_department_plans as d', 'd.market_company_plan_id', '=', 'c.id')
            ->join('market_employee_plans as e', 'e.market_department_plan_id', '=', 'd.id')
            ->join('market_employee_plan_months as m', 'm.market_employee_plan_id', '=', 'e.id')
            ->join('market_employee_plan_provinces as p', 'p.market_employee_plan_month_id', '=', 'm.id')
            ->join('market_employee_plan_customers as cu', 'cu.market_employee_plan_province_id', '=', 'p.id')
            ->join('companies', 'companies.id', '=', 'c.company_id')
            ->where('c.status', MarketCompanyPlan::DA_DUYET);
            $query = self::filterSearch($request, $permissions, $query);
            $query->groupBy('c.company_id');
        }, 'sub')
        ->select(['*', DB::raw('number_customer_common + number_customer_new + number_customer_following AS total_number_customer')])
        ->orderBy($sortColumn, $order)
        ->get();
    }

    public static function getMarketPlanDepartment($request, $permissions) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        return MarketDepartmentPlan::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'c.company_id',
                'd.department_id',
                'departments.name',
                'c.created_at',
                'c.approved_time',
                DB::raw('JSON_ARRAYAGG(p.province_id) as number_province_ary'),
                DB::raw('JSON_ARRAYAGG(e.employee_id) as number_employee_old_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NOT NULL THEN cu.customer_id END) AS number_customer_following_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NULL THEN cu.customer_id END) AS number_customer_common_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NULL THEN cu.customer_name END) AS number_customer_new_ary'),
                DB::raw('(d.number_employee_old + d.number_employee_new) as total_number_employee'),
                DB::raw('d.number_employee_new as number_employee_new'),
                DB::raw('SUM(cu.product_order_quantity) as product_order_quantity'),
                DB::raw('SUM(cu.product_order_quantity_value) as product_order_quantity_value'),
                DB::raw('SUM(cu.service_order_quantity) as service_order_quantity'),
                DB::raw('SUM(cu.service_order_quantity_value) as service_order_quantity_value'),
                DB::raw('SUM(cu.total_order_quantity) as total_order_quantity'),
                DB::raw('SUM(cu.total_order_quantity_value) as total_order_quantity_value'),
                DB::raw('COUNT(DISTINCT p.province_id) AS number_province'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NULL THEN cu.customer_id END) AS number_customer_common'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NULL THEN cu.customer_name END) AS number_customer_new'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NOT NULL THEN cu.customer_id END) AS number_customer_following'),
            ])
            ->from('market_company_plans as c')
            ->join('market_department_plans as d', 'd.market_company_plan_id', '=', 'c.id')
            ->join('market_employee_plans as e', 'e.market_department_plan_id', '=', 'd.id')
            ->join('market_employee_plan_months as m', 'm.market_employee_plan_id', '=', 'e.id')
            ->join('market_employee_plan_provinces as p', 'p.market_employee_plan_month_id', '=', 'm.id')
            ->join('market_employee_plan_customers as cu', 'cu.market_employee_plan_province_id', '=', 'p.id')
            ->join('departments', 'departments.id', '=', 'd.department_id')
            ->where('c.status', MarketCompanyPlan::DA_DUYET);
            $query = self::filterSearch($request, $permissions, $query);
            $query->groupBy([
                'd.department_id',
                'c.company_id'
            ]);
        }, 'sub')
        ->select(['*', DB::raw('number_customer_common + number_customer_new + number_customer_following AS total_number_customer')])
        ->orderBy($sortColumn, $order)
        ->get();
    }

    public static function getMarketPlanEmployee($request, $permissions) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        return MarketDepartmentPlan::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'c.company_id',
                'e.created_by',
                'd.department_id',
                'ef.fullname',
                'c.created_at',
                'c.approved_time',
                DB::raw('JSON_ARRAYAGG(p.province_id) as number_province_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NOT NULL THEN cu.customer_id END) AS number_customer_following_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NULL THEN cu.customer_id END) AS number_customer_common_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NULL THEN cu.customer_name END) AS number_customer_new_ary'),
                DB::raw('0 as total_number_employee'),
                DB::raw('0 as number_employee_new'),
                DB::raw('SUM(cu.product_order_quantity) as product_order_quantity'),
                DB::raw('SUM(cu.product_order_quantity_value) as product_order_quantity_value'),
                DB::raw('SUM(cu.service_order_quantity) as service_order_quantity'),
                DB::raw('SUM(cu.service_order_quantity_value) as service_order_quantity_value'),
                DB::raw('SUM(cu.total_order_quantity) as total_order_quantity'),
                DB::raw('SUM(cu.total_order_quantity_value) as total_order_quantity_value'),
                DB::raw('COUNT(DISTINCT p.province_id) AS number_province'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NULL THEN cu.customer_id END) AS number_customer_common'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NULL THEN cu.customer_name END) AS number_customer_new'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NOT NULL THEN cu.customer_id END) AS number_customer_following'),
            ])
            ->from('market_company_plans as c')
            ->join('market_department_plans as d', 'd.market_company_plan_id', '=', 'c.id')
            ->join('market_employee_plans as e', 'e.market_department_plan_id', '=', 'd.id')
            ->join('market_employee_plan_months as m', 'm.market_employee_plan_id', '=', 'e.id')
            ->join('market_employee_plan_provinces as p', 'p.market_employee_plan_month_id', '=', 'm.id')
            ->join('market_employee_plan_customers as cu', 'cu.market_employee_plan_province_id', '=', 'p.id')
            ->leftJoin('employees as ep', 'ep.id', '=', 'e.created_by')
            ->leftJoin('employee_infos as ef', 'ep.employee_info_id', '=', 'ef.id')
            ->where('c.status', MarketCompanyPlan::DA_DUYET);
            $query = self::filterSearch($request, $permissions, $query);
            $query->groupBy([
                'e.created_by',
                'd.department_id',
                'c.company_id'
            ]);
        }, 'sub')
        ->select(['*', DB::raw('number_customer_common + number_customer_new + number_customer_following AS total_number_customer')])
        ->orderBy($sortColumn, $order)
        ->get();
    }

    public static function filterSearch($request, $permissions, $query)
    {
        if (isset($request->from_month)) {
            $query->where('m.month', '>=', $request->from_month);
        }
        if (isset($request->to_month)) {
            $query->where('m.month', '<=', $request->to_month);
        }

        if (isset($request->year)) {
            $query->where('m.year', $request->year);
        }

        if ($permissions['is_all_company']) {
        } else if($permissions['is_company']) {
            $query->where('c.company_id', '=', auth()->user()->info->company_id);
        } else if($permissions['is_department']) {
            $query->where('d.department_id', '=', auth()->user()->info->department_id);
        } else if($permissions['is_part']) {
            $query->where('e.part_id', '=', auth()->user()->info->part_id);
        } else {
            $query->where('e.employee_id', '=', auth()->user()->id);
        }

        if ($request->company_id) {
            $query->where('c.company_id', $request->company_id);
        }

        if ($request->department_id) {
            $query->where('d.department_id', $request->department_id);
        }

        if ($request->part_id) {
            $query->where('e.part_id', $request->part_id);
        }

        if ($request->employee_id) {
            $query->where('e.employee_id', $request->employee_id);
        }
        return $query;
    }

    public static function elementFilterSearch($request, $permissions, $query)
    {
        if (isset($request->from_month)) {
            $query->whereMonth('f.created_at', '>=', $request->from_month);
        }
        if (isset($request->to_month)) {
            $query->whereMonth('f.created_at', '<=', $request->to_month);
        }

        if (isset($request->year)) {
            $query->whereYear('f.created_at', $request->year);
        }

        if ($permissions['is_all_company']) {
        } else if($permissions['is_company']) {
            $query->where('f.company_id', '=', auth()->user()->info->company_id);
        } else if($permissions['is_department']) {
            $query->where('f.department_id', '=', auth()->user()->info->department_id);
        } else if($permissions['is_part']) {
            $query->where('f.part_id', '=', auth()->user()->info->part_id);
        } else {
            $query->where('f.created_by', '=', auth()->user()->id);
        }

        if ($request->company_id) {
            $query->where('f.company_id', $request->company_id);
        }

        if ($request->department_id) {
            $query->where('f.department_id', $request->department_id);
        }

        if ($request->part_id) {
            $query->where('f.part_id', $request->part_id);
        }

        if ($request->employee_id) {
            $query->where('f.created_by', $request->employee_id);
        }
        return $query;
    }

    public static function pushDatasCompany(&$company, $item) {
        $co = $company->where('company_id', $item['company_id'])->first();
        if ($co) {
            $co['e_service_order_quantity'] = $item['e_service_order_quantity'];
            $co['e_service_order_quantity_value'] = $item['e_service_order_quantity_value'];
            $merged_total_number_employee_ary = array_unique(array_merge($co['e_total_number_employee_ary'] ?? [], $item['e_total_number_employee_ary']));
            $merged_new_number_employee_ary = array_unique(array_merge($co['e_number_employee_new_ary'], $item['e_number_employee_new_ary']));
            $merged_number_customer_following_ary = array_unique(array_merge($co['e_number_customer_following_ary'], $item['e_number_customer_following_ary']));
            $merged_e_number_customer_common_ary = array_unique(array_merge($co['e_number_customer_common_ary'], $item['e_number_customer_common_ary']));
            $merged_e_number_customer_new_ary = array_unique(array_merge($co['e_number_customer_new_ary'], $item['e_number_customer_new_ary']));
            $merged_e_number_province_ary = array_unique(array_merge($co['e_number_province_ary'], $item['e_number_province_ary']));

            $co['e_total_number_employee_ary'] = array_values($merged_total_number_employee_ary);
            $co['e_total_number_employee'] = count($co['e_total_number_employee_ary']);
            $co['e_number_employee_new_ary'] = array_values($merged_new_number_employee_ary);
            $co['e_number_employee_new'] = count($co['e_number_employee_new_ary']);
            $co['e_number_customer_following_ary'] = array_values($merged_number_customer_following_ary);
            $co['e_number_customer_following'] = count($co['e_number_customer_following_ary']);
            $co['e_number_customer_common_ary'] = array_values($merged_e_number_customer_common_ary);
            $co['e_number_customer_common'] = count($co['e_number_customer_common_ary']);
            $co['e_number_customer_new_ary'] = array_values($merged_e_number_customer_new_ary);
            $co['e_number_customer_new'] = count($co['e_number_customer_new_ary']);
            $co['e_number_province_ary'] = array_values($merged_e_number_province_ary);
            $co['e_number_province'] = count($co['e_number_province_ary']);
            $co['e_number_customer_ary'] = array_values(array_unique(array_merge($co['e_number_customer_ary'],$item['e_number_customer_ary']))) ?? [];
            $co['wr_id'] = $item['wr_id'];
        } else {
            $item['quotations_id'] = [];
            $item['e_product_order_quantity_value'] = 0;
            $item['e_product_order_quantity'] = 0;
            $company->push(collect($item));
        }
    }

    public static function pushDatasDepartment(&$department, $item) {
        $co = $department->where('company_id', $item['company_id'])
            ->where('department_id', $item['department_id'])
            ->first();
        if ($co) {
            $co['wr_id'] = $item['wr_id'] ?? [];
            $co['e_service_order_quantity'] = $item['e_service_order_quantity'];
            $co['e_service_order_quantity_value'] = $item['e_service_order_quantity_value'];
            $merged_total_number_employee_ary = array_unique(array_merge($co['e_total_number_employee_ary'] ?? [], $item['e_total_number_employee_ary']));
            $merged_new_number_employee_ary = array_unique(array_merge($co['e_number_employee_new_ary'], $item['e_number_employee_new_ary']));
            $merged_number_customer_following_ary = array_unique(array_merge($co['e_number_customer_following_ary'], $item['e_number_customer_following_ary']));
            $merged_e_number_customer_common_ary = array_unique(array_merge($co['e_number_customer_common_ary'], $item['e_number_customer_common_ary']));
            $merged_e_number_customer_new_ary = array_unique(array_merge($co['e_number_customer_new_ary'], $item['e_number_customer_new_ary']));
            $merged_e_number_province_ary = array_unique(array_merge($co['e_number_province_ary'], $item['e_number_province_ary']));

            $co['e_total_number_employee_ary'] = array_values($merged_total_number_employee_ary);
            $co['e_total_number_employee'] = count($co['e_total_number_employee_ary']);
            $co['e_number_employee_new_ary'] = array_values($merged_new_number_employee_ary);
            $co['e_number_employee_new'] = count($co['e_number_employee_new_ary']);
            $co['e_number_customer_following_ary'] = array_values($merged_number_customer_following_ary);
            $co['e_number_customer_following'] = count($co['e_number_customer_following_ary']);
            $co['e_number_customer_common_ary'] = array_values($merged_e_number_customer_common_ary);
            $co['e_number_customer_common'] = count($co['e_number_customer_common_ary']);
            $co['e_number_customer_new_ary'] = array_values($merged_e_number_customer_new_ary);
            $co['e_number_customer_new'] = count($co['e_number_customer_new_ary']);
            $co['e_number_province_ary'] = array_values($merged_e_number_province_ary);
            $co['e_number_province'] = count($co['e_number_province_ary']);
            $co['e_number_customer_ary'] = array_values(array_unique(array_merge($co['e_number_customer_ary'],$item['e_number_customer_ary']))) ?? [];
        } else {
            $item['quotations_id'] = [];
            $item['e_product_order_quantity_value'] = 0;
            $item['e_product_order_quantity'] = 0;
            $department->push(collect($item));
        }
    }

    public static function pushDatasEmployee(&$employee, $item) {
        $co = $employee->where('company_id', $item['company_id'])
            ->where('department_id', $item['department_id'])
            ->where('created_by', $item['created_by'])
            ->first();
        if ($co) {
            $co['wr_id'] = $item['wr_id'] ;
            $co['e_service_order_quantity'] = $item['e_service_order_quantity'];
            $co['e_service_order_quantity_value'] = $item['e_service_order_quantity_value'];
            $merged_total_number_employee_ary = array_unique(array_merge($co['e_total_number_employee_ary'] ?? [], $item['e_total_number_employee_ary']));
            $merged_new_number_employee_ary = array_unique(array_merge($co['e_number_employee_new_ary'], $item['e_number_employee_new_ary']));
            $merged_number_customer_following_ary = array_unique(array_merge($co['e_number_customer_following_ary'], $item['e_number_customer_following_ary']));
            $merged_e_number_customer_common_ary = array_unique(array_merge($co['e_number_customer_common_ary'], $item['e_number_customer_common_ary']));
            $merged_e_number_customer_new_ary = array_unique(array_merge($co['e_number_customer_new_ary'], $item['e_number_customer_new_ary']));
            $merged_e_number_province_ary = array_unique(array_merge($co['e_number_province_ary'], $item['e_number_province_ary']));

            $co['e_total_number_employee_ary'] = array_values($merged_total_number_employee_ary);
            $co['e_total_number_employee'] = count($co['e_total_number_employee_ary']);
            $co['e_number_employee_new_ary'] = array_values($merged_new_number_employee_ary);
            $co['e_number_employee_new'] = count($co['e_number_employee_new_ary']);
            $co['e_number_customer_following_ary'] = array_values($merged_number_customer_following_ary);
            $co['e_number_customer_following'] = count($co['e_number_customer_following_ary']);
            $co['e_number_customer_common_ary'] = array_values($merged_e_number_customer_common_ary);
            $co['e_number_customer_common'] = count($co['e_number_customer_common_ary']);
            $co['e_number_customer_new_ary'] = array_values($merged_e_number_customer_new_ary);
            $co['e_number_customer_new'] = count($co['e_number_customer_new_ary']);
            $co['e_number_province_ary'] = array_values($merged_e_number_province_ary);
            $co['e_number_province'] = count($co['e_number_province_ary']);
            $co['e_number_customer_ary'] = array_values(array_unique(array_merge($co['e_number_customer_ary'],$item['e_number_customer_ary']))) ?? [];
        } else {
            $item['quotations_id'] = [];
            $item['e_product_order_quantity_value'] = 0;
            $item['e_product_order_quantity'] = 0;
            $employee->push(collect($item));
        }
    }

    public static function printMarketPlanDepartment($data, $permissions, $request)
    {
        // dd($data['data'][0]['department']);
        $rows = '';
        if ($permissions['is_all_company'] || $permissions['is_company']) {
            foreach ($data['data'] as $index => $company) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $company['name']). '</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>KH</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['total_number_employee'] != 0 ? formatCurrency($company['total_number_employee'], 2) : formatCurrency($company['total_number_employee'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['number_employee_new'] != 0 ? formatCurrency($company['number_employee_new'], 2) : formatCurrency($company['number_employee_new'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['total_number_customer'] != 0 ? formatCurrency($company['total_number_customer'], 2) : formatCurrency($company['total_number_customer'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['number_customer_following'] != 0 ? formatCurrency($company['number_customer_following'], 2) : formatCurrency($company['number_customer_following'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['number_customer_common'] != 0 ? formatCurrency($company['number_customer_common'], 2) : formatCurrency($company['number_customer_common'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['number_customer_new'] != 0 ? formatCurrency($company['number_customer_new'], 2) : formatCurrency($company['number_customer_new'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['number_province'] != 0 ? formatCurrency($company['number_province'], 2) : formatCurrency($company['number_province'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['product_order_quantity'] != 0 ? formatCurrency($company['product_order_quantity'], 2) : formatCurrency($company['product_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['product_order_quantity_value'] != 0 ? formatCurrency($company['product_order_quantity_value'], 2) : formatCurrency($company['product_order_quantity_value'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['service_order_quantity'] != 0 ? formatCurrency($company['service_order_quantity'], 2) : formatCurrency($company['service_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['service_order_quantity_value'] != 0 ? formatCurrency($company['service_order_quantity_value'], 2) : formatCurrency($company['service_order_quantity_value'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['total_order_quantity'] != 0 ? formatCurrency($company['total_order_quantity'], 2) : formatCurrency($company['total_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['total_order_quantity_value'] != 0 ? formatCurrency($company['total_order_quantity_value'], 2) : formatCurrency($company['total_order_quantity_value'])) .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>TH</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['e_total_number_employee'] != 0 ? formatCurrency($company['e_total_number_employee'], 2) : formatCurrency($company['e_total_number_employee'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['e_number_employee_new'] != 0 ? formatCurrency($company['e_number_employee_new'], 2) : formatCurrency($company['e_number_employee_new'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['e_total_number_customer'] != 0 ? formatCurrency($company['e_total_number_customer'], 2) : formatCurrency($company['e_total_number_customer'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['e_number_customer_following'] != 0 ? formatCurrency($company['e_number_customer_following'], 2) : formatCurrency($company['e_number_customer_following'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['e_number_customer_common'] != 0 ? formatCurrency($company['e_number_customer_common'], 2) : formatCurrency($company['e_number_customer_common'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['e_number_customer_new'] != 0 ? formatCurrency($company['e_number_customer_new'],2) : formatCurrency($company['e_number_customer_new'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['e_number_province'] != 0 ? formatCurrency($company['e_number_province'],2) : formatCurrency($company['e_number_province'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['e_product_order_quantity'] != 0 ? formatCurrency($company['e_product_order_quantity'],2) : formatCurrency($company['e_product_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['e_product_order_quantity_value'] != 0 ? formatCurrency($company['e_product_order_quantity_value'],2) : formatCurrency($company['e_product_order_quantity_value'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['e_service_order_quantity'] != 0 ? formatCurrency($company['e_service_order_quantity'],2) : formatCurrency($company['e_service_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['e_service_order_quantity_value'] != 0 ? formatCurrency($company['e_service_order_quantity_value'],2) : formatCurrency($company['e_service_order_quantity_value'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['e_total_order_quantity'] != 0 ? formatCurrency($company['e_total_order_quantity'],2) : formatCurrency($company['e_total_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['e_total_order_quantity_value'] != 0 ? formatCurrency($company['e_total_order_quantity_value'],2) : formatCurrency($company['e_total_order_quantity_value'])) .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ HT</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($company['per_total_number_employee'] < 100 ? 'color:#c70808' : '').'"><b>'. ($company['per_total_number_employee'] != 0 ? formatCurrency($company['per_total_number_employee'], 2) : formatCurrency($company['per_total_number_employee'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($company['per_number_employee_new'] < 100 ? 'color:#c70808' : '').'"><b>'. ($company['per_number_employee_new'] != 0 ? formatCurrency($company['per_number_employee_new'], 2) : formatCurrency($company['per_number_employee_new'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($company['per_total_number_customer'] < 100 ? 'color:#c70808' : '').'"><b>'. ($company['per_total_number_customer'] != 0 ? formatCurrency($company['per_total_number_customer'], 2) : formatCurrency($company['per_total_number_customer'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($company['per_number_customer_following'] < 100 ? 'color:#c70808' : '').'"><b>'. ($company['per_number_customer_following'] != 0 ? formatCurrency($company['per_number_customer_following'], 2) : formatCurrency($company['per_number_customer_following'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($company['per_number_customer_common'] < 100 ? 'color:#c70808' : '').'"><b>'. ($company['per_number_customer_common'] != 0 ? formatCurrency($company['per_number_customer_common'], 2) : formatCurrency($company['per_number_customer_common'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($company['per_number_customer_new'] < 100 ? 'color:#c70808' : '').'"><b>'. ($company['per_number_customer_new'] != 0 ? formatCurrency($company['per_number_customer_new'], 2) : formatCurrency($company['per_number_customer_new'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($company['per_number_province'] < 100 ? 'color:#c70808' : '').'"><b>'. ($company['per_number_province'] != 0 ? formatCurrency($company['per_number_province'], 2) : formatCurrency($company['per_number_province'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($company['per_product_order_quantity'] < 100 ? 'color:#c70808' : '').'"><b>'. ($company['per_product_order_quantity'] != 0 ? formatCurrency($company['per_product_order_quantity'], 2) : formatCurrency($company['per_product_order_quantity'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($company['per_product_order_quantity_value'] < 100 ? 'color:#c70808' : '').'"><b>'. ($company['per_product_order_quantity_value'] != 0 ? formatCurrency($company['per_product_order_quantity_value'], 2) : formatCurrency($company['per_product_order_quantity_value'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($company['per_service_order_quantity'] < 100 ? 'color:#c70808' : '').'"><b>'. ($company['per_service_order_quantity'] != 0 ? formatCurrency($company['per_service_order_quantity'], 2) : formatCurrency($company['per_service_order_quantity'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($company['per_service_order_quantity_value'] < 100 ? 'color:#c70808' : '').'"><b>'. ($company['per_service_order_quantity_value'] != 0 ? formatCurrency($company['per_service_order_quantity_value'], 2) : formatCurrency($company['per_service_order_quantity_value'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($company['per_total_order_quantity'] < 100 ? 'color:#c70808' : '').'"><b>'. ($company['per_total_order_quantity'] != 0 ? formatCurrency($company['per_total_order_quantity'], 2) : formatCurrency($company['per_total_order_quantity'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($company['per_total_order_quantity_value'] < 100 ? 'color:#c70808' : '').'"><b>'. ($company['per_total_order_quantity_value'] != 0 ? formatCurrency($company['per_total_order_quantity_value'], 2) : formatCurrency($company['per_total_order_quantity_value'])) .'%</b></td>';
                $rows .= '</tr>';
                foreach ($company['department'] as $departmentIndex => $department) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: left;" rowspan="3"><b>'. ($index + 1).'.'. ($departmentIndex + 1) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $department['name']). '</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: left;"><b>KH</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['total_number_employee'] != 0 ? formatCurrency($department['total_number_employee'], 2) : formatCurrency($department['total_number_employee'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['number_employee_new'] != 0 ? formatCurrency($department['number_employee_new'], 2) : formatCurrency($department['number_employee_new'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['total_number_customer'] != 0 ? formatCurrency($department['total_number_customer'], 2) : formatCurrency($department['total_number_customer'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['number_customer_following'] != 0 ? formatCurrency($department['number_customer_following'], 2) : formatCurrency($department['number_customer_following'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['number_customer_common'] != 0 ? formatCurrency($department['number_customer_common'], 2) : formatCurrency($department['number_customer_common'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['number_customer_new'] != 0 ? formatCurrency($department['number_customer_new'], 2) : formatCurrency($department['number_customer_new'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['number_province'] != 0 ? formatCurrency($department['number_province'], 2) : formatCurrency($department['number_province'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['product_order_quantity'] != 0 ? formatCurrency($department['product_order_quantity'], 2) : formatCurrency($department['product_order_quantity'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['product_order_quantity_value'] != 0 ? formatCurrency($department['product_order_quantity_value'], 2) : formatCurrency($department['product_order_quantity_value'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['service_order_quantity'] != 0 ? formatCurrency($department['service_order_quantity'], 2) : formatCurrency($department['service_order_quantity'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['service_order_quantity_value'] != 0 ? formatCurrency($department['service_order_quantity_value'], 2) : formatCurrency($department['service_order_quantity_value'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['total_order_quantity'] != 0 ? formatCurrency($department['total_order_quantity'], 2) : formatCurrency($department['total_order_quantity'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['total_order_quantity_value'] != 0 ? formatCurrency($department['total_order_quantity_value'], 2) : formatCurrency($department['total_order_quantity_value'])) .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: left;"><b>TH</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['e_total_number_employee'] != 0 ? formatCurrency($department['e_total_number_employee'], 2) : formatCurrency($department['e_total_number_employee'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['e_number_employee_new'] != 0 ? formatCurrency($department['e_number_employee_new'], 2) : formatCurrency($department['e_number_employee_new'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['e_total_number_customer'] != 0 ? formatCurrency($department['e_total_number_customer'], 2) : formatCurrency($department['e_total_number_customer'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['e_number_customer_following'] != 0 ? formatCurrency($department['e_number_customer_following'], 2) : formatCurrency($department['e_number_customer_following'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['e_number_customer_common'] != 0 ? formatCurrency($department['e_number_customer_common'], 2) : formatCurrency($department['e_number_customer_common'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['e_number_customer_new'] != 0 ? formatCurrency($department['e_number_customer_new'], 2) : formatCurrency($department['e_number_customer_new'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['e_number_province'] != 0 ? formatCurrency($department['e_number_province'], 2) : formatCurrency($department['e_number_province'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['e_product_order_quantity'] != 0 ? formatCurrency($department['e_product_order_quantity'], 2) : formatCurrency($department['e_product_order_quantity'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['e_product_order_quantity_value'] != 0 ? formatCurrency($department['e_product_order_quantity_value'], 2) : formatCurrency($department['e_product_order_quantity_value'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['e_service_order_quantity'] != 0 ? formatCurrency($department['e_service_order_quantity'], 2) : formatCurrency($department['e_service_order_quantity'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['e_service_order_quantity_value'] != 0 ? formatCurrency($department['e_service_order_quantity_value'], 2) : formatCurrency($department['e_service_order_quantity_value'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['e_total_order_quantity'] != 0 ? formatCurrency($department['e_total_order_quantity'], 2) : formatCurrency($department['e_total_order_quantity'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['e_total_order_quantity_value'] != 0 ? formatCurrency($department['e_total_order_quantity_value'], 2) : formatCurrency($department['e_total_order_quantity_value'])) .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: left;"><b>Tỷ lệ HT</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_total_number_employee'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($department['per_total_number_employee'] != 0 ? formatCurrency($department['per_total_number_employee']) : formatCurrency($department['per_total_number_employee'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_number_employee_new'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($department['per_number_employee_new'] != 0 ? formatCurrency($department['per_number_employee_new']) : formatCurrency($department['per_number_employee_new'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_total_number_customer'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($department['per_total_number_customer'] != 0 ? formatCurrency($department['per_total_number_customer']) : formatCurrency($department['per_total_number_customer'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_number_customer_following'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($department['per_number_customer_following'] != 0 ? formatCurrency($department['per_number_customer_following']) : formatCurrency($department['per_number_customer_following'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_number_customer_common'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($department['per_number_customer_common'] != 0 ? formatCurrency($department['per_number_customer_common']) : formatCurrency($department['per_number_customer_common'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_number_customer_new'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($department['per_number_customer_new'] != 0 ? formatCurrency($department['per_number_customer_new']) : formatCurrency($department['per_number_customer_new'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_number_province'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($department['per_number_province'] != 0 ? formatCurrency($department['per_number_province']) : formatCurrency($department['per_number_province'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_product_order_quantity'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($department['per_product_order_quantity'] != 0 ? formatCurrency($department['per_product_order_quantity']) : formatCurrency($department['per_product_order_quantity'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_product_order_quantity_value'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($department['per_product_order_quantity_value'] != 0 ? formatCurrency($department['per_product_order_quantity_value']) : formatCurrency($department['per_product_order_quantity_value'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_service_order_quantity'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($department['per_service_order_quantity'] != 0 ? formatCurrency($department['per_service_order_quantity']) : formatCurrency($department['per_service_order_quantity'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_service_order_quantity_value'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($department['per_service_order_quantity_value'] != 0 ? formatCurrency($department['per_service_order_quantity_value']) : formatCurrency($department['per_service_order_quantity_value'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_total_order_quantity'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($department['per_total_order_quantity'] != 0 ? formatCurrency($department['per_total_order_quantity']) : formatCurrency($department['per_total_order_quantity'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_total_order_quantity_value'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($department['per_total_order_quantity_value'] != 0 ? formatCurrency($department['per_total_order_quantity_value']) : formatCurrency($department['per_total_order_quantity_value'])) .'%</b></td>';
                    $rows .= '</tr>';
                    if (isset($request->expand) && $request->expand == 'true') {
                        foreach ($department['employee'] as $employeeIndex => $employee) {
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($index + 1) .'.'. ($departmentIndex + 1).'.'. ($employeeIndex + 1) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $employee['fullname'] ).'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">KH</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;">-</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;">-</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['total_number_customer'] != 0 ? formatCurrency($employee['total_number_customer']) : formatCurrency($employee['total_number_customer'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['number_customer_following'] != 0 ? formatCurrency($employee['number_customer_following']) : formatCurrency($employee['number_customer_following'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['number_customer_common'] != 0 ? formatCurrency($employee['number_customer_common']) : formatCurrency($employee['number_customer_common'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['number_customer_new'] != 0 ? formatCurrency($employee['number_customer_new']) : formatCurrency($employee['number_customer_new'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['number_province'] != 0 ? formatCurrency($employee['number_province']) : formatCurrency($employee['number_province'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['product_order_quantity'] != 0 ? formatCurrency($employee['product_order_quantity']) : formatCurrency($employee['product_order_quantity'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['product_order_quantity_value'] != 0 ? formatCurrency($employee['product_order_quantity_value']) : formatCurrency($employee['product_order_quantity_value'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['service_order_quantity'] != 0 ? formatCurrency($employee['service_order_quantity']) : formatCurrency($employee['service_order_quantity'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['service_order_quantity_value'] != 0 ? formatCurrency($employee['service_order_quantity_value']) : formatCurrency($employee['service_order_quantity_value'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['total_order_quantity'] != 0 ? formatCurrency($employee['total_order_quantity']) : formatCurrency($employee['total_order_quantity'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['total_order_quantity_value'] != 0 ? formatCurrency($employee['total_order_quantity_value']) : formatCurrency($employee['total_order_quantity_value'])) .'</td>';
                            $rows .= '</tr>';
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">TH</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;">-</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;">-</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_total_number_customer'] != 0 ? formatCurrency($employee['e_total_number_customer']) : formatCurrency($employee['e_total_number_customer'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_number_customer_following'] != 0 ? formatCurrency($employee['e_number_customer_following']) : formatCurrency($employee['e_number_customer_following'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_number_customer_common'] != 0 ? formatCurrency($employee['e_number_customer_common']) : formatCurrency($employee['e_number_customer_common'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_number_customer_new'] != 0 ? formatCurrency($employee['e_number_customer_new']) : formatCurrency($employee['e_number_customer_new'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_number_province'] != 0 ? formatCurrency($employee['e_number_province']) : formatCurrency($employee['e_number_province'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_product_order_quantity'] != 0 ? formatCurrency($employee['e_product_order_quantity']) : formatCurrency($employee['e_product_order_quantity'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_product_order_quantity_value'] != 0 ? formatCurrency($employee['e_product_order_quantity_value']) : formatCurrency($employee['e_product_order_quantity_value'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_service_order_quantity'] != 0 ? formatCurrency($employee['e_service_order_quantity']) : formatCurrency($employee['e_service_order_quantity'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_service_order_quantity_value'] != 0 ? formatCurrency($employee['e_service_order_quantity_value']) : formatCurrency($employee['e_service_order_quantity_value'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_total_order_quantity'] != 0 ? formatCurrency($employee['e_total_order_quantity']) : formatCurrency($employee['e_total_order_quantity'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_total_order_quantity_value'] != 0 ? formatCurrency($employee['e_total_order_quantity_value']) : formatCurrency($employee['e_total_order_quantity_value'])) .'</td>';
                            $rows .= '</tr>';
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ HT</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;">-</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;">-</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_total_number_customer'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_total_number_customer'] != 0 ? formatCurrency($employee['per_total_number_customer']) : formatCurrency($employee['per_total_number_customer'])) .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_number_customer_following'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_number_customer_following'] != 0 ? formatCurrency($employee['per_number_customer_following']) : formatCurrency($employee['per_number_customer_following'])) .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_number_customer_common'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_number_customer_common'] != 0 ? formatCurrency($employee['per_number_customer_common']) : formatCurrency($employee['per_number_customer_common'])) .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_number_customer_new'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_number_customer_new'] != 0 ? formatCurrency($employee['per_number_customer_new']) : formatCurrency($employee['per_number_customer_new'])) .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_number_province'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_number_province'] != 0 ? formatCurrency($employee['per_number_province']) : formatCurrency($employee['per_number_province'])) .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_product_order_quantity'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_product_order_quantity'] != 0 ? formatCurrency($employee['per_product_order_quantity']) : formatCurrency($employee['per_product_order_quantity'])) .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_product_order_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_product_order_quantity_value'] != 0 ? formatCurrency($employee['per_product_order_quantity_value']) : formatCurrency($employee['per_product_order_quantity_value'])) .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_service_order_quantity'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_service_order_quantity'] != 0 ? formatCurrency($employee['per_service_order_quantity']) : formatCurrency($employee['per_service_order_quantity'])) .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_service_order_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_service_order_quantity_value'] != 0 ? formatCurrency($employee['per_service_order_quantity_value']) : formatCurrency($employee['per_service_order_quantity_value'])) .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_total_order_quantity'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_total_order_quantity'] != 0 ? formatCurrency($employee['per_total_order_quantity']) : formatCurrency($employee['per_total_order_quantity'])) .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_total_order_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_total_order_quantity_value'] != 0 ? formatCurrency($employee['per_total_order_quantity_value']) : formatCurrency($employee['per_total_order_quantity_value'])) .'%</td>';
                            $rows .= '</tr>';
                        }
                    }
                }
            }
        } elseif ($permissions['is_department']) {
            foreach ($data['data'] as $departmentIndex => $department) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: left;" rowspan="3"><b>'. ($departmentIndex + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $department['name']). '</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: left;"><b>KH</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['total_number_employee'] != 0 ? formatCurrency($department['total_number_employee'], 2) : formatCurrency($department['total_number_employee'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['number_employee_new'] != 0 ? formatCurrency($department['number_employee_new'], 2) : formatCurrency($department['number_employee_new'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['total_number_customer'] != 0 ? formatCurrency($department['total_number_customer'], 2) : formatCurrency($department['total_number_customer'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['number_customer_following'] != 0 ? formatCurrency($department['number_customer_following'], 2) : formatCurrency($department['number_customer_following'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['number_customer_common'] != 0 ? formatCurrency($department['number_customer_common'], 2) : formatCurrency($department['number_customer_common'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['number_customer_new'] != 0 ? formatCurrency($department['number_customer_new'], 2) : formatCurrency($department['number_customer_new'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['number_province'] != 0 ? formatCurrency($department['number_province'], 2) : formatCurrency($department['number_province'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['product_order_quantity'] != 0 ? formatCurrency($department['product_order_quantity'], 2) : formatCurrency($department['product_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['product_order_quantity_value'] != 0 ? formatCurrency($department['product_order_quantity_value'], 2) : formatCurrency($department['product_order_quantity_value'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['service_order_quantity'] != 0 ? formatCurrency($department['service_order_quantity'], 2) : formatCurrency($department['service_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['service_order_quantity_value'] != 0 ? formatCurrency($department['service_order_quantity_value'], 2) : formatCurrency($department['service_order_quantity_value'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['total_order_quantity'] != 0 ? formatCurrency($department['total_order_quantity'], 2) : formatCurrency($department['total_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['total_order_quantity_value'] != 0 ? formatCurrency($department['total_order_quantity_value'], 2) : formatCurrency($department['total_order_quantity_value'])) .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: left;"><b>TH</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['e_total_number_employee'] != 0 ? formatCurrency($department['e_total_number_employee'], 2) : formatCurrency($department['e_total_number_employee'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['e_number_employee_new'] != 0 ? formatCurrency($department['e_number_employee_new'], 2) : formatCurrency($department['e_number_employee_new'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['e_total_number_customer'] != 0 ? formatCurrency($department['e_total_number_customer'], 2) : formatCurrency($department['e_total_number_customer'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['e_number_customer_following'] != 0 ? formatCurrency($department['e_number_customer_following'], 2) : formatCurrency($department['e_number_customer_following'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['e_number_customer_common'] != 0 ? formatCurrency($department['e_number_customer_common'], 2) : formatCurrency($department['e_number_customer_common'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['e_number_customer_new'] != 0 ? formatCurrency($department['e_number_customer_new'], 2) : formatCurrency($department['e_number_customer_new'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['e_number_province'] != 0 ? formatCurrency($department['e_number_province'], 2) : formatCurrency($department['e_number_province'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['e_product_order_quantity'] != 0 ? formatCurrency($department['e_product_order_quantity'], 2) : formatCurrency($department['e_product_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['e_product_order_quantity_value'] != 0 ? formatCurrency($department['e_product_order_quantity_value'], 2) : formatCurrency($department['e_product_order_quantity_value'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['e_service_order_quantity'] != 0 ? formatCurrency($department['e_service_order_quantity'], 2) : formatCurrency($department['e_service_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['e_service_order_quantity_value'] != 0 ? formatCurrency($department['e_service_order_quantity_value'], 2) : formatCurrency($department['e_service_order_quantity_value'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['e_total_order_quantity'] != 0 ? formatCurrency($department['e_total_order_quantity'], 2) : formatCurrency($department['e_total_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($department['e_total_order_quantity_value'] != 0 ? formatCurrency($department['e_total_order_quantity_value'], 2) : formatCurrency($department['e_total_order_quantity_value'])) .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: left;"><b>Tỷ lệ HT</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_total_number_employee'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($department['per_total_number_employee'] != 0 ? formatCurrency($department['per_total_number_employee']) : formatCurrency($department['per_total_number_employee'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_number_employee_new'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($department['per_number_employee_new'] != 0 ? formatCurrency($department['per_number_employee_new']) : formatCurrency($department['per_number_employee_new'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_total_number_customer'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($department['per_total_number_customer'] != 0 ? formatCurrency($department['per_total_number_customer']) : formatCurrency($department['per_total_number_customer'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_number_customer_following'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($department['per_number_customer_following'] != 0 ? formatCurrency($department['per_number_customer_following']) : formatCurrency($department['per_number_customer_following'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_number_customer_common'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($department['per_number_customer_common'] != 0 ? formatCurrency($department['per_number_customer_common']) : formatCurrency($department['per_number_customer_common'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_number_customer_new'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($department['per_number_customer_new'] != 0 ? formatCurrency($department['per_number_customer_new']) : formatCurrency($department['per_number_customer_new'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_number_province'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($department['per_number_province'] != 0 ? formatCurrency($department['per_number_province']) : formatCurrency($department['per_number_province'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_product_order_quantity'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($department['per_product_order_quantity'] != 0 ? formatCurrency($department['per_product_order_quantity']) : formatCurrency($department['per_product_order_quantity'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_product_order_quantity_value'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($department['per_product_order_quantity_value'] != 0 ? formatCurrency($department['per_product_order_quantity_value']) : formatCurrency($department['per_product_order_quantity_value'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_service_order_quantity'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($department['per_service_order_quantity'] != 0 ? formatCurrency($department['per_service_order_quantity']) : formatCurrency($department['per_service_order_quantity'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_service_order_quantity_value'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($department['per_service_order_quantity_value'] != 0 ? formatCurrency($department['per_service_order_quantity_value']) : formatCurrency($department['per_service_order_quantity_value'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_total_order_quantity'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($department['per_total_order_quantity'] != 0 ? formatCurrency($department['per_total_order_quantity']) : formatCurrency($department['per_total_order_quantity'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_total_order_quantity_value'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($department['per_total_order_quantity_value'] != 0 ? formatCurrency($department['per_total_order_quantity_value']) : formatCurrency($department['per_total_order_quantity_value'])) .'%</b></td>';
                $rows .= '</tr>';
                if (isset($request->expand) && $request->expand == 'true') {
                    foreach ($department['employee'] as $employeeIndex => $employee) {
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($departmentIndex + 1).'.'. ($employeeIndex + 1) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $employee['fullname'] ).'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">KH</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;">-</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;">-</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['total_number_customer'] != 0 ? formatCurrency($employee['total_number_customer']) : formatCurrency($employee['total_number_customer'])) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['number_customer_following'] != 0 ? formatCurrency($employee['number_customer_following']) : formatCurrency($employee['number_customer_following'])) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['number_customer_common'] != 0 ? formatCurrency($employee['number_customer_common']) : formatCurrency($employee['number_customer_common'])) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['number_customer_new'] != 0 ? formatCurrency($employee['number_customer_new']) : formatCurrency($employee['number_customer_new'])) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['number_province'] != 0 ? formatCurrency($employee['number_province']) : formatCurrency($employee['number_province'])) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['product_order_quantity'] != 0 ? formatCurrency($employee['product_order_quantity']) : formatCurrency($employee['product_order_quantity'])) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['product_order_quantity_value'] != 0 ? formatCurrency($employee['product_order_quantity_value']) : formatCurrency($employee['product_order_quantity_value'])) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['service_order_quantity'] != 0 ? formatCurrency($employee['service_order_quantity']) : formatCurrency($employee['service_order_quantity'])) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['service_order_quantity_value'] != 0 ? formatCurrency($employee['service_order_quantity_value']) : formatCurrency($employee['service_order_quantity_value'])) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['total_order_quantity'] != 0 ? formatCurrency($employee['total_order_quantity']) : formatCurrency($employee['total_order_quantity'])) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['total_order_quantity_value'] != 0 ? formatCurrency($employee['total_order_quantity_value']) : formatCurrency($employee['total_order_quantity_value'])) .'</td>';
                        $rows .= '</tr>';
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">TH</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;">-</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;">-</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_total_number_customer'] != 0 ? formatCurrency($employee['e_total_number_customer']) : formatCurrency($employee['e_total_number_customer'])) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_number_customer_following'] != 0 ? formatCurrency($employee['e_number_customer_following']) : formatCurrency($employee['e_number_customer_following'])) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_number_customer_common'] != 0 ? formatCurrency($employee['e_number_customer_common']) : formatCurrency($employee['e_number_customer_common'])) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_number_customer_new'] != 0 ? formatCurrency($employee['e_number_customer_new']) : formatCurrency($employee['e_number_customer_new'])) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_number_province'] != 0 ? formatCurrency($employee['e_number_province']) : formatCurrency($employee['e_number_province'])) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_product_order_quantity'] != 0 ? formatCurrency($employee['e_product_order_quantity']) : formatCurrency($employee['e_product_order_quantity'])) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_product_order_quantity_value'] != 0 ? formatCurrency($employee['e_product_order_quantity_value']) : formatCurrency($employee['e_product_order_quantity_value'])) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_service_order_quantity'] != 0 ? formatCurrency($employee['e_service_order_quantity']) : formatCurrency($employee['e_service_order_quantity'])) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_service_order_quantity_value'] != 0 ? formatCurrency($employee['e_service_order_quantity_value']) : formatCurrency($employee['e_service_order_quantity_value'])) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_total_order_quantity'] != 0 ? formatCurrency($employee['e_total_order_quantity']) : formatCurrency($employee['e_total_order_quantity'])) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_total_order_quantity_value'] != 0 ? formatCurrency($employee['e_total_order_quantity_value']) : formatCurrency($employee['e_total_order_quantity_value'])) .'</td>';
                        $rows .= '</tr>';
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ HT</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;">-</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;">-</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_total_number_customer'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_total_number_customer'] != 0 ? formatCurrency($employee['per_total_number_customer']) : formatCurrency($employee['per_total_number_customer'])) .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_number_customer_following'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_number_customer_following'] != 0 ? formatCurrency($employee['per_number_customer_following']) : formatCurrency($employee['per_number_customer_following'])) .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_number_customer_common'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_number_customer_common'] != 0 ? formatCurrency($employee['per_number_customer_common']) : formatCurrency($employee['per_number_customer_common'])) .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_number_customer_new'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_number_customer_new'] != 0 ? formatCurrency($employee['per_number_customer_new']) : formatCurrency($employee['per_number_customer_new'])) .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_number_province'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_number_province'] != 0 ? formatCurrency($employee['per_number_province']) : formatCurrency($employee['per_number_province'])) .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_product_order_quantity'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_product_order_quantity'] != 0 ? formatCurrency($employee['per_product_order_quantity']) : formatCurrency($employee['per_product_order_quantity'])) .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_product_order_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_product_order_quantity_value'] != 0 ? formatCurrency($employee['per_product_order_quantity_value']) : formatCurrency($employee['per_product_order_quantity_value'])) .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_service_order_quantity'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_service_order_quantity'] != 0 ? formatCurrency($employee['per_service_order_quantity']) : formatCurrency($employee['per_service_order_quantity'])) .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_service_order_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_service_order_quantity_value'] != 0 ? formatCurrency($employee['per_service_order_quantity_value']) : formatCurrency($employee['per_service_order_quantity_value'])) .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_total_order_quantity'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_total_order_quantity'] != 0 ? formatCurrency($employee['per_total_order_quantity']) : formatCurrency($employee['per_total_order_quantity'])) .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_total_order_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_total_order_quantity_value'] != 0 ? formatCurrency($employee['per_total_order_quantity_value']) : formatCurrency($employee['per_total_order_quantity_value'])) .'%</td>';
                        $rows .= '</tr>';
                    }
                }
            }
        } else {
            foreach ($data['data'] as $employeeIndex => $employee) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($employeeIndex + 1) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $employee['fullname'] ).'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">KH</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;">-</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;">-</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['total_number_customer'] != 0 ? formatCurrency($employee['total_number_customer']) : formatCurrency($employee['total_number_customer'])) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['number_customer_following'] != 0 ? formatCurrency($employee['number_customer_following']) : formatCurrency($employee['number_customer_following'])) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['number_customer_common'] != 0 ? formatCurrency($employee['number_customer_common']) : formatCurrency($employee['number_customer_common'])) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['number_customer_new'] != 0 ? formatCurrency($employee['number_customer_new']) : formatCurrency($employee['number_customer_new'])) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['number_province'] != 0 ? formatCurrency($employee['number_province']) : formatCurrency($employee['number_province'])) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['product_order_quantity'] != 0 ? formatCurrency($employee['product_order_quantity']) : formatCurrency($employee['product_order_quantity'])) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['product_order_quantity_value'] != 0 ? formatCurrency($employee['product_order_quantity_value']) : formatCurrency($employee['product_order_quantity_value'])) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['service_order_quantity'] != 0 ? formatCurrency($employee['service_order_quantity']) : formatCurrency($employee['service_order_quantity'])) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['service_order_quantity_value'] != 0 ? formatCurrency($employee['service_order_quantity_value']) : formatCurrency($employee['service_order_quantity_value'])) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['total_order_quantity'] != 0 ? formatCurrency($employee['total_order_quantity']) : formatCurrency($employee['total_order_quantity'])) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['total_order_quantity_value'] != 0 ? formatCurrency($employee['total_order_quantity_value']) : formatCurrency($employee['total_order_quantity_value'])) .'</td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">TH</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;">-</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;">-</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_total_number_customer'] != 0 ? formatCurrency($employee['e_total_number_customer']) : formatCurrency($employee['e_total_number_customer'])) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_number_customer_following'] != 0 ? formatCurrency($employee['e_number_customer_following']) : formatCurrency($employee['e_number_customer_following'])) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_number_customer_common'] != 0 ? formatCurrency($employee['e_number_customer_common']) : formatCurrency($employee['e_number_customer_common'])) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_number_customer_new'] != 0 ? formatCurrency($employee['e_number_customer_new']) : formatCurrency($employee['e_number_customer_new'])) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_number_province'] != 0 ? formatCurrency($employee['e_number_province']) : formatCurrency($employee['e_number_province'])) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_product_order_quantity'] != 0 ? formatCurrency($employee['e_product_order_quantity']) : formatCurrency($employee['e_product_order_quantity'])) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_product_order_quantity_value'] != 0 ? formatCurrency($employee['e_product_order_quantity_value']) : formatCurrency($employee['e_product_order_quantity_value'])) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_service_order_quantity'] != 0 ? formatCurrency($employee['e_service_order_quantity']) : formatCurrency($employee['e_service_order_quantity'])) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_service_order_quantity_value'] != 0 ? formatCurrency($employee['e_service_order_quantity_value']) : formatCurrency($employee['e_service_order_quantity_value'])) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_total_order_quantity'] != 0 ? formatCurrency($employee['e_total_order_quantity']) : formatCurrency($employee['e_total_order_quantity'])) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_total_order_quantity_value'] != 0 ? formatCurrency($employee['e_total_order_quantity_value']) : formatCurrency($employee['e_total_order_quantity_value'])) .'</td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ HT</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;">-</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;">-</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_total_number_customer'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_total_number_customer'] != 0 ? formatCurrency($employee['per_total_number_customer']) : formatCurrency($employee['per_total_number_customer'])) .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_number_customer_following'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_number_customer_following'] != 0 ? formatCurrency($employee['per_number_customer_following']) : formatCurrency($employee['per_number_customer_following'])) .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_number_customer_common'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_number_customer_common'] != 0 ? formatCurrency($employee['per_number_customer_common']) : formatCurrency($employee['per_number_customer_common'])) .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_number_customer_new'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_number_customer_new'] != 0 ? formatCurrency($employee['per_number_customer_new']) : formatCurrency($employee['per_number_customer_new'])) .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_number_province'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_number_province'] != 0 ? formatCurrency($employee['per_number_province']) : formatCurrency($employee['per_number_province'])) .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_product_order_quantity'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_product_order_quantity'] != 0 ? formatCurrency($employee['per_product_order_quantity']) : formatCurrency($employee['per_product_order_quantity'])) .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_product_order_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_product_order_quantity_value'] != 0 ? formatCurrency($employee['per_product_order_quantity_value']) : formatCurrency($employee['per_product_order_quantity_value'])) .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_service_order_quantity'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_service_order_quantity'] != 0 ? formatCurrency($employee['per_service_order_quantity']) : formatCurrency($employee['per_service_order_quantity'])) .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_service_order_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_service_order_quantity_value'] != 0 ? formatCurrency($employee['per_service_order_quantity_value']) : formatCurrency($employee['per_service_order_quantity_value'])) .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_total_order_quantity'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_total_order_quantity'] != 0 ? formatCurrency($employee['per_total_order_quantity']) : formatCurrency($employee['per_total_order_quantity'])) .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_total_order_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_total_order_quantity_value'] != 0 ? formatCurrency($employee['per_total_order_quantity_value']) : formatCurrency($employee['per_total_order_quantity_value'])) .'%</td>';
                $rows .= '</tr>';
            }
        }

        $title_total = '';
        if ($permissions['is_all_company'] || $permissions['is_company']) {
            $title_total = '<tr>
                <td style="border: 1px solid black; text-align: center" colspan="2" rowspan="3"><b>TỔNG CỘNG</b></td>
                <td style="border: 1px solid black; text-align: left"><b>KH</b></td>
                <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['total_number_employee'] != 0 ? formatCurrency($data['total']['total_number_employee'], 2) : formatCurrency($data['total']['total_number_employee'])) .'</b></td>
                <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['number_employee_new'] != 0 ? formatCurrency($data['total']['number_employee_new'], 2) : formatCurrency($data['total']['number_employee_new'])) .'</b></td>
                <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['total_number_customer'] != 0 ? formatCurrency($data['total']['total_number_customer'], 2) : formatCurrency($data['total']['total_number_customer'])) .'</b></td>
                <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['number_customer_following'] != 0 ? formatCurrency($data['total']['number_customer_following'], 2) : formatCurrency($data['total']['number_customer_following'])) .'</b></td>
                <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['number_customer_common'] != 0 ? formatCurrency($data['total']['number_customer_common'], 2) : formatCurrency($data['total']['number_customer_common'])) .'</b></td>
                <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['number_customer_new'] != 0 ? formatCurrency($data['total']['number_customer_new'], 2) : formatCurrency($data['total']['number_customer_new'])) .'</b></td>
                <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['number_province'] != 0 ? formatCurrency($data['total']['number_province'], 2) : formatCurrency($data['total']['number_province'])) .'</b></td>
                <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['product_order_quantity'] != 0 ? formatCurrency($data['total']['product_order_quantity'], 2) : formatCurrency($data['total']['product_order_quantity'])) .'</b></td>
                <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['product_order_quantity_value'] != 0 ? formatCurrency($data['total']['product_order_quantity_value'], 2) : formatCurrency($data['total']['product_order_quantity_value'])) .'</b></td>
                <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['service_order_quantity'] != 0 ? formatCurrency($data['total']['service_order_quantity'], 2) : formatCurrency($data['total']['service_order_quantity'])) .'</b></td>
                <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['service_order_quantity_value'] != 0 ? formatCurrency($data['total']['service_order_quantity_value'], 2) : formatCurrency($data['total']['service_order_quantity_value'])) .'</b></td>
                <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['total_order_quantity'] != 0 ? formatCurrency($data['total']['total_order_quantity'], 2) : formatCurrency($data['total']['total_order_quantity'])) .'</b></td>
                <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['total_order_quantity_value'] != 0 ? formatCurrency($data['total']['total_order_quantity_value'], 2) : formatCurrency($data['total']['total_order_quantity_value'])) .'</b></td>
            </tr>
            <tr>
                <td style="border: 1px solid black; text-align: left"><b>TH</b></td>
                <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_total_number_employee'] != 0 ? formatCurrency($data['total']['e_total_number_employee'], 2) : formatCurrency($data['total']['e_total_number_employee'])) .'</b></td>
                <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_number_employee_new'] != 0 ? formatCurrency($data['total']['e_number_employee_new'], 2) : formatCurrency($data['total']['e_number_employee_new'])) .'</b></td>
                <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_total_number_customer'] != 0 ? formatCurrency($data['total']['e_total_number_customer'], 2) : formatCurrency($data['total']['e_total_number_customer'])) .'</b></td>
                <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_number_customer_following'] != 0 ? formatCurrency($data['total']['e_number_customer_following'], 2) : formatCurrency($data['total']['e_number_customer_following'])) .'</b></td>
                <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_number_customer_common'] != 0 ? formatCurrency($data['total']['e_number_customer_common'], 2) : formatCurrency($data['total']['e_number_customer_common'])) .'</b></td>
                <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_number_customer_new'] != 0 ? formatCurrency($data['total']['e_number_customer_new'], 2) : formatCurrency($data['total']['e_number_customer_new'])) .'</b></td>
                <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_number_province'] != 0 ? formatCurrency($data['total']['e_number_province'], 2) : formatCurrency($data['total']['e_number_province'])) .'</b></td>
                <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_product_order_quantity'] != 0 ? formatCurrency($data['total']['e_product_order_quantity'], 2) : formatCurrency($data['total']['e_product_order_quantity'])) .'</b></td>
                <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_product_order_quantity_value'] != 0 ? formatCurrency($data['total']['e_product_order_quantity_value'], 2) : formatCurrency($data['total']['e_product_order_quantity_value'])) .'</b></td>
                <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_service_order_quantity'] != 0 ? formatCurrency($data['total']['e_service_order_quantity'], 2) : formatCurrency($data['total']['e_service_order_quantity'])) .'</b></td>
                <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_service_order_quantity_value'] != 0 ? formatCurrency($data['total']['e_service_order_quantity_value'], 2) : formatCurrency($data['total']['e_service_order_quantity_value'])) .'</b></td>
                <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_total_order_quantity'] != 0 ? formatCurrency($data['total']['e_total_order_quantity'], 2) : formatCurrency($data['total']['e_total_order_quantity'])) .'</b></td>
                <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_total_order_quantity_value'] != 0 ? formatCurrency($data['total']['e_total_order_quantity_value'], 2) : formatCurrency($data['total']['e_total_order_quantity_value'])) .'</b></td>
            </tr>
            <tr>
                <td style="border: 1px solid black; text-align: left"><b>Tỷ lệ HT</b></td>
                <td style="border: 1px solid black; text-align: right; '.($data['total']['per_total_number_employee'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_total_number_employee'] != 0 ? formatCurrency($data['total']['per_total_number_employee'], 2) : formatCurrency($data['total']['per_total_number_employee'])) .'%</b></td>
                <td style="border: 1px solid black; text-align: right; '.($data['total']['per_number_employee_new'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_number_employee_new'] != 0 ? formatCurrency($data['total']['per_number_employee_new'], 2) : formatCurrency($data['total']['per_number_employee_new'])) .'%</b></td>
                <td style="border: 1px solid black; text-align: right; '.($data['total']['per_total_number_customer'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_total_number_customer'] != 0 ? formatCurrency($data['total']['per_total_number_customer'], 2) : formatCurrency($data['total']['per_total_number_customer'])) .'%</b></td>
                <td style="border: 1px solid black; text-align: right; '.($data['total']['per_number_customer_following'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_number_customer_following'] != 0 ? formatCurrency($data['total']['per_number_customer_following'], 2) : formatCurrency($data['total']['per_number_customer_following'])) .'%</b></td>
                <td style="border: 1px solid black; text-align: right; '.($data['total']['per_number_customer_common'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_number_customer_common'] != 0 ? formatCurrency($data['total']['per_number_customer_common'], 2) : formatCurrency($data['total']['per_number_customer_common'])) .'%</b></td>
                <td style="border: 1px solid black; text-align: right; '.($data['total']['per_number_customer_new'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_number_customer_new'] != 0 ? formatCurrency($data['total']['per_number_customer_new'], 2) : formatCurrency($data['total']['per_number_customer_new'])) .'%</b></td>
                <td style="border: 1px solid black; text-align: right; '.($data['total']['per_number_province'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_number_province'] != 0 ? formatCurrency($data['total']['per_number_province'], 2) : formatCurrency($data['total']['per_number_province'])) .'%</b></td>
                <td style="border: 1px solid black; text-align: right; '.($data['total']['per_product_order_quantity'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_product_order_quantity'] != 0 ? formatCurrency($data['total']['per_product_order_quantity'], 2) : formatCurrency($data['total']['per_product_order_quantity'])) .'%</b></td>
                <td style="border: 1px solid black; text-align: right; '.($data['total']['per_product_order_quantity_value'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_product_order_quantity_value'] != 0 ? formatCurrency($data['total']['per_product_order_quantity_value'], 2) : formatCurrency($data['total']['per_product_order_quantity_value'])) .'%</b></td>
                <td style="border: 1px solid black; text-align: right; '.($data['total']['per_service_order_quantity'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_service_order_quantity'] != 0 ? formatCurrency($data['total']['per_service_order_quantity'], 2) : formatCurrency($data['total']['per_service_order_quantity'])) .'%</b></td>
                <td style="border: 1px solid black; text-align: right; '.($data['total']['per_service_order_quantity_value'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_service_order_quantity_value'] != 0 ? formatCurrency($data['total']['per_service_order_quantity_value'], 2) : formatCurrency($data['total']['per_service_order_quantity_value'])) .'%</b></td>
                <td style="border: 1px solid black; text-align: right; '.($data['total']['per_total_order_quantity'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_total_order_quantity'] != 0 ? formatCurrency($data['total']['per_total_order_quantity'], 2) : formatCurrency($data['total']['per_total_order_quantity'])) .'%</b></td>
                <td style="border: 1px solid black; text-align: right; '.($data['total']['per_total_order_quantity_value'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_total_order_quantity_value'] != 0 ? formatCurrency($data['total']['per_total_order_quantity_value'], 2) : formatCurrency($data['total']['per_total_order_quantity_value'])) .'%</b></td>
            </tr>';
        }
        $result = '<table style="width: 100%; table-layout: auto; font-size: 14px;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 300px" rowspan="2"><b>Phòng ban/Bộ phận</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>Chỉ tiêu</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>SL nhận sự</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>SL nhân sự mới</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>SL khách hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>KH đang theo dõi</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>KH chung</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>KH mới khai thác</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>SL thị trường</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 190px" colspan="2"><b>Báo giá hàng hóa</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 190px" colspan="2"><b>Báo giá dịch vụ</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 190px" colspan="2"><b>Tổng cộng</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Giá trị</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Giá trị</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Giá trị</b></td>
                </tr>
                '.
                    $title_total
                .'
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public static function printMarketPlanQuotationDetail($data)
    {
        $rows = '';
        foreach ($data['data'] as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: center; word-wrap: break-word;">'. ($index + 1) .'</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: left; word-wrap: break-word;">'. str_replace('&', ' &amp; ', $item['code']). '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: left; word-wrap: break-word;">'. str_replace('&', ' &amp; ', $item['customer_name']). '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: right; word-wrap: break-word;">'. formatCurrency($item['total_after_vat']). '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: left; word-wrap: break-word;">'. str_replace('&', ' &amp; ', $item['employee_name']). '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: right; word-wrap: break-word;">'. $item['approved_time']. '</td>';
            $rows .= '</tr>';
        }
        $result = '<table style="width: 100%; table-layout: auto; font-size: 12px;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 240px"><b>Số báo giá</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 300px"><b>Khách hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Tổng thanh toán</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 150px"><b>Người lập</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Ngày duyệt</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public static function printMarketPlanContractDetail($data)
    {
        $rows = '';
        foreach ($data['data'] as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: center; word-wrap: break-word;">'. ($index + 1) .'</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: left; word-wrap: break-word;">'. str_replace('&', ' &amp; ', $item['code']). '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: left; word-wrap: break-word;">'. str_replace('&', ' &amp; ', $item['customer_name']). '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: right; word-wrap: break-word;">'. formatCurrency($item['revenue_contract']). '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: right; word-wrap: break-word;">'. formatCurrency($item['commission_sale']). '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: left; word-wrap: break-word;">'. str_replace('&', ' &amp; ', $item['employee_name']). '</td>';
            $rows .= '</tr>';
        }
        $result = '<table style="width: 100%; table-layout: auto; font-size: 12px;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 240px"><b>Số hợp đồng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 300px"><b>Khách hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>DS theo HĐ</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 150px"><b>DS tiêu chuẩn</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Người lập</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public static function printMarketPlanSettlementDetail($data)
    {
        $rows = '';
        foreach ($data['data'] as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: center; word-wrap: break-word;">'. ($index + 1) .'</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: left; word-wrap: break-word;">'. str_replace('&', ' &amp; ', $item['sc_code']). '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: left; word-wrap: break-word;">'. str_replace('&', ' &amp; ', $item['contract_code']). '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: left; word-wrap: break-word;">'. str_replace('&', ' &amp; ', $item['customer_name']). '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: right; word-wrap: break-word;">'. formatCurrency($item['commission_sale']). '</td>';
            $rows .= '</tr>';
        }
        $result = '<table style="width: 100%; table-layout: auto; font-size: 12px;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 240px"><b>Số quyết toán</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 240px"><b>Số hợp đồng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 300px"><b>Khách hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 150px"><b>DS tiêu chuẩn</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public static function printMarketPlanProvinceDetail($data)
    {
        $rows = '';
        foreach ($data['data'] as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: center; word-wrap: break-word;">'. ($index + 1) .'</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: left; word-wrap: break-word;">'. str_replace('&', ' &amp; ', $item['name']). '</td>';
            $rows .= '</tr>';
        }
        $result = '<table style="width: 100%; table-layout: auto; font-size: 14px;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 450px"><b>Tỉnh/Thành phố</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public static function printMarketPlanCustomerDetail($data)
    {
        $rows = '';
        foreach ($data['data'] as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: center; word-wrap: break-word;">'. ($index + 1) .'</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: left; word-wrap: break-word;">'. str_replace('&', ' &amp; ', $item['code']). '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: left; word-wrap: break-word;">'. str_replace('&', ' &amp; ', $item['fullname']). '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: left; word-wrap: break-word;">'. str_replace('&', ' &amp; ', $item['customer_type']). '</td>';
            $rows .= '</tr>';
        }
        $result = '<table style="width: 100%; table-layout: auto; font-size: 13px;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Mã khách</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 350px"><b>Tên khách</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 180px"><b>Phân loại khách</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public static function printMarketPlanEmployeeDetail($data)
    {
        $rows = '';
        foreach ($data['data'] as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: center; word-wrap: break-word;">'. ($index + 1) .'</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; text-align: left; word-wrap: break-word;">'. str_replace('&', ' &amp; ', $item['info']['code']) .' - '. str_replace('&', ' &amp; ', $item['info']['fullname']). '</td>';
            $rows .= '</tr>';
        }
        $result = '<table style="width: 100%; table-layout: auto; font-size: 14px;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 450px"><b>Nhân viên</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public static function getProcessMarket($plans, $elements, $condition) {
        $mergedCollection = new Collection();
        // Iterate through the first collection
        foreach ($plans as $item) {
            // Find the corresponding item in the second collection
            $correspondingItem = $elements->first(function ($item1) use ($item, $condition) {
                return $item1[$condition] === $item[$condition];
            });
            if ($correspondingItem) {
                // Merge the items, keeping the keys from both collections
                $mergedItem = collect($item)->merge($correspondingItem);
                $mergedItem = $mergedItem->toArray();
                $number_employee_old = json_decode($mergedItem['number_employee_old_ary'] ?? "[]", true);
                $mergedItem['number_employee_old_ary'] = array_values(array_filter(array_unique($number_employee_old), function($item) {
                    return $item !== null;
                })) ?? [];
                $mergedItem['total_number_employee'] = count($mergedItem['number_employee_old_ary']) ;
                $number_customer_following = json_decode($mergedItem['number_customer_following_ary'], true);
                $number_customer_common = json_decode($mergedItem['number_customer_common_ary'], true);
                $number_customer_new = json_decode($mergedItem['number_customer_new_ary'], true);
                $mergedItem['number_customer_following_ary'] = array_values(array_filter(array_unique($number_customer_following), function($item) {
                    return $item !== null;
                })) ?? [];
                $mergedItem['number_customer_common_ary'] = array_values(array_filter(array_unique($number_customer_common), function($item) {
                    return $item !== null;
                })) ?? [];
                $mergedItem['number_customer_new_ary'] = array_values(array_filter(array_unique($number_customer_new), function($item) {
                    return $item !== null;
                })) ?? [];
                $mergedItem['e_total_number_employee_ary'] = $mergedItem['e_total_number_employee_ary'] ?? [];
                $mergedItem['e_number_employee_new_ary'] = $mergedItem['e_number_employee_new_ary'] ?? [];
                $mergedItem['e_number_customer_ary'] = $mergedItem['e_number_customer_ary'] ?? [];
                $mergedItem['e_number_customer_following_ary'] = $mergedItem['e_number_customer_following_ary'] ?? [];
                $mergedItem['e_number_customer_common_ary'] = $mergedItem['e_number_customer_common_ary'] ?? [];
                $mergedItem['e_number_customer_new_ary'] = $mergedItem['e_number_customer_new_ary'] ?? [];
                $mergedItem['e_product_order_quantity_value'] = $mergedItem['e_product_order_quantity_value'] ?? 0;
                $mergedItem['e_product_order_quantity'] = $mergedItem['e_product_order_quantity'] ?? 0;
                $mergedItem['e_service_order_quantity_value'] = $mergedItem['e_service_order_quantity_value'] ?? 0;
                $mergedItem['e_service_order_quantity'] = $mergedItem['e_service_order_quantity'] ?? 0;
                $mergedItem['e_total_number_employee'] = $mergedItem['e_total_number_employee'];
                $mergedItem['e_total_order_quantity'] = ($mergedItem['e_product_order_quantity'] ?? 0) + ($mergedItem['e_service_order_quantity'] ?? 0);
                $mergedItem['e_total_order_quantity_value'] = ($mergedItem['e_service_order_quantity_value'] ?? 0) + ($mergedItem['e_product_order_quantity_value'] ?? 0);
                $mergedItem['e_number_employee_new'] = $mergedItem['e_number_employee_new'];
                $mergedItem['e_number_customer_following'] = $mergedItem['e_number_customer_following'];
                $mergedItem['e_number_customer_common'] = $mergedItem['e_number_customer_common'];
                $mergedItem['e_number_customer_new'] = $mergedItem['e_number_customer_new'];
                $mergedItem['e_total_number_customer'] = $mergedItem['e_number_customer_following'] + $mergedItem['e_number_customer_common'] + $mergedItem['e_number_customer_new'];
                $mergedItem['e_number_province'] = $mergedItem['e_number_province'];
               $mergedItem['e_number_province_ary'] = $mergedItem['e_number_province_ary'];
               $mergedItem['quotations_id'] = $mergedItem['quotations_id'];
               $mergedItem['wr_id'] = $mergedItem['wr_id'];

                $per_product_order_quantity_value = ((int) $mergedItem['product_order_quantity_value']) ? ($mergedItem['e_product_order_quantity_value'] / $mergedItem['product_order_quantity_value']) * 100 : 0;
                $mergedItem['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
                $per_product_order_quantity = ((int) $mergedItem['product_order_quantity']) ? ($mergedItem['e_product_order_quantity'] / $mergedItem['product_order_quantity']) * 100 : 0;
                $mergedItem['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
                $per_service_order_quantity = ((int) $mergedItem['service_order_quantity']) ? ($mergedItem['e_service_order_quantity'] / $mergedItem['service_order_quantity']) * 100 : 0;
                $mergedItem['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
                $per_service_order_quantity_value = ((int) $mergedItem['service_order_quantity_value']) ? ($mergedItem['e_service_order_quantity_value'] / $mergedItem['service_order_quantity_value']) * 100 : 0;
                $mergedItem['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
                $per_total_order_quantity = ((int) $mergedItem['total_order_quantity']) ? ($mergedItem['e_total_order_quantity'] / $mergedItem['total_order_quantity']) * 100 : 0;
                $mergedItem['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
                $per_total_order_quantity_value = ((int) $mergedItem['total_order_quantity_value']) ? ($mergedItem['e_total_order_quantity_value'] / $mergedItem['total_order_quantity_value']) * 100 : 0;
                $mergedItem['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);
                $per_number_employee_new = ((int) $mergedItem['number_employee_new']) ? ($mergedItem['e_number_employee_new'] / $mergedItem['number_employee_new']) * 100 : 0;
                $mergedItem['per_number_employee_new'] = $per_number_employee_new == (int) $per_number_employee_new ? sprintf('%d', $per_number_employee_new) : sprintf('%.2f', $per_number_employee_new);
                $per_total_number_employee = ((int) $mergedItem['total_number_employee']) ? ($mergedItem['e_total_number_employee'] / $mergedItem['total_number_employee']) * 100 : 0;
                $mergedItem['per_total_number_employee'] = $per_total_number_employee == (int) $per_total_number_employee ? sprintf('%d', $per_total_number_employee) : sprintf('%.2f', $per_total_number_employee);
                $per_number_customer_following = ((int) $mergedItem['number_customer_following']) ? ($mergedItem['e_number_customer_following'] / $mergedItem['number_customer_following']) * 100 : 0;
                $mergedItem['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);
                $per_number_customer_common = ((int) $mergedItem['number_customer_common']) ? ($mergedItem['e_number_customer_common'] / $mergedItem['number_customer_common']) * 100 : 0;
                $mergedItem['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);
                $per_number_customer_new = ((int) $mergedItem['number_customer_new']) ? ($mergedItem['e_number_customer_new'] / $mergedItem['number_customer_new']) * 100 : 0;
                $mergedItem['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);
                $per_total_number_customer = ((int) $mergedItem['total_number_customer']) ? ($mergedItem['e_total_number_customer'] / $mergedItem['total_number_customer']) * 100 : 0;
                $mergedItem['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);
                $per_number_province = ((int) $mergedItem['number_province']) ? ($mergedItem['e_number_province'] / $mergedItem['number_province']) * 100 : 0;
                $mergedItem['per_number_province'] = $per_number_province == (int) $per_number_province ? sprintf('%d', $per_number_province) : sprintf('%.2f', $per_number_province);
            } else {
                $item['e_number_customer_ary'] = [];
                $item['e_number_customer_following_ary'] = [];
                $item['e_number_customer_common_ary'] = [];
                $item['e_number_customer_new_ary'] = [];
                $item['e_product_order_quantity_value'] = 0;
                $item['e_product_order_quantity'] = 0;
                $item['e_service_order_quantity_value'] = 0;
                $item['e_service_order_quantity'] = 0;
                $item['e_total_number_employee'] = 0;
                $item['e_number_employee_new'] = 0;
                $item['e_number_customer_following'] = 0;
                $item['e_number_customer_common'] = 0;
                $item['e_number_customer_new'] = 0;
                $item['e_number_province'] = 0;
                $item['e_total_number_customer'] = 0;
                $item['e_total_order_quantity'] = 0;
                $item['e_total_order_quantity_value'] = 0;
                $item['e_number_province_ary'] = [];
                $item['quotations_id'] = [];
                $item['wr_id'] = [];
                $item['e_number_employee_new_ary'] = [];
                $item['e_total_number_employee_ary'] = [];
                $item['number_employee_old_ary'] = [];
                $item['number_customer_following_ary'] = [];
                $item['number_customer_common_ary'] = [];
                $item['number_customer_new_ary'] = [];
                $per_product_order_quantity_value = ((int) $item['product_order_quantity_value']) ? ($item['e_product_order_quantity_value'] / $item['product_order_quantity_value']) * 100 : 0;
                $item['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
                $per_product_order_quantity = ((int) $item['product_order_quantity']) ? ($item['e_product_order_quantity'] / $item['product_order_quantity']) * 100 : 0;
                $item['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
                $per_service_order_quantity = ((int) $item['service_order_quantity']) ? ($item['e_service_order_quantity'] / $item['service_order_quantity']) * 100 : 0;
                $item['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
                $per_service_order_quantity_value = ((int) $item['service_order_quantity_value']) ? ($item['e_service_order_quantity_value'] / $item['service_order_quantity_value']) * 100 : 0;
                $item['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
                $per_total_order_quantity = ((int) $item['total_order_quantity']) ? ($item['e_total_order_quantity'] / $item['total_order_quantity']) * 100 : 0;
                $item['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
                $per_total_order_quantity_value = ((int) $item['total_order_quantity_value']) ? ($item['e_total_order_quantity_value'] / $item['total_order_quantity_value']) * 100 : 0;
                $item['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);
                $per_number_employee_new = ((int) $item['number_employee_new']) ? ($item['e_number_employee_new'] / $item['number_employee_new']) * 100 : 0;
                $item['per_number_employee_new'] = $per_number_employee_new == (int) $per_number_employee_new ? sprintf('%d', $per_number_employee_new) : sprintf('%.2f', $per_number_employee_new);
                $per_total_number_employee = ((int) $item['total_number_employee']) ? ($item['e_total_number_employee'] / $item['total_number_employee']) * 100 : 0;
                $item['per_total_number_employee'] = $per_total_number_employee == (int) $per_total_number_employee ? sprintf('%d', $per_total_number_employee) : sprintf('%.2f', $per_total_number_employee);
                $per_number_customer_following = ((int) $item['number_customer_following']) ? ($item['e_number_customer_following'] / $item['number_customer_following']) * 100 : 0;
                $item['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);
                $per_number_customer_common = ((int) $item['number_customer_common']) ? ($item['e_number_customer_common'] / $item['number_customer_common']) * 100 : 0;
                $item['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);
                $per_number_customer_new = ((int) $item['number_customer_new']) ? ($item['e_number_customer_new'] / $item['number_customer_new']) * 100 : 0;
                $item['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);
                $per_total_number_customer = ((int) $item['total_number_customer']) ? ($item['e_total_number_customer'] / $item['total_number_customer']) * 100 : 0;
                $item['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);
                $per_number_province = ((int) $item['number_province']) ? ($item['e_number_province'] / $item['number_province']) * 100 : 0;
                $item['per_number_province'] = $per_number_province == (int) $per_number_province ? sprintf('%d', $per_number_province) : sprintf('%.2f', $per_number_province);
                // If no corresponding item is found, use the item from the first collection
                $mergedItem = $item;
            }
            // Add the merged item to the merged collection
            $mergedCollection->push(collect($mergedItem));
        }

        $filteredCollection = $elements->filter(function ($item) use ($plans, $condition) {
            $departmentId = $item[$condition];
            return !$plans->contains($condition, $departmentId);
        });

         // Danh sách không có trong kế hoạch
         foreach ($filteredCollection as $item) {
            if ($item) {
                $item['number_customer_following_ary'] =  [];
                $item['number_customer_common_ary'] = [];
                $item['number_customer_new_ary'] = [];
                $item['total_number_employee'] = 0;
                $item['number_employee_new'] = 0;
                $item['product_order_quantity'] = 0;
                $item['product_order_quantity_value'] = 0;
                $item['service_order_quantity'] = 0;
                $item['service_order_quantity_value'] = 0;
                $item['total_order_quantity'] = 0;
                $item['total_order_quantity_value'] = 0;
                $item['number_province'] = 0;
                $item['number_customer_common'] = 0;
                $item['number_customer_new'] = 0;
                $item['number_customer_following'] = 0;
                $item['total_number_customer'] = 0;
                $item['e_total_number_customer'] = 0;
                $item['e_total_order_quantity'] = ($item['e_product_order_quantity'] ?? 0) + ($item['e_service_order_quantity'] ?? 0);
                $item['e_total_order_quantity_value'] = ($item['e_service_order_quantity_value'] ?? 0) + ($item['e_product_order_quantity_value'] ?? 0);
                // Merge the items, keeping the keys from both collections
                $per_product_order_quantity_value = ((int) $item['product_order_quantity_value']) ? ($item['e_product_order_quantity_value'] / $item['product_order_quantity_value']) * 100 : 0;
                $item['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
                $per_product_order_quantity = ((int) $item['product_order_quantity']) ? ($item['e_product_order_quantity'] / $item['product_order_quantity']) * 100 : 0;
                $item['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
                $per_service_order_quantity = ((int) $item['service_order_quantity']) ? ($item['e_service_order_quantity'] / $item['service_order_quantity']) * 100 : 0;
                $item['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
                $per_service_order_quantity_value = ((int) $item['service_order_quantity_value']) ? ($item['e_service_order_quantity_value'] / $item['service_order_quantity_value']) * 100 : 0;
                $item['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
                $per_total_order_quantity = ((int) $item['total_order_quantity']) ? ($item['e_total_order_quantity'] / $item['total_order_quantity']) * 100 : 0;
                $item['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
                $per_total_order_quantity_value = ((int) $item['total_order_quantity_value']) ? ($item['e_total_order_quantity_value'] / $item['total_order_quantity_value']) * 100 : 0;
                $item['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);
                $per_number_employee_new = ((int) $item['number_employee_new']) ? ($item['e_number_employee_new'] / $item['number_employee_new']) * 100 : 0;
                $item['per_number_employee_new'] = $per_number_employee_new == (int) $per_number_employee_new ? sprintf('%d', $per_number_employee_new) : sprintf('%.2f', $per_number_employee_new);
                $per_total_number_employee = ((int) $item['total_number_employee']) ? ($item['e_total_number_employee'] / $item['total_number_employee']) * 100 : 0;
                $item['per_total_number_employee'] = $per_total_number_employee == (int) $per_total_number_employee ? sprintf('%d', $per_total_number_employee) : sprintf('%.2f', $per_total_number_employee);
                $per_number_customer_following = ((int) $item['number_customer_following']) ? ($item['e_number_customer_following'] / $item['number_customer_following']) * 100 : 0;
                $item['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);
                $per_number_customer_common = ((int) $item['number_customer_common']) ? ($item['e_number_customer_common'] / $item['number_customer_common']) * 100 : 0;
                $item['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);
                $per_number_customer_new = ((int) $item['number_customer_new']) ? ($item['e_number_customer_new'] / $item['number_customer_new']) * 100 : 0;
                $item['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);
                $per_total_number_customer = ((int) $item['total_number_customer']) ? ($item['e_total_number_customer'] / $item['total_number_customer']) * 100 : 0;
                $item['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);
                $per_number_province = ((int) $item['number_province']) ? ($item['e_number_province'] / $item['number_province']) * 100 : 0;
                $item['per_number_province'] = $per_number_province == (int) $per_number_province ? sprintf('%d', $per_number_province) : sprintf('%.2f', $per_number_province);
                $mergedItem = $item;
                // Add the merged item to the merged collection
                $mergedCollection->push($mergedItem);
            }
        }
        return $mergedCollection;
    }

    public static function getProcessMarketParent($elmp, $result) {
        if ($elmp->count() > 0) {
            $co = $elmp->first();
            $result['e_number_customer_ary'] = $co['e_number_customer_ary'] ?? [];
            $result['e_number_customer_following_ary'] = $co['e_number_customer_following_ary'] ?? [];
            $result['e_number_customer_common_ary'] = $co['e_number_customer_common_ary'] ?? [];
            $result['e_number_customer_new_ary'] = $co['e_number_customer_new_ary'] ?? [];
            $result['e_total_number_employee_ary'] = $co['e_total_number_employee_ary'] ?? [];
            $number_employee_old = json_decode($result['number_employee_old_ary'] ?? '', true) ?? [];
            if ($number_employee_old) {
                $result['number_employee_old_ary'] = array_values(array_filter(array_unique($number_employee_old), function($item) {
                    return $item !== null;
                })) ?? [];
            } else {
                $result['number_employee_old_ary'] = [];
            }

            $result['total_number_employee'] = count($result['number_employee_old_ary'] ?? []) ;
            $number_customer_following = json_decode($result['number_customer_following_ary'] ?? '', true) ?? [];
            $number_customer_common = json_decode($result['number_customer_common_ary'] ?? '', true) ?? [];
            $number_customer_new = json_decode($result['number_customer_new_ary'] ?? '', true) ?? '';
            $result['number_customer_following_ary'] = array_values(array_filter(array_unique($number_customer_following), function($item) {
                return $item !== null;
            })) ?? [];
            $result['number_customer_common_ary'] = array_values(array_filter(array_unique($number_customer_common), function($item) {
                return $item !== null;
            })) ?? [];
            $result['number_customer_new_ary'] = array_values(array_filter(array_unique($number_customer_new), function($item) {
                return $item !== null;
            })) ?? [];

            $result['e_product_order_quantity_value'] = $co['e_product_order_quantity_value'] ?? 0;
            $result['e_product_order_quantity'] = $co['e_product_order_quantity'] ?? 0;
            $result['e_service_order_quantity_value'] = $co['e_service_order_quantity_value'] ?? 0;
            $result['e_service_order_quantity'] = $co['e_service_order_quantity'] ?? 0;
            $result['e_total_number_employee'] = $co['e_total_number_employee'];
            $result['e_total_order_quantity'] = ($co['e_product_order_quantity'] ?? 0) + ($co['e_service_order_quantity'] ?? 0);
            $result['e_total_order_quantity_value'] = ($co['e_service_order_quantity_value'] ?? 0) + ($co['e_product_order_quantity_value'] ?? 0);
            $result['e_number_employee_new'] = $co['e_number_employee_new'];
            $result['e_number_customer_following'] = $co['e_number_customer_following'];
            $result['e_number_customer_common'] = $co['e_number_customer_common'];
            $result['e_number_customer_new'] = $co['e_number_customer_new'];
            $result['e_total_number_customer'] = $co['e_number_customer_following'] + $co['e_number_customer_common'] + $co['e_number_customer_new'];
            $result['e_number_province'] = $co['e_number_province'];
            $result['e_number_province_ary'] = $co['e_number_province_ary'];
            $result['quotations_id'] = $co['quotations_id'];
            $result['wr_id'] = $co['wr_id'];
            $per_product_order_quantity_value = ((int) $result['product_order_quantity_value']) ? ($result['e_product_order_quantity_value'] / $result['product_order_quantity_value']) * 100 : 0;
            $result['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
            $per_product_order_quantity = ((int) $result['product_order_quantity']) ? ($result['e_product_order_quantity'] / $result['product_order_quantity']) * 100 : 0;
            $result['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
            $per_service_order_quantity = ((int) $result['service_order_quantity']) ? ($result['e_service_order_quantity'] / $result['service_order_quantity']) * 100 : 0;
            $result['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
            $per_service_order_quantity_value = ((int) $result['service_order_quantity_value']) ? ($result['e_service_order_quantity_value'] / $result['service_order_quantity_value']) * 100 : 0;
            $result['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
            $per_total_order_quantity = ((int) $result['total_order_quantity']) ? ($result['e_total_order_quantity'] / $result['total_order_quantity']) * 100 : 0;
            $result['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
            $per_total_order_quantity_value = ((int) $result['total_order_quantity_value']) ? ($result['e_total_order_quantity_value'] / $result['total_order_quantity_value']) * 100 : 0;
            $result['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);
            $per_number_employee_new = ((int) $result['number_employee_new']) ? ($result['e_number_employee_new'] / $result['number_employee_new']) * 100 : 0;
            $result['per_number_employee_new'] = $per_number_employee_new == (int) $per_number_employee_new ? sprintf('%d', $per_number_employee_new) : sprintf('%.2f', $per_number_employee_new);
            $per_total_number_employee = ((int) $result['total_number_employee']) ? ($result['e_total_number_employee'] / $result['total_number_employee']) * 100 : 0;
            $result['per_total_number_employee'] = $per_total_number_employee == (int) $per_total_number_employee ? sprintf('%d', $per_total_number_employee) : sprintf('%.2f', $per_total_number_employee);
            $per_number_customer_following = ((int) $result['number_customer_following']) ? ($result['e_number_customer_following'] / $result['number_customer_following']) * 100 : 0;
            $result['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);
            $per_number_customer_common = ((int) $result['number_customer_common']) ? ($result['e_number_customer_common'] / $result['number_customer_common']) * 100 : 0;
            $result['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);
            $per_number_customer_new = ((int) $result['number_customer_new']) ? ($result['e_number_customer_new'] / $result['number_customer_new']) * 100 : 0;
            $result['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);
            $per_total_number_customer = ((int) $result['total_number_customer']) ? ($result['e_total_number_customer'] / $result['total_number_customer']) * 100 : 0;
            $result['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);
            $per_number_province = ((int) $result['number_province']) ? ($result['e_number_province'] / $result['number_province']) * 100 : 0;
            $result['per_number_province'] = $per_number_province == (int) $per_number_province ? sprintf('%d', $per_number_province) : sprintf('%.2f', $per_number_province);
        } else {
            $result['e_number_customer_ary'] = [];
            $result['e_number_customer_following_ary'] = [];
            $result['e_number_customer_common_ary'] = [];
            $result['e_number_customer_new_ary'] = [];
            $result['e_product_order_quantity_value'] = 0;
            $result['e_product_order_quantity'] = 0;
            $result['e_service_order_quantity_value'] = 0;
            $result['e_service_order_quantity'] = 0;
            $result['e_total_number_employee'] = 0;
            $result['e_number_employee_new'] = 0;
            $result['e_number_customer_following'] = 0;
            $result['e_number_customer_common'] = 0;
            $result['e_number_customer_new'] = 0;
            $result['e_number_province'] = 0;
            $result['e_total_number_customer'] = 0;
            $result['e_total_order_quantity'] = 0;
            $result['e_total_order_quantity_value'] = 0;
            $result['quotations_id'] = [];
            $result['wr_id'] = [];
            $result['e_total_number_employee_ary'] = [];
            $result['e_number_employee_new_ary'] = [];
            $result['e_number_province_ary'] = [];
            $result['number_employee_old_ary'] = [];
            $result['number_customer_following_ary'] = [];
            $result['number_customer_common_ary'] = [];
            $result['number_customer_new_ary'] = [];
            $per_product_order_quantity_value = ((int) $result['product_order_quantity_value']) ? ($result['e_product_order_quantity_value'] / $result['product_order_quantity_value']) * 100 : 0;
            $result['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
            $per_product_order_quantity = ((int) $result['product_order_quantity']) ? ($result['e_product_order_quantity'] / $result['product_order_quantity']) * 100 : 0;
            $result['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
            $per_service_order_quantity = ((int) $result['service_order_quantity']) ? ($result['e_service_order_quantity'] / $result['service_order_quantity']) * 100 : 0;
            $result['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
            $per_service_order_quantity_value = ((int) $result['service_order_quantity_value']) ? ($result['e_service_order_quantity_value'] / $result['service_order_quantity_value']) * 100 : 0;
            $result['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
            $per_total_order_quantity = (int) ($result['total_order_quantity']) ? ($result['e_total_order_quantity'] / $result['total_order_quantity']) * 100 : 0;
            $result['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
            $per_total_order_quantity_value = ((int) $result['total_order_quantity_value']) ? ($result['e_total_order_quantity_value'] / $result['total_order_quantity_value']) * 100 : 0;
            $result['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);
            $per_number_employee_new = ((int) $result['number_employee_new']) ? ($result['e_number_employee_new'] / $result['number_employee_new']) * 100 : 0;
            $result['per_number_employee_new'] = $per_number_employee_new == (int) $per_number_employee_new ? sprintf('%d', $per_number_employee_new) : sprintf('%.2f', $per_number_employee_new);
            $per_total_number_employee = ((int) $result['total_number_employee']) ? ($result['e_total_number_employee'] / $result['total_number_employee']) * 100 : 0;
            $result['per_total_number_employee'] = $per_total_number_employee == (int) $per_total_number_employee ? sprintf('%d', $per_total_number_employee) : sprintf('%.2f', $per_total_number_employee);
            $per_number_customer_following = ((int) $result['number_customer_following']) ? ($result['e_number_customer_following'] / $result['number_customer_following']) * 100 : 0;
            $result['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);
            $per_number_customer_common = ((int) $result['number_customer_common']) ? ($result['e_number_customer_common'] / $result['number_customer_common']) * 100 : 0;
            $result['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);
            $per_number_customer_new = ((int) $result['number_customer_new']) ? ($result['e_number_customer_new'] / $result['number_customer_new']) * 100 : 0;
            $result['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);
            $per_total_number_customer = ((int) $result['total_number_customer']) ? ($result['e_total_number_customer'] / $result['total_number_customer']) * 100 : 0;
            $result['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);
            $per_number_province = ((int) $result['number_province']) ? ($result['e_number_province'] / $result['number_province']) * 100 : 0;
            $result['per_number_province'] = $per_number_province == (int) $per_number_province ? sprintf('%d', $per_number_province) : sprintf('%.2f', $per_number_province);
        }
        return $result;
    }
}
