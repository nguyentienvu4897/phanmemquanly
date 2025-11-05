<?php

namespace App\Services\Reports;

use App\Model\Common\Province;
use App\Model\Customers\WrServiceQuotation;
use App\Model\Plan\Market\MarketCompanyPlan;
use App\Model\Plan\Market\MarketDepartmentPlan;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use PhpParser\ErrorHandler\Collecting;

class PlanProvinceMonthReportService
{

    public static function getPlanProvinceMonthReportSearchData($request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        // Get Market Plan
        $marketPlanProvince = self::getMarketPlanProvince($request, $permissions);
        $marketPlanMonth = self::getMarketPlanProvinceMonth($request, $permissions);
        $marketPlanCompany = self::getMarketPlanProvinceCompany($request, $permissions);
        $marketPlanDepartment = self::getMarketPlanProvinceDepartment($request, $permissions);
        $marketPlanEmpl = self::getMarketPlanProvinceEmployee($request, $permissions);
        $employee = new Collection();
        $approveTime =  (count($marketPlanCompany) > 0) ? $marketPlanCompany[0]['approved_time'] : Carbon::now()->startOfYear()->format('Y-m-d');
        self::getMarketEmplementProvinceEmployee($employee, $request, $permissions, $approveTime);
        $result = self::getDataFollowGroup($employee, true, true, true);
        $departmentData =  array_values($result['departmentData']);
        $monthData =  array_values($result['monthData']);
        $provinceData =  array_values($result['provinceData']);
        $datas = static::getProcessMarket($marketPlanProvince, $provinceData, 'province_id');
        $datas = array_map(function ($province) use ($marketPlanMonth, $marketPlanDepartment, $marketPlanEmpl, $monthData, $departmentData, $employee) {
            // Chuyển mảng thành mảng thuần
            $month_array = $marketPlanMonth->toArray();
            // Lọc theo month
            $el_plan = array_filter($month_array, function ($item) use ($province) {
                return $item['province_id'] === $province['province_id'];
            });
            $el_plan = array_values($el_plan);
            $el_elmt = array_filter($monthData, function ($item) use ($province) {
                return $item['province_id'] === $province['province_id'];
            });
            $el_elmt = array_values($el_elmt);
            $month_after = static::getProcessMarket($el_plan, $el_elmt, 'month');
            $province['month'] = $month_after;
            // Tiến hành xử lý với mảng 'nhân viên'
            $province['month'] = array_map(function ($month) use ($marketPlanDepartment, $marketPlanEmpl, $departmentData, $employee) {
                // Chuyển mảng salesPlanCustomerGroupCustomer thành mảng thuần
                $department_ary = $marketPlanDepartment->toArray();
                // Lọc theo month
                $el_plan = array_filter($department_ary, function ($item) use ($month) {
                    return $item['province_id'] === $month['province_id'] &&
                    $item['month'] === $month['month'];
                });
                $el_plan = array_values($el_plan);
                $el_elmt = array_filter($departmentData, function ($item) use ($month) {
                    return $item['province_id'] === $month['province_id'] &&
                        $item['month'] === $month['month'];
                });
                $el_elmt = array_values($el_elmt);
                $department_after_ary = static::getProcessMarket($el_plan, $el_elmt, 'department_id');
                $month['department'] = $department_after_ary;
                $month['department'] = array_map(function ($de) use ($marketPlanEmpl, $employee) {
                    $employee_arys = $marketPlanEmpl->toArray();
                    $employee = $employee->toArray();
        
                   // Lọc theo month và department_id
                   $el_plan = array_filter($employee_arys, function ($item) use ($de) {
                        return  $item['province_id'] === $de['province_id'] && 
                            $item['month'] === $de['month'] &&
                            $item['department_id'] === $de['department_id'];
                    });
                    $el_plan = array_values($el_plan);
                    $el_elmt = array_filter($employee, function ($item) use ($de) {
                        return $item['province_id'] === $de['province_id'] &&
                            $item['month'] === $de['month'] &&
                            $item['department_id'] === $de['department_id'];
                    });
                    $el_elmt = array_values($el_elmt);
        
                    $eml_after_ary = static::getProcessMarket($el_plan, $el_elmt, 'created_by');
                    $de['employee'] = $eml_after_ary;
                    return $de;
                }, $month['department']);
                return $month;
        
            }, $province['month']);
        
            return $province;
        }, $datas);

        return $datas;
    }

    public static function getPlanProvincePermissionMonthReportSearchData($request)
    {
        $datas = self::getPlanProvinceMonthReportSearchData($request);
        foreach ($datas as &$prov) {
            foreach ($prov['month'] as &$month) {
                if (!empty($month['department'])) {
                    $department = reset($month['department']);
                    $employee = $department['employee'] ?? null;
                    unset($month['department']);
                    $month['employee'] = $employee;
                }
            }
        }
        unset($prov);
        unset($month);
        return $datas;
    }

    public static function getPlanEmployeeProvincePermissionReportSearchData($request)
    {
        $datas = self::getPlanProvinceMonthReportSearchData($request);
        foreach ($datas as &$prov) {
            foreach ($prov['month'] as &$month) {
                if (!empty($month['department'])) {
                    $department = reset($month['department']);
                    $employee = $department['employee'] ?? null;
                    unset($month['department']);
                    $month['employee'] = $employee;
                }
            }
        }
        unset($prov);
        unset($month);
        return $datas;
        return $datas;
    }

    public static function getMarketEmplementProvince(&$province, $request, $permissions, $company_id)
    {
        // Firm quotations
        $firm_quotations = FirmQuotation::fromSub(function ($query) use ($request, $permissions, $company_id) {
            $query->from('firm_quotations as f')
                ->select(
                    'c.province_id',
                    DB::raw('JSON_ARRAYAGG(f.id) as quotations_id'),
                    DB::raw('SUM(f.total_after_vat) as e_product_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_product_order_quantity'),
                )
                ->join('customers as c', 'f.customer_id', '=', 'c.id')
                ->where(function($q)     {
                    $q->where('f.status', FirmQuotation::DA_DUYET)
                        ->orWhere('f.status', FirmQuotation::DA_LAP_HD)
                        ->orWhere('f.status', FirmQuotation::KHONG_HIEU_LUC);
                })
                ->whereIn('f.company_id', $company_id);
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy(['c.province_id']);
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();

        foreach ($firm_quotations as $item) {
            $quotations_id = json_decode($item['quotations_id'], true);
            $item['quotations_id'] = $quotations_id;
            $item['wr_id'] = [];
            $item['e_service_order_quantity_value'] = 0;
            $item['e_service_order_quantity'] = 0;
            $province->push(collect($item));
        }

        $wr_quotations = WrServiceQuotation::fromSub(function ($query) use ($request, $permissions, $company_id) {
            $query->from('wr_service_quotations as f')
                ->select(
                    'c.province_id',
                    DB::raw('JSON_ARRAYAGG(f.id) as wr_id'),
                    DB::raw('SUM(f.total_after_vat) as e_service_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_service_order_quantity'),
                )
                ->leftJoin('customers as c', 'f.customer_id', '=', 'c.id')
                ->where(function($q) {
                    $q->where('f.status', WrServiceQuotation::STATUS_QUOTATION_APPROVED)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_HAS_CONTRACT)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_INVALID);
                })
                ->whereIn('f.company_id', $company_id);
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy('c.province_id');
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();
        foreach ($wr_quotations as $item) {
            // check type
            $wr_id = json_decode($item['wr_id'], true);
            $item['wr_id'] = $wr_id ?? [];
            self::pushDatasProvince($province, $item);
        }
        return;
    }

    public static function getMarketEmplementProvinceMonth(&$month, $request, $permissions, $company_id)
    {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        // Firm quotations
        $firm_quotations = FirmQuotation::fromSub(function ($query) use ($request, $permissions, $company_id) {
            $query->from('firm_quotations as f')
                ->select(
                    'c.province_id',
                    'f.approved_time',
                    DB::raw('JSON_ARRAYAGG(f.id) as quotations_id'),
                    DB::raw('YEAR(f.approved_time) AS year'),
                    DB::raw('MONTH(f.approved_time) AS month'),
                    DB::raw('COUNT(f.id) as e_product_order_quantity'),
                    DB::raw('SUM(f.total_after_vat) as e_product_order_quantity_value'),
                )
                ->join('customers as c', 'f.customer_id', '=', 'c.id')
                ->where(function($q)     {
                    $q->where('f.status', FirmQuotation::DA_DUYET)
                        ->orWhere('f.status', FirmQuotation::DA_LAP_HD)
                        ->orWhere('f.status', FirmQuotation::KHONG_HIEU_LUC);
                })
                ->whereNotNull('f.approved_time')
                ->whereIn('f.company_id', $company_id);
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy([
                'year',
                'month',
                'c.province_id',
            ]);
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();
        foreach ($firm_quotations as $item) {
            $quotations_id = json_decode($item['quotations_id'], true);
            $item['quotations_id'] = $quotations_id;
            $item['wr_id'] = [];
            $item['e_service_order_quantity_value'] = 0;
            $item['e_service_order_quantity'] = 0;
            $month->push(collect($item));
        }

        $wr_quotations = WrServiceQuotation::fromSub(function ($query) use ($request, $permissions, $company_id) {
            $query->from('wr_service_quotations as f')
                ->select(
                    'c.province_id',
                    'f.approved_time',
                    DB::raw('JSON_ARRAYAGG(f.id) as wr_id'),
                    DB::raw('YEAR(f.approved_time) AS year'),
                    DB::raw('MONTH(f.approved_time) AS month'),
                    DB::raw('SUM(f.total_after_vat) as e_service_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_service_order_quantity')
                )
                ->leftJoin('customers as c', 'f.customer_id', '=', 'c.id')
                ->where(function($q) {
                    $q->where('f.status', WrServiceQuotation::STATUS_QUOTATION_APPROVED)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_HAS_CONTRACT)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_INVALID);
                })
                ->whereNotNull('f.approved_time')
                ->whereIn('f.company_id', $company_id);
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy([
                'year',
                'month',
                'c.province_id',
            ]);
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();
        foreach ($wr_quotations as $item) {
            // check type
            $wr_id = json_decode($item['wr_id'], true);
            $item['wr_id'] = $wr_id ?? [];
            self::pushDatasMonth($month, $item);
        }
        return;
    }

    public static function getMarketEmplementProvinceCompany(&$company, $request, $permissions, $company_id, $approved_time)
    {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        // Firm quotations
        $firm_quotations = FirmQuotation::fromSub(function ($query) use ($request, $permissions, $approved_time, $company_id) {
            $query->from('firm_quotations as f')
                ->select(
                    'f.company_id',
                    'c.province_id',
                    'f.approved_time',
                    DB::raw('JSON_ARRAYAGG(f.id) as quotations_id'),
                    DB::raw('YEAR(f.approved_time) AS year'),
                    DB::raw('MONTH(f.approved_time) AS month'),
                    DB::raw('SUM(f.total_after_vat) as e_product_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_product_order_quantity'),

                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND f.approved_time < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_following'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND f.approved_time > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_common'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_new')
                )
                ->join('customers as c', 'f.customer_id', '=', 'c.id')
                ->where(function($q)     {
                    $q->where('f.status', FirmQuotation::DA_DUYET)
                        ->orWhere('f.status', FirmQuotation::DA_LAP_HD)
                        ->orWhere('f.status', FirmQuotation::KHONG_HIEU_LUC);
                })
                ->where('f.company_id', $company_id)
                ->whereNotNull('f.approved_time');
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy([
                'year',
                'month',
                'f.company_id',
                'c.province_id',
            ]);
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();

        foreach ($firm_quotations as $item) {
            $quotations_id = json_decode($item['quotations_id'], true);
            $item['quotations_id'] = $quotations_id;
            $item['wr_id'] = [];
            $e_number_customer_following = json_decode($item['e_number_customer_following'], true);
            $e_number_customer_common = json_decode($item['e_number_customer_common'], true);
            $e_number_customer_new = json_decode($item['e_number_customer_new'], true);
            unset($item['e_number_customer_following']);
            unset($item['e_number_customer_common']);
            unset($item['e_number_customer_new']);
            $item['e_number_customer_following_ary'] = array_values(array_filter(array_unique($e_number_customer_following), function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_following'] = count($item['e_number_customer_following_ary']);
            $item['e_number_customer_common_ary'] = array_values(array_filter(array_unique($e_number_customer_common), function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_common'] = count($item['e_number_customer_common_ary']);
            $item['e_number_customer_new_ary'] = array_values(array_filter(array_unique($e_number_customer_new),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_new'] = count($item['e_number_customer_new_ary']);
            $item['e_service_order_quantity_value'] = 0;
            $item['e_service_order_quantity'] = 0;
            $company->push(collect($item));
        }

        $wr_quotations = WrServiceQuotation::fromSub(function ($query) use ($request, $permissions, $approved_time, $company_id) {
            $query->from('wr_service_quotations as f')
                ->select(
                    'f.company_id',
                    'c.province_id',
                    DB::raw('JSON_ARRAYAGG(f.id) as wr_id'),
                    DB::raw('YEAR(f.approved_time) AS year'),
                    DB::raw('MONTH(f.approved_time) AS month'),
                    DB::raw('SUM(f.total_after_vat) as e_service_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_service_order_quantity'),

                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND f.approved_time < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_following'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND f.approved_time > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_common'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_new')
                )
                ->leftJoin('customers as c', 'f.customer_id', '=', 'c.id')
                ->leftJoin('employees as e', 'e.id', '=', 'f.created_by')
                ->where(function($q) {
                    $q->where('f.status', WrServiceQuotation::STATUS_QUOTATION_APPROVED)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_HAS_CONTRACT)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_INVALID);
                })
                ->where('f.company_id', $company_id)
                ->whereNotNull('f.approved_time');
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy([
                'year',
                'month',
                'f.company_id',
                'c.province_id',
            ]);
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();
        foreach ($wr_quotations as $item) {
            $wr_id = json_decode($item['wr_id'], true);
            $item['wr_id'] = $wr_id ?? [];
            $e_number_customer_following = json_decode($item['e_number_customer_following'], true);
            $e_number_customer_common = json_decode($item['e_number_customer_common'], true);
            $e_number_customer_new = json_decode($item['e_number_customer_new'], true);
            unset($item['e_number_customer_following']);
            unset($item['e_number_customer_common']);
            unset($item['e_number_customer_new']);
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
            // check type
            self::pushDatasCompany($company, $item);
        }
        return;
    }



    public static function getMarketEmplementProvinceDepartment(&$department, $request, $permissions, $company_id, $approved_time)
    {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        // Firm quotations
        $firm_quotations = FirmQuotation::fromSub(function ($query) use ($request, $permissions, $approved_time, $company_id) {
            $query->from('firm_quotations as f')
                ->select(
                    'c.province_id',
                    'f.company_id',
                    'f.department_id',
                    'departments.name',
                    'f.approved_time',
                    DB::raw('YEAR(f.approved_time) AS year'),
                    DB::raw('MONTH(f.approved_time) AS month'),
                    DB::raw('JSON_ARRAYAGG(f.id) as quotations_id'),
                    DB::raw('SUM(f.total_after_vat) as e_product_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_product_order_quantity'),

                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND f.approved_time < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_following'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND f.approved_time > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_common'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_new')

                )
                ->join('customers as c', 'f.customer_id', '=', 'c.id')
                ->join('departments', 'departments.id', '=', 'f.department_id')
                ->where(function($q)     {
                    $q->where('f.status', FirmQuotation::DA_DUYET)
                        ->orWhere('f.status', FirmQuotation::DA_LAP_HD)
                        ->orWhere('f.status', FirmQuotation::KHONG_HIEU_LUC);
                })
                ->where('f.company_id', $company_id);
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy([
                DB::raw('YEAR(f.approved_time) AS year'),
                DB::raw('MONTH(f.approved_time) AS month'),
                'f.department_id',
                'f.company_id',
                'c.province_id',
            ]);
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();

        foreach ($firm_quotations as $item) {
            $quotations_id = json_decode($item['quotations_id'], true);
            $item['quotations_id'] = $quotations_id;
            $item['wr_id'] = [];
            $e_number_customer_following = json_decode($item['e_number_customer_following'], true);
            $e_number_customer_common = json_decode($item['e_number_customer_common'], true);
            $e_number_customer_new = json_decode($item['e_number_customer_new'], true);
            unset($item['e_number_customer_following']);
            unset($item['e_number_customer_common']);
            unset($item['e_number_customer_new']);
            $item['e_number_customer_following_ary'] = array_values(array_filter(array_unique($e_number_customer_following))) ?? [];
            $item['e_number_customer_following'] = count($item['e_number_customer_following_ary']);
            $item['e_number_customer_common_ary'] = array_values(array_filter(array_unique($e_number_customer_common))) ?? [];
            $item['e_number_customer_common'] = count($item['e_number_customer_common_ary']);
            $item['e_number_customer_new_ary'] = array_values(array_filter(array_unique($e_number_customer_new))) ?? [];
            $item['e_number_customer_new'] = count($item['e_number_customer_new_ary']);
            $item['e_service_order_quantity_value'] = 0;
            $item['e_service_order_quantity'] = 0;
            $department->push(collect($item));
        }

        $wr_quotations = WrServiceQuotation::fromSub(function ($query) use ($request, $permissions, $approved_time, $company_id) {
            $query->from('wr_service_quotations as f')
                ->select(
                    'c.province_id',
                    'f.company_id',
                    'f.department_id',
                    'departments.name',
                    'f.approved_time',
                    DB::raw('JSON_ARRAYAGG(f.id) as wr_id'),
                    DB::raw('YEAR(f.approved_time) AS year'),
                    DB::raw('MONTH(f.approved_time) AS month'),
                    DB::raw('SUM(f.total_after_vat) as e_service_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_service_order_quantity'),

                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND f.approved_time < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_following'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND f.approved_time > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_common'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_new')
                )
                ->join('customers as c', 'f.customer_id', '=', 'c.id')
                ->join('departments', 'departments.id', '=', 'f.department_id')
                ->where(function($q) {
                    $q->where('f.status', WrServiceQuotation::STATUS_QUOTATION_APPROVED)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_HAS_CONTRACT)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_INVALID);
                })
                ->where('f.company_id', $company_id);
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy([
                'year',
                'month',
                'f.department_id',
                'f.company_id',
                'c.province_id',
            ]);
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();
        foreach ($wr_quotations as $item) {
            $wr_id = json_decode($item['wr_id'], true);
            $item['wr_id'] = $wr_id ?? [];
            $e_number_customer_following = json_decode($item['e_number_customer_following'], true);
            $e_number_customer_common = json_decode($item['e_number_customer_common'], true);
            $e_number_customer_new = json_decode($item['e_number_customer_new'], true);
            unset($item['e_number_customer_following']);
            unset($item['e_number_customer_common']);
            unset($item['e_number_customer_new']);
            $item['e_number_customer_following_ary'] = array_values(array_filter(array_unique($e_number_customer_following))) ?? [];
            $item['e_number_customer_following'] = count($item['e_number_customer_following_ary']);
            $item['e_number_customer_common_ary'] = array_values(array_filter(array_unique($e_number_customer_common))) ?? [];
            $item['e_number_customer_common'] = count($item['e_number_customer_common_ary']);
            $item['e_number_customer_new_ary'] = array_values(array_filter(array_unique($e_number_customer_new))) ?? [];
            $item['e_number_customer_new'] = count($item['e_number_customer_new_ary']);

            // check type
            self::pushDatasDepartment($department, $item);
        }
        return;
    }

    public static function getMarketEmplementProvinceEmployee(&$employee, $request, $permissions, $approved_time)
    {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        // Firm quotations
        $firm_quotations = FirmQuotation::fromSub(function ($query) use ($request, $permissions, $approved_time) {
            $query->from('firm_quotations as f')
                ->select(
                    'f.company_id',
                    'f.department_id',
                    'f.created_by',
                    'c.province_id',
                    'departments.name',
                    'co.name as company_name',
                    'p.name as province_name',
                    'ef.fullname',
                    'f.created_at',
                    DB::raw('YEAR(f.created_at) AS year'),
                    DB::raw('MONTH(f.created_at) AS month'),
                    DB::raw('JSON_ARRAYAGG(f.id) as quotations_id'),
                    DB::raw('SUM(f.total_after_vat) as e_product_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_product_order_quantity'),

                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND f.approved_time < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_following_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND f.approved_time > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_common_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_new_ary')
                )
                ->join('customers as c', 'f.customer_id', '=', 'c.id')
                ->join('provinces as p', 'p.id', '=', 'c.province_id')
                ->join('companies as co', 'co.id', '=', 'f.company_id')
                ->leftJoin('employees as e', 'e.id', '=', 'f.created_by')
                ->leftJoin('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
                ->join('departments', 'departments.id', '=', 'f.department_id')
                ->where(function($q)     {
                    $q->where('f.status', FirmQuotation::DA_DUYET)
                        ->orWhere('f.status', FirmQuotation::DA_LAP_HD)
                        ->orWhere('f.status', FirmQuotation::KHONG_HIEU_LUC);
                });
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy([
                DB::raw('YEAR(f.created_at)'),
                DB::raw('MONTH(f.created_at)'),
                'f.created_by',
                'f.department_id',
                'f.company_id',
                'c.province_id',
            ]);
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();

        foreach ($firm_quotations as $item) {
            $quotations_id = json_decode($item['quotations_id'], true);
            $item['wr_id'] = [];
            $e_number_customer_following_ary = json_decode($item['e_number_customer_following_ary'], true);
            $e_number_customer_common_ary = json_decode($item['e_number_customer_common_ary'], true);
            $e_number_customer_new_ary = json_decode($item['e_number_customer_new_ary'], true);
            $item['e_number_customer_following_ary'] = array_values(array_filter(array_unique($e_number_customer_following_ary), function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_common_ary'] = array_values(array_filter(array_unique($e_number_customer_common_ary), function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_new_ary'] = array_values(array_filter(array_unique($e_number_customer_new_ary), function($item) {
                return $item !== null;
            })) ?? [];
            $item['quotations_id'] = array_values(array_filter(array_unique($quotations_id),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_service_order_quantity_value'] = 0;
            $item['e_service_order_quantity'] = 0;
            $employee->push(collect($item));
        }

        $wr_quotations = WrServiceQuotation::fromSub(function ($query) use ($request, $permissions, $approved_time) {
            $query->from('wr_service_quotations as f')
                ->select(
                    'f.company_id',
                    'f.department_id',
                    'f.created_by',
                    'c.province_id',
                    'departments.name',
                    'co.name as company_name',
                    'p.name as province_name',
                    'ef.fullname',
                    'f.created_at',
                    DB::raw('YEAR(f.created_at) AS year'),
                    DB::raw('MONTH(f.created_at) AS month'),
                    DB::raw('JSON_ARRAYAGG(f.id) as wr_id'),
                    DB::raw('SUM(f.total_after_vat) as e_service_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_service_order_quantity'),

                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND f.approved_time < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_following_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND f.approved_time > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_common_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_new_ary')
                )
                ->join('customers as c', 'f.customer_id', '=', 'c.id')
                ->join('provinces as p', 'p.id', '=', 'c.province_id')
                ->join('companies as co', 'co.id', '=', 'f.company_id')
                ->leftJoin('employees as e', 'e.id', '=', 'f.created_by')
                ->leftJoin('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
                ->join('departments', 'departments.id', '=', 'f.department_id')
                ->where(function($q) {
                    $q->where('f.status', WrServiceQuotation::STATUS_QUOTATION_APPROVED)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_HAS_CONTRACT)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_INVALID);
                });
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy([
                DB::raw('YEAR(f.created_at)'),
                DB::raw('MONTH(f.created_at)'),
                'f.created_by',
                'f.department_id',
                'f.company_id',
                'c.province_id',
            ]);
        }, 'sub')
            ->select(['*'])
            ->get()
            ->toArray();
        foreach ($wr_quotations as $item) {
            // check type
            self::pushDatasEmployee($employee, $item);
        }
        return;
    }

    public static function getMarketPlanProvince($request, $permissions)
    {
        $sortColumn = $request->sortColumn ?? 'province_id';
        $order = $request->sortOrder ?? 'DESC';
        return MarketCompanyPlan::fromSub(function ($query) use ($request, $permissions) {
            $query->select([
                'p.province_id',
                'p.province_name',
                'c.created_at',
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NULL THEN cu.customer_id END) AS number_customer_common_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NULL THEN cu.customer_name END) AS number_customer_new_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NOT NULL THEN cu.customer_id END) AS number_customer_following_ary'),
                DB::raw('SUM(cu.product_order_quantity) as product_order_quantity'),
                DB::raw('SUM(cu.product_order_quantity_value) as product_order_quantity_value'),
                DB::raw('SUM(cu.service_order_quantity) as service_order_quantity'),
                DB::raw('SUM(cu.service_order_quantity_value) as service_order_quantity_value'),
                DB::raw('SUM(cu.total_order_quantity) as total_order_quantity'),
                DB::raw('SUM(cu.total_order_quantity_value) as total_order_quantity_value'),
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
                ->where('c.status', MarketCompanyPlan::DA_DUYET);
            $query = self::filterSearch($request, $permissions, $query);
            $query->groupBy('p.province_id');
        }, 'sub')
            ->select(['*', DB::raw('number_customer_common + number_customer_new + number_customer_following AS total_number_customer')])
            // ->orderBy($sortColumn, $order)
            ->get();
    }

    public static function getMarketPlanProvinceMonth($request, $permissions)
    {
        $sortColumn = $request->sortColumn ?? 'province_id';
        $order = $request->sortOrder ?? 'DESC';
        return MarketCompanyPlan::fromSub(function ($query) use ($request, $permissions) {
            $query->select([
                'm.month',
                'm.year',
                'c.approved_time',
                'p.province_id',
                'c.created_at',
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NULL THEN cu.customer_id END) AS number_customer_common_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NULL THEN cu.customer_name END) AS number_customer_new_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NOT NULL THEN cu.customer_id END) AS number_customer_following_ary'),
                DB::raw('SUM(cu.product_order_quantity) as product_order_quantity'),
                DB::raw('SUM(cu.product_order_quantity_value) as product_order_quantity_value'),
                DB::raw('SUM(cu.service_order_quantity) as service_order_quantity'),
                DB::raw('SUM(cu.service_order_quantity_value) as service_order_quantity_value'),
                DB::raw('SUM(cu.total_order_quantity) as total_order_quantity'),
                DB::raw('SUM(cu.total_order_quantity_value) as total_order_quantity_value'),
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
                ->where('c.status', MarketCompanyPlan::DA_DUYET);
            $query = self::filterSearch($request, $permissions, $query);
            $query->groupBy([
                'm.year',
                'm.month',
                'p.province_id'
            ]);
        }, 'sub')
            ->select(['*', DB::raw('number_customer_common + number_customer_new + number_customer_following AS total_number_customer')])
            // ->orderBy($sortColumn, $order)
            // ->orderBy('month', 'asc')
            ->get();
    }

    public static function getMarketPlanProvinceCompany($request, $permissions)
    {
        $sortColumn = $request->sortColumn ?? 'province_id';
        $order = $request->sortOrder ?? 'DESC';
        return MarketCompanyPlan::fromSub(function ($query) use ($request, $permissions) {
            $query->select([
                'c.company_id',
                'companies.name',
                'm.year',
                'm.month',
                'c.approved_time',
                'p.province_id',
                'c.created_at',
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NULL THEN cu.customer_id END) AS number_customer_common_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NULL THEN cu.customer_name END) AS number_customer_new_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NOT NULL THEN cu.customer_id END) AS number_customer_following_ary'),
                DB::raw('SUM(cu.product_order_quantity) as product_order_quantity'),
                DB::raw('SUM(cu.product_order_quantity_value) as product_order_quantity_value'),
                DB::raw('SUM(cu.service_order_quantity) as service_order_quantity'),
                DB::raw('SUM(cu.service_order_quantity_value) as service_order_quantity_value'),
                DB::raw('SUM(cu.total_order_quantity) as total_order_quantity'),
                DB::raw('SUM(cu.total_order_quantity_value) as total_order_quantity_value'),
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
            $query->groupBy([
                'm.year',
                'm.month',
                'c.company_id',
                'p.province_id',
            ]);
        }, 'sub')
            ->select(['*', DB::raw('number_customer_common + number_customer_new + number_customer_following AS total_number_customer')])
            // ->orderBy($sortColumn, $order)
            ->get();
    }

    public static function getMarketPlanProvinceDepartment($request, $permissions)
    {
        $sortColumn = $request->sortColumn ?? 'province_id';
        $order = $request->sortOrder ?? 'DESC';
        return MarketDepartmentPlan::fromSub(function ($query) use ($request, $permissions) {
            $query->select([
                'c.company_id',
                'd.department_id',
                'departments.name',
                'm.year',
                'm.month',
                'c.created_at',
                'c.approved_time',
                'p.province_id',
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NULL THEN cu.customer_id END) AS number_customer_common_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NULL THEN cu.customer_name END) AS number_customer_new_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NOT NULL THEN cu.customer_id END) AS number_customer_following_ary'),
                DB::raw('SUM(cu.product_order_quantity) as product_order_quantity'),
                DB::raw('SUM(cu.product_order_quantity_value) as product_order_quantity_value'),
                DB::raw('SUM(cu.service_order_quantity) as service_order_quantity'),
                DB::raw('SUM(cu.service_order_quantity_value) as service_order_quantity_value'),
                DB::raw('SUM(cu.total_order_quantity) as total_order_quantity'),
                DB::raw('SUM(cu.total_order_quantity_value) as total_order_quantity_value'),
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
                'm.year',
                'm.month',
                'd.department_id',
                'c.company_id',
                'p.province_id',
            ]);
        }, 'sub')
            ->select(['*', DB::raw('number_customer_common + number_customer_new + number_customer_following AS total_number_customer')])
            // ->orderBy($sortColumn, $order)
            // ->orderBy('month', 'asc')
            ->get();
    }

    public static function getMarketPlanProvinceEmployee($request, $permissions)
    {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        return MarketDepartmentPlan::fromSub(function ($query) use ($request, $permissions) {
            $query->select([
                'c.company_id',
                'e.created_by',
                'd.department_id',
                'ef.fullname',
                'c.approved_time',
                'p.province_id',
                'c.created_at',
                'm.year',
                'm.month',
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NULL THEN cu.customer_id END) AS number_customer_common_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NULL THEN cu.customer_name END) AS number_customer_new_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NOT NULL THEN cu.customer_id END) AS number_customer_following_ary'),
                DB::raw('SUM(cu.product_order_quantity) as product_order_quantity'),
                DB::raw('SUM(cu.product_order_quantity_value) as product_order_quantity_value'),
                DB::raw('SUM(cu.service_order_quantity) as service_order_quantity'),
                DB::raw('SUM(cu.service_order_quantity_value) as service_order_quantity_value'),
                DB::raw('SUM(cu.total_order_quantity) as total_order_quantity'),
                DB::raw('SUM(cu.total_order_quantity_value) as total_order_quantity_value'),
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
                'm.year',
                'm.month',
                'e.created_by',
                'd.department_id',
                'c.company_id',
                'p.province_id',
            ]);
        }, 'sub')
            ->select(['*', DB::raw('number_customer_common + number_customer_new + number_customer_following AS total_number_customer')])
            // ->orderBy($sortColumn, $order)
            // ->orderBy('month', 'asc')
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
        } else if ($permissions['is_company']) {
            $query->where('c.company_id', '=', auth()->user()->info->company_id);
        } else if ($permissions['is_department']) {
            $query->where('d.department_id', '=', auth()->user()->info->department_id);
        } else if ($permissions['is_part']) {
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

        if ($request->province_id) {
            $query->whereIn('p.province_id', $request->province_id);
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
        } else if ($permissions['is_company']) {
            $query->where('f.company_id', '=', auth()->user()->info->company_id);
        } else if ($permissions['is_department']) {
            $query->where('f.department_id', '=', auth()->user()->info->department_id);
        } else if ($permissions['is_part']) {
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

        if ($request->province_id) {
            $query->whereIn('c.province_id', $request->province_id);
        }
        return $query;
    }

    public static function pushDatasProvince(&$province, $item)
    {
        $co = $province->where('province_id', $item['province_id'])->first();
        if ($co) {
            $co['wr_id'] = $item['wr_id'] ;
            $co['e_service_order_quantity'] = $item['e_service_order_quantity'];
            $co['e_service_order_quantity_value'] = $item['e_service_order_quantity_value'];
        } else {
            $item['quotations_id'] = [];
            $item['e_product_order_quantity_value'] = 0;
            $item['e_product_order_quantity'] = 0;
            $province->push(collect($item));
        }
    }

    public static function pushDatasMonth(&$month, $item)
    {
        $co = $month->where('province_id', $item['province_id'])
            ->first();

        if ($co) {
            $co['wr_id'] = $item['wr_id'] ;
            $co['e_service_order_quantity'] = $item['e_service_order_quantity'];
            $co['e_service_order_quantity_value'] = $item['e_service_order_quantity_value'];
        } else {
            $item['quotations_id'] = [];
            $item['e_product_order_quantity_value'] = 0;
            $item['e_product_order_quantity'] = 0;
            $month->push(collect($item));
        }
    }

    public static function pushDatasCompany(&$company, $item)
    {
        $co = $company->where('company_id', $item['company_id'])
            ->where('province_id', $item['province_id'])
            ->first();
        if ($co) {
            $co['wr_id'] = $item['wr_id'] ;
            $co['e_service_order_quantity'] = $item['e_service_order_quantity'];
            $co['e_service_order_quantity_value'] = $item['e_service_order_quantity_value'];
            $merged_number_customer_following_ary = array_unique(array_merge($co['e_number_customer_following_ary'], $item['e_number_customer_following_ary']));
            $merged_e_number_customer_common_ary = array_unique(array_merge($co['e_number_customer_common_ary'], $item['e_number_customer_common_ary']));
            $merged_e_number_customer_new_ary = array_unique(array_merge($co['e_number_customer_new_ary'], $item['e_number_customer_new_ary']));
            $co['e_number_customer_following_ary'] = array_values($merged_number_customer_following_ary);
            $co['e_number_customer_following'] = count($co['e_number_customer_following_ary']);
            $co['e_number_customer_common_ary'] = array_values($merged_e_number_customer_common_ary);
            $co['e_number_customer_common'] = count($co['e_number_customer_common_ary']);
            $co['e_number_customer_new_ary'] = array_values($merged_e_number_customer_new_ary);
            $co['e_number_customer_new'] = count($co['e_number_customer_new_ary']);
        } else {
            $item['quotations_id'] = [];
            $item['e_product_order_quantity_value'] = 0;
            $item['e_product_order_quantity'] = 0;
            $company->push(collect($item));
        }
    }

    public static function pushDatasDepartment(&$department, $item)
    {
        $co = $department->where('company_id', $item['company_id'])
            ->where('province_id', $item['province_id'])
            ->where('department_id', $item['department_id'])
            ->first();
        if ($co) {
            $co['wr_id'] = $item['wr_id'] ;
            $co['e_service_order_quantity'] = $item['e_service_order_quantity'];
            $co['e_service_order_quantity_value'] = $item['e_service_order_quantity_value'];
            $merged_number_customer_following_ary = array_unique(array_merge($co['e_number_customer_following_ary'], $item['e_number_customer_following_ary']));
            $merged_e_number_customer_common_ary = array_unique(array_merge($co['e_number_customer_common_ary'], $item['e_number_customer_common_ary']));
            $merged_e_number_customer_new_ary = array_unique(array_merge($co['e_number_customer_new_ary'], $item['e_number_customer_new_ary']));
            $co['e_number_customer_following_ary'] = array_values($merged_number_customer_following_ary);
            $co['e_number_customer_following'] = count($co['e_number_customer_following_ary']);
            $co['e_number_customer_common_ary'] = array_values($merged_e_number_customer_common_ary);
            $co['e_number_customer_common'] = count($co['e_number_customer_common_ary']);
            $co['e_number_customer_new_ary'] = array_values($merged_e_number_customer_new_ary);
            $co['e_number_customer_new'] = count($co['e_number_customer_new_ary']);
        } else {
            $item['quotations_id'] = [];
            $item['e_product_order_quantity_value'] = 0;
            $item['e_product_order_quantity'] = 0;
            $department->push(collect($item));
        }
    }

    public static function pushDatasEmployee(&$employee, $item)
    {
        $co = $employee->where('company_id', $item['company_id'])
            ->where('month', $item['month'])
            ->where('year', $item['year'])
            ->where('department_id', $item['department_id'])
            ->where('province_id', $item['province_id'])
            ->where('created_by', $item['created_by'])
            ->first();
        if ($co) {
            $wr_id = json_decode($item['wr_id'], true);
            $co['wr_id'] = array_values(array_filter(array_unique($wr_id),  function($item) {
                return $item !== null;
            })) ?? [];
            $e_number_customer_following = json_decode($item['e_number_customer_following_ary'], true);
            $e_number_customer_common = json_decode($item['e_number_customer_common_ary'], true);
            $e_number_customer_new = json_decode($item['e_number_customer_new_ary'], true);
            $item['e_number_customer_following_ary'] = array_values(array_filter(array_unique($e_number_customer_following),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_common_ary'] = array_values(array_filter(array_unique($e_number_customer_common),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_new_ary'] = array_values(array_filter(array_unique($e_number_customer_new),  function($item) {
                return $item !== null;
            })) ?? [];
            $merged_number_customer_following_ary = array_unique(array_merge($co['e_number_customer_following_ary'], $item['e_number_customer_following_ary']));
            $merged_e_number_customer_common_ary = array_unique(array_merge($co['e_number_customer_common_ary'], $item['e_number_customer_common_ary']));
            $merged_e_number_customer_new_ary = array_unique(array_merge($co['e_number_customer_new_ary'], $item['e_number_customer_new_ary']));
            $co['e_number_customer_following_ary'] = array_values($merged_number_customer_following_ary);
            $co['e_number_customer_common_ary'] = array_values($merged_e_number_customer_common_ary);
            $co['e_number_customer_new_ary'] = array_values($merged_e_number_customer_new_ary);
            $co['e_service_order_quantity'] = $item['e_service_order_quantity'];
            $co['e_service_order_quantity_value'] = $item['e_service_order_quantity_value'];
        } else {
            $wr_id = json_decode($item['wr_id'], true);
            $item['wr_id'] = array_values(array_filter(array_unique($wr_id),  function($item) {
                return $item !== null;
            })) ?? [];
            $e_number_customer_following = json_decode($item['e_number_customer_following_ary'], true);
            $e_number_customer_common = json_decode($item['e_number_customer_common_ary'], true);
            $e_number_customer_new = json_decode($item['e_number_customer_new_ary'], true);

            $item['e_number_customer_following_ary'] = array_values(array_filter(array_unique($e_number_customer_following),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_common_ary'] = array_values(array_filter(array_unique($e_number_customer_common),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_new_ary'] = array_values(array_filter(array_unique($e_number_customer_new),  function($item) {
                return $item !== null;
            })) ?? [];

            $item['quotations_id'] = [];
            $item['e_product_order_quantity_value'] = 0;
            $item['e_product_order_quantity'] = 0;
            $employee->push(collect($item));
        }
    }

    public static function printMarketPlanDepartment($data, $request)
    {
        $rows = '';
        foreach ($data['data'] as $index => $province) {
            $province_per_total_number_customer = $province['per_total_number_customer'] ?? 0;
            $province_per_number_customer_following = $province['per_number_customer_following'] ?? 0;
            $province_per_number_customer_common = $province['per_number_customer_common'] ?? 0;
            $province_per_number_customer_new = $province['per_total_number_customer'] ?? 0;
            $province_per_product_order_quantity = $province['per_product_order_quantity'] ?? 0;
            $province_per_product_order_quantity_value = $province['per_product_order_quantity_value'] ?? 0;
            $province_per_service_order_quantity = $province['per_service_order_quantity'] ?? 0;
            $province_per_service_order_quantity_value = $province['per_service_order_quantity_value'] ?? 0;
            $province_per_total_order_quantity = $province['per_total_number_customer'] ?? 0;
            $province_per_total_order_quantity_value = $province['per_total_number_customer'] ?? 0;

            $province_e_total_number_customer = $province['e_total_number_customer'] ?? 0;
            $province_e_number_customer_following = $province['e_number_customer_following'] ?? 0;
            $province_e_number_customer_common = $province['e_number_customer_common'] ?? 0;
            $province_e_number_customer_new = $province['e_total_number_customer'] ?? 0;
            $province_e_product_order_quantity = $province['e_product_order_quantity'] ?? 0;
            $province_e_product_order_quantity_value = $province['e_product_order_quantity_value'] ?? 0;
            $province_e_service_order_quantity = $province['e_service_order_quantity'] ?? 0;
            $province_e_service_order_quantity_value = $province['e_service_order_quantity_value'] ?? 0;
            $province_e_total_order_quantity = $province['e_total_number_customer'] ?? 0;
            $province_e_total_order_quantity_value = $province['e_total_number_customer'] ?? 0;

            $province_total_number_customer = $province['total_number_customer'] ?? 0;
            $province_number_customer_following = $province['number_customer_following'] ?? 0;
            $province_number_customer_common = $province['number_customer_common'] ?? 0;
            $province_number_customer_new = $province['total_number_customer'] ?? 0;
            $province_product_order_quantity = $province['product_order_quantity'] ?? 0;
            $province_product_order_quantity_value = $province['product_order_quantity_value'] ?? 0;
            $province_service_order_quantity = $province['service_order_quantity'] ?? 0;
            $province_service_order_quantity_value = $province['service_order_quantity_value'] ?? 0;
            $province_total_order_quantity = $province['total_number_customer'] ?? 0;
            $province_total_order_quantity_value = $province['total_number_customer'] ?? 0;
            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. ($index + 1) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $province['province_name']). '</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;"><b>KH</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province_total_number_customer != 0 ? formatCurrency($province_total_number_customer, 2) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province_number_customer_following != 0 ? formatCurrency($province_number_customer_following, 2) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province_number_customer_common != 0 ? formatCurrency($province_number_customer_common, 2) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province_number_customer_new != 0 ? formatCurrency($province_number_customer_new, 2) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province_product_order_quantity != 0 ? formatCurrency($province_product_order_quantity, 2) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province_product_order_quantity_value != 0 ? formatCurrency($province_product_order_quantity_value, 2) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province_service_order_quantity != 0 ? formatCurrency($province_service_order_quantity, 2) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province_service_order_quantity_value != 0 ? formatCurrency($province_service_order_quantity_value, 2) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province_total_order_quantity != 0 ? formatCurrency($province_total_order_quantity, 2) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province_total_order_quantity_value != 0 ? formatCurrency($province_total_order_quantity_value, 2) : '-') .'</b></td>';
            $rows .= '</tr>';
            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black; text-align: left;"><b>TH</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province_e_total_number_customer != 0 ? formatCurrency($province_e_total_number_customer, 2) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province_e_number_customer_following != 0 ? formatCurrency($province_e_number_customer_following, 2) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province_e_number_customer_common != 0 ? formatCurrency($province_e_number_customer_common, 2) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province_e_number_customer_new != 0 ? formatCurrency($province_e_number_customer_new, 2) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province_e_product_order_quantity != 0 ? formatCurrency($province_e_product_order_quantity, 2) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province_e_product_order_quantity_value != 0 ? formatCurrency($province_e_product_order_quantity_value, 2) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province_e_service_order_quantity != 0 ? formatCurrency($province_e_service_order_quantity, 2) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province_e_service_order_quantity_value != 0 ? formatCurrency($province_e_service_order_quantity_value, 2) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province_e_total_order_quantity != 0 ? formatCurrency($province_e_total_order_quantity, 2) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province_e_total_order_quantity_value != 0 ? formatCurrency($province_e_total_order_quantity_value, 2) : '-') .'</b></td>';
            $rows .= '</tr>';
            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ HT</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right; '.($province_per_total_number_customer < 100 ? 'color:#c70808' : '').'"><b>'. ($province_per_total_number_customer != 0 ? formatCurrency($province_per_total_number_customer, 2) : formatCurrency($province_per_total_number_customer)) .'%</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right; '.($province_per_number_customer_following < 100 ? 'color:#c70808' : '').'"><b>'. ($province_per_number_customer_following != 0 ? formatCurrency($province_per_number_customer_following, 2) : formatCurrency($province_per_number_customer_following)) .'%</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right; '.($province_per_number_customer_common < 100 ? 'color:#c70808' : '').'"><b>'. ($province_per_number_customer_common != 0 ? formatCurrency($province_per_number_customer_common, 2) : formatCurrency($province_per_number_customer_common)) .'%</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right; '.($province_per_number_customer_new < 100 ? 'color:#c70808' : '').'"><b>'. ($province_per_number_customer_new != 0 ? formatCurrency($province_per_number_customer_new, 2) : formatCurrency($province_per_number_customer_new)) .'%</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right; '.($province_per_product_order_quantity < 100 ? 'color:#c70808' : '').'"><b>'. ($province_per_product_order_quantity != 0 ? formatCurrency($province_per_product_order_quantity, 2) : formatCurrency($province_per_product_order_quantity)) .'%</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right; '.($province_per_product_order_quantity_value < 100 ? 'color:#c70808' : '').'"><b>'. ($province_per_product_order_quantity_value != 0 ? formatCurrency($province_per_product_order_quantity_value, 2) : formatCurrency($province_per_product_order_quantity_value)) .'%</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right; '.($province_per_service_order_quantity < 100 ? 'color:#c70808' : '').'"><b>'. ($province_per_service_order_quantity != 0 ? formatCurrency($province_per_service_order_quantity, 2) : formatCurrency($province_per_service_order_quantity)) .'%</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right; '.($province_per_service_order_quantity_value < 100 ? 'color:#c70808' : '').'"><b>'. ($province_per_service_order_quantity_value != 0 ? formatCurrency($province_per_service_order_quantity_value, 2) : formatCurrency($province_per_service_order_quantity_value)) .'%</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right; '.($province_per_total_order_quantity < 100 ? 'color:#c70808' : '').'"><b>'. ($province_per_total_order_quantity != 0 ? formatCurrency($province_per_total_order_quantity, 2) : formatCurrency($province_per_total_order_quantity)) .'%</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right; '.($province_per_total_order_quantity_value < 100 ? 'color:#c70808' : '').'"><b>'. ($province_per_total_order_quantity_value != 0 ? formatCurrency($province_per_total_order_quantity_value, 2) : formatCurrency($province_per_total_order_quantity_value)) .'%</b></td>';
            $rows .= '</tr>';
            foreach ($province['month'] as $monthIndex => $month) {
                $month_per_total_number_customer = $month['per_total_number_customer'] ?? 0;
                $month_per_number_customer_following = $month['per_number_customer_following'] ?? 0;
                $month_per_number_customer_common = $month['per_number_customer_common'] ?? 0;
                $month_per_number_customer_new = $month['per_total_number_customer'] ?? 0;
                $month_per_product_order_quantity = $month['per_product_order_quantity'] ?? 0;
                $month_per_product_order_quantity_value = $month['per_product_order_quantity_value'] ?? 0;
                $month_per_service_order_quantity = $month['per_service_order_quantity'] ?? 0;
                $month_per_service_order_quantity_value = $month['per_service_order_quantity_value'] ?? 0;
                $month_per_total_order_quantity = $month['per_total_number_customer'] ?? 0;
                $month_per_total_order_quantity_value = $month['per_total_number_customer'] ?? 0;

                $month_e_total_number_customer = $month['e_total_number_customer'] ?? 0;
                $month_e_number_customer_following = $month['e_number_customer_following'] ?? 0;
                $month_e_number_customer_common = $month['e_number_customer_common'] ?? 0;
                $month_e_number_customer_new = $month['e_total_number_customer'] ?? 0;
                $month_e_product_order_quantity = $month['e_product_order_quantity'] ?? 0;
                $month_e_product_order_quantity_value = $month['e_product_order_quantity_value'] ?? 0;
                $month_e_service_order_quantity = $month['e_service_order_quantity'] ?? 0;
                $month_e_service_order_quantity_value = $month['e_service_order_quantity_value'] ?? 0;
                $month_e_total_order_quantity = $month['e_total_number_customer'] ?? 0;
                $month_e_total_order_quantity_value = $month['e_total_number_customer'] ?? 0;

                $month_total_number_customer = $month['total_number_customer'] ?? 0;
                $month_number_customer_following = $month['number_customer_following'] ?? 0;
                $month_number_customer_common = $month['number_customer_common'] ?? 0;
                $month_number_customer_new = $month['total_number_customer'] ?? 0;
                $month_product_order_quantity = $month['product_order_quantity'] ?? 0;
                $month_product_order_quantity_value = $month['product_order_quantity_value'] ?? 0;
                $month_service_order_quantity = $month['service_order_quantity'] ?? 0;
                $month_service_order_quantity_value = $month['service_order_quantity_value'] ?? 0;
                $month_total_order_quantity = $month['total_number_customer'] ?? 0;
                $month_total_order_quantity_value = $month['total_number_customer'] ?? 0;

                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: left;" rowspan="3"><b>'. ($index + 1) .'.'. ($monthIndex + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: left;" rowspan="3"><b>Tháng '. str_replace('&', ' &amp; ', $month['month']). '</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: left;"><b>KH</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($month_total_number_customer != 0 ? formatCurrency($month_total_number_customer, 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($month_number_customer_following != 0 ? formatCurrency($month_number_customer_following, 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($month_number_customer_common != 0 ? formatCurrency($month_number_customer_common, 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($month_number_customer_new != 0 ? formatCurrency($month_number_customer_new, 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($month_product_order_quantity != 0 ? formatCurrency($month_product_order_quantity, 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($month_product_order_quantity_value != 0 ? formatCurrency($month_product_order_quantity_value, 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($month_service_order_quantity != 0 ? formatCurrency($month_service_order_quantity, 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($month_service_order_quantity_value != 0 ? formatCurrency($month_service_order_quantity_value, 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($month_total_order_quantity != 0 ? formatCurrency($month_total_order_quantity, 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($month_total_order_quantity_value != 0 ? formatCurrency($month_total_order_quantity_value, 2) : '-') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: left;"><b>TH</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($month_e_total_number_customer != 0 ? formatCurrency($month_e_total_number_customer, 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($month_e_number_customer_following != 0 ? formatCurrency($month_e_number_customer_following, 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($month_e_number_customer_common != 0 ? formatCurrency($month_e_number_customer_common, 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($month_e_number_customer_new != 0 ? formatCurrency($month_e_number_customer_new, 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($month_e_product_order_quantity != 0 ? formatCurrency($month_e_product_order_quantity, 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($month_e_product_order_quantity_value != 0 ? formatCurrency($month_e_product_order_quantity_value, 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($month_e_service_order_quantity != 0 ? formatCurrency($month_e_service_order_quantity, 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($month_e_service_order_quantity_value != 0 ? formatCurrency($month_e_service_order_quantity_value, 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($month_e_total_order_quantity != 0 ? formatCurrency($month_e_total_order_quantity, 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($month_e_total_order_quantity_value != 0 ? formatCurrency($month_e_total_order_quantity_value, 2) : '-') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: left;"><b>Tỷ lệ HT</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right; '.($month_per_total_number_customer < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($month_per_total_number_customer != 0 ? formatCurrency($month_per_total_number_customer, 2) : formatCurrency($month_per_total_number_customer)) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right; '.($month_per_number_customer_following < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($month_per_number_customer_following != 0 ? formatCurrency($month_per_number_customer_following, 2) : formatCurrency($month_per_number_customer_following)) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right; '.($month_per_number_customer_common < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($month_per_number_customer_common != 0 ? formatCurrency($month_per_number_customer_common, 2) : formatCurrency($month_per_number_customer_common)) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right; '.($month_per_number_customer_new < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($month_per_number_customer_new != 0 ? formatCurrency($month_per_number_customer_new, 2) : formatCurrency($month_per_number_customer_new)) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right; '.($month_per_product_order_quantity < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($month_per_product_order_quantity != 0 ? formatCurrency($month_per_product_order_quantity, 2) : formatCurrency($month_per_product_order_quantity)) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right; '.($month_per_product_order_quantity_value < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($month_per_product_order_quantity_value != 0 ? formatCurrency($month_per_product_order_quantity_value, 2) : formatCurrency($month_per_product_order_quantity_value)) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right; '.($month_per_service_order_quantity < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($month_per_service_order_quantity != 0 ? formatCurrency($month_per_service_order_quantity, 2) : formatCurrency($month_per_service_order_quantity)) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right; '.($month_per_service_order_quantity_value < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($month_per_service_order_quantity_value != 0 ? formatCurrency($month_per_service_order_quantity_value, 2) : formatCurrency($month_per_service_order_quantity_value)) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right; '.($month_per_total_order_quantity < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($month_per_total_order_quantity != 0 ? formatCurrency($month_per_total_order_quantity, 2) : formatCurrency($month_per_total_order_quantity)) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right; '.($month_per_total_order_quantity_value < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($month_per_total_order_quantity_value != 0 ? formatCurrency($month_per_total_order_quantity_value, 2) : formatCurrency($month_per_total_order_quantity_value)) .'%</b></td>';
                $rows .= '</tr>';
                foreach ($month['company'] as $companyindex => $company) {
                    $company_per_total_number_customer = $company['per_total_number_customer'] ?? 0;
                    $company_per_number_customer_following = $company['per_number_customer_following'] ?? 0;
                    $company_per_number_customer_common = $company['per_number_customer_common'] ?? 0;
                    $company_per_number_customer_new = $company['per_total_number_customer'] ?? 0;
                    $company_per_product_order_quantity = $company['per_product_order_quantity'] ?? 0;
                    $company_per_product_order_quantity_value = $company['per_product_order_quantity_value'] ?? 0;
                    $company_per_service_order_quantity = $company['per_service_order_quantity'] ?? 0;
                    $company_per_service_order_quantity_value = $company['per_service_order_quantity_value'] ?? 0;
                    $company_per_total_order_quantity = $company['per_total_number_customer'] ?? 0;
                    $company_per_total_order_quantity_value = $company['per_total_number_customer'] ?? 0;

                    $company_e_total_number_customer = $company['e_total_number_customer'] ?? 0;
                    $company_e_number_customer_following = $company['e_number_customer_following'] ?? 0;
                    $company_e_number_customer_common = $company['e_number_customer_common'] ?? 0;
                    $company_e_number_customer_new = $company['e_total_number_customer'] ?? 0;
                    $company_e_product_order_quantity = $company['e_product_order_quantity'] ?? 0;
                    $company_e_product_order_quantity_value = $company['e_product_order_quantity_value'] ?? 0;
                    $company_e_service_order_quantity = $company['e_service_order_quantity'] ?? 0;
                    $company_e_service_order_quantity_value = $company['e_service_order_quantity_value'] ?? 0;
                    $company_e_total_order_quantity = $company['e_total_number_customer'] ?? 0;
                    $company_e_total_order_quantity_value = $company['e_total_number_customer'] ?? 0;

                    $company_total_number_customer = $company['total_number_customer'] ?? 0;
                    $company_number_customer_following = $company['number_customer_following'] ?? 0;
                    $company_number_customer_common = $company['number_customer_common'] ?? 0;
                    $company_number_customer_new = $company['total_number_customer'] ?? 0;
                    $company_product_order_quantity = $company['product_order_quantity'] ?? 0;
                    $company_product_order_quantity_value = $company['product_order_quantity_value'] ?? 0;
                    $company_service_order_quantity = $company['service_order_quantity'] ?? 0;
                    $company_service_order_quantity_value = $company['service_order_quantity_value'] ?? 0;
                    $company_total_order_quantity = $company['total_number_customer'] ?? 0;
                    $company_total_order_quantity_value = $company['total_number_customer'] ?? 0;
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. ($index + 1) .'.'. ($monthIndex + 1) .'.'. ($companyindex + 1) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $company['name']). '</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>KH</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company_total_number_customer != 0 ? formatCurrency($company_total_number_customer, 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company_number_customer_following != 0 ? formatCurrency($company_number_customer_following, 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company_number_customer_common != 0 ? formatCurrency($company_number_customer_common, 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company_number_customer_new != 0 ? formatCurrency($company_number_customer_new, 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company_product_order_quantity != 0 ? formatCurrency($company_product_order_quantity, 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company_product_order_quantity_value != 0 ? formatCurrency($company_product_order_quantity_value, 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company_service_order_quantity != 0 ? formatCurrency($company_service_order_quantity, 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company_service_order_quantity_value != 0 ? formatCurrency($company_service_order_quantity_value, 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company_total_order_quantity != 0 ? formatCurrency($company_total_order_quantity, 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company_total_order_quantity_value != 0 ? formatCurrency($company_total_order_quantity_value, 2) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>TH</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company_e_total_number_customer != 0 ? formatCurrency($company_e_total_number_customer, 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company_e_number_customer_following != 0 ? formatCurrency($company_e_number_customer_following, 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company_e_number_customer_common != 0 ? formatCurrency($company_e_number_customer_common, 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company_e_number_customer_new != 0 ? formatCurrency($company_e_number_customer_new, 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company_e_product_order_quantity != 0 ? formatCurrency($company_e_product_order_quantity, 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company_e_product_order_quantity_value != 0 ? formatCurrency($company_e_product_order_quantity_value, 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company_e_service_order_quantity != 0 ? formatCurrency($company_e_service_order_quantity, 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company_e_service_order_quantity_value != 0 ? formatCurrency($company_e_service_order_quantity_value, 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company_e_total_order_quantity != 0 ? formatCurrency($company_e_total_order_quantity, 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company_e_total_order_quantity_value != 0 ? formatCurrency($company_e_total_order_quantity_value, 2) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ HT</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($company_per_total_number_customer < 100 ? 'color:#c70808' : '').'"><b>'. ($company_per_total_number_customer != 0 ? formatCurrency($company_per_total_number_customer, 2) : formatCurrency($company_per_total_number_customer)) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($company_per_number_customer_following < 100 ? 'color:#c70808' : '').'"><b>'. ($company_per_number_customer_following != 0 ? formatCurrency($company_per_number_customer_following, 2) : formatCurrency($company_per_number_customer_following)) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($company_per_number_customer_common < 100 ? 'color:#c70808' : '').'"><b>'. ($company_per_number_customer_common != 0 ? formatCurrency($company_per_number_customer_common, 2) : formatCurrency($company_per_number_customer_common)) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($company_per_number_customer_new < 100 ? 'color:#c70808' : '').'"><b>'. ($company_per_number_customer_new != 0 ? formatCurrency($company_per_number_customer_new, 2) : formatCurrency($company_per_number_customer_new)) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($company_per_product_order_quantity < 100 ? 'color:#c70808' : '').'"><b>'. ($company_per_product_order_quantity != 0 ? formatCurrency($company_per_product_order_quantity, 2) : formatCurrency($company_per_product_order_quantity)) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($company_per_product_order_quantity_value < 100 ? 'color:#c70808' : '').'"><b>'. ($company_per_product_order_quantity_value != 0 ? formatCurrency($company_per_product_order_quantity_value, 2) : formatCurrency($company_per_product_order_quantity_value)) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($company_per_service_order_quantity < 100 ? 'color:#c70808' : '').'"><b>'. ($company_per_service_order_quantity != 0 ? formatCurrency($company_per_service_order_quantity, 2) : formatCurrency($company_per_service_order_quantity)) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($company_per_service_order_quantity_value < 100 ? 'color:#c70808' : '').'"><b>'. ($company_per_service_order_quantity_value != 0 ? formatCurrency($company_per_service_order_quantity_value, 2) : formatCurrency($company_per_service_order_quantity_value)) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($company_per_total_order_quantity < 100 ? 'color:#c70808' : '').'"><b>'. ($company_per_total_order_quantity != 0 ? formatCurrency($company_per_total_order_quantity, 2) : formatCurrency($company_per_total_order_quantity)) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($company_per_total_order_quantity_value < 100 ? 'color:#c70808' : '').'"><b>'. ($company_per_total_order_quantity_value != 0 ? formatCurrency($company_per_total_order_quantity_value, 2) : formatCurrency($company_per_total_order_quantity_value)) .'%</b></td>';
                    $rows .= '</tr>';
                    foreach ($company['department'] as $departmentIndex => $department) {
                        $department_per_total_number_customer = $department['per_total_number_customer'] ?? 0;
                        $department_per_number_customer_following = $department['per_number_customer_following'] ?? 0;
                        $department_per_number_customer_common = $department['per_number_customer_common'] ?? 0;
                        $department_per_number_customer_new = $department['per_total_number_customer'] ?? 0;
                        $department_per_product_order_quantity = $department['per_product_order_quantity'] ?? 0;
                        $department_per_product_order_quantity_value = $department['per_product_order_quantity_value'] ?? 0;
                        $department_per_service_order_quantity = $department['per_service_order_quantity'] ?? 0;
                        $department_per_service_order_quantity_value = $department['per_service_order_quantity_value'] ?? 0;
                        $department_per_total_order_quantity = $department['per_total_number_customer'] ?? 0;
                        $department_per_total_order_quantity_value = $department['per_total_number_customer'] ?? 0;

                        $department_e_total_number_customer = $department['e_total_number_customer'] ?? 0;
                        $department_e_number_customer_following = $department['e_number_customer_following'] ?? 0;
                        $department_e_number_customer_common = $department['e_number_customer_common'] ?? 0;
                        $department_e_number_customer_new = $department['e_total_number_customer'] ?? 0;
                        $department_e_product_order_quantity = $department['e_product_order_quantity'] ?? 0;
                        $department_e_product_order_quantity_value = $department['e_product_order_quantity_value'] ?? 0;
                        $department_e_service_order_quantity = $department['e_service_order_quantity'] ?? 0;
                        $department_e_service_order_quantity_value = $department['e_service_order_quantity_value'] ?? 0;
                        $department_e_total_order_quantity = $department['e_total_number_customer'] ?? 0;
                        $department_e_total_order_quantity_value = $department['e_total_number_customer'] ?? 0;

                        $department_total_number_customer = $department['total_number_customer'] ?? 0;
                        $department_number_customer_following = $department['number_customer_following'] ?? 0;
                        $department_number_customer_common = $department['number_customer_common'] ?? 0;
                        $department_number_customer_new = $department['total_number_customer'] ?? 0;
                        $department_product_order_quantity = $department['product_order_quantity'] ?? 0;
                        $department_product_order_quantity_value = $department['product_order_quantity_value'] ?? 0;
                        $department_service_order_quantity = $department['service_order_quantity'] ?? 0;
                        $department_service_order_quantity_value = $department['service_order_quantity_value'] ?? 0;
                        $department_total_order_quantity = $department['total_number_customer'] ?? 0;
                        $department_total_order_quantity_value = $department['total_number_customer'] ?? 0;

                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($index + 1).'.'. ($monthIndex + 1).'.'. ($companyindex + 1) .'.'. ($departmentIndex + 1) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $department['name']). '</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">KH</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($department_total_number_customer != 0 ? formatCurrency($department_total_number_customer, 2) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($department_number_customer_following != 0 ? formatCurrency($department_number_customer_following, 2) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($department_number_customer_common != 0 ? formatCurrency($department_number_customer_common, 2) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($department_number_customer_new != 0 ? formatCurrency($department_number_customer_new, 2) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($department_product_order_quantity != 0 ? formatCurrency($department_product_order_quantity, 2) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($department_product_order_quantity_value != 0 ? formatCurrency($department_product_order_quantity_value, 2) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($department_service_order_quantity != 0 ? formatCurrency($department_service_order_quantity, 2) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($department_service_order_quantity_value != 0 ? formatCurrency($department_service_order_quantity_value, 2) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($department_total_order_quantity != 0 ? formatCurrency($department_total_order_quantity, 2) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($department_total_order_quantity_value != 0 ? formatCurrency($department_total_order_quantity_value, 2) : '-') .'</td>';
                        $rows .= '</tr>';
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">TH</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($department_e_total_number_customer != 0 ? formatCurrency($department_e_total_number_customer, 2) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($department_e_number_customer_following != 0 ? formatCurrency($department_e_number_customer_following, 2) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($department_e_number_customer_common != 0 ? formatCurrency($department_e_number_customer_common, 2) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($department_e_number_customer_new != 0 ? formatCurrency($department_e_number_customer_new, 2) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($department_e_product_order_quantity != 0 ? formatCurrency($department_e_product_order_quantity, 2) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($department_e_product_order_quantity_value != 0 ? formatCurrency($department_e_product_order_quantity_value, 2) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($department_e_service_order_quantity != 0 ? formatCurrency($department_e_service_order_quantity, 2) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($department_e_service_order_quantity_value != 0 ? formatCurrency($department_e_service_order_quantity_value, 2) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($department_e_total_order_quantity != 0 ? formatCurrency($department_e_total_order_quantity, 2) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($department_e_total_order_quantity_value != 0 ? formatCurrency($department_e_total_order_quantity_value, 2) : '-') .'</td>';
                        $rows .= '</tr>';
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ HT</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right; '.($department_per_total_number_customer < 100 ? 'color:#c70808' : '').'">'. ($department_per_total_number_customer != 0 ? formatCurrency($department_per_total_number_customer, 2) : formatCurrency($department_per_total_number_customer)) .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right; '.($department_per_number_customer_following < 100 ? 'color:#c70808' : '').'">'. ($department_per_number_customer_following != 0 ? formatCurrency($department_per_number_customer_following, 2) : formatCurrency($department_per_number_customer_following)) .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right; '.($department_per_number_customer_common < 100 ? 'color:#c70808' : '').'">'. ($department_per_number_customer_common != 0 ? formatCurrency($department_per_number_customer_common, 2) : formatCurrency($department_per_number_customer_common)) .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right; '.($department_per_number_customer_new < 100 ? 'color:#c70808' : '').'">'. ($department_per_number_customer_new != 0 ? formatCurrency($department_per_number_customer_new, 2) : formatCurrency($department_per_number_customer_new)) .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right; '.($department_per_product_order_quantity < 100 ? 'color:#c70808' : '').'">'. ($department_per_product_order_quantity != 0 ? formatCurrency($department_per_product_order_quantity, 2) : formatCurrency($department_per_product_order_quantity)) .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right; '.($department_per_product_order_quantity_value < 100 ? 'color:#c70808' : '').'">'. ($department_per_product_order_quantity_value != 0 ? formatCurrency($department_per_product_order_quantity_value, 2) : formatCurrency($department_per_product_order_quantity_value)) .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right; '.($department_per_service_order_quantity < 100 ? 'color:#c70808' : '').'">'. ($department_per_service_order_quantity != 0 ? formatCurrency($department_per_service_order_quantity, 2) : formatCurrency($department_per_service_order_quantity)) .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right; '.($department_per_service_order_quantity_value < 100 ? 'color:#c70808' : '').'">'. ($department_per_service_order_quantity_value != 0 ? formatCurrency($department_per_service_order_quantity_value, 2) : formatCurrency($department_per_service_order_quantity_value)) .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right; '.($department_per_total_order_quantity < 100 ? 'color:#c70808' : '').'">'. ($department_per_total_order_quantity != 0 ? formatCurrency($department_per_total_order_quantity, 2) : formatCurrency($department_per_total_order_quantity)) .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right; '.($department_per_total_order_quantity_value < 100 ? 'color:#c70808' : '').'">'. ($department_per_total_order_quantity_value != 0 ? formatCurrency($department_per_total_order_quantity_value, 2) : formatCurrency($department_per_total_order_quantity_value)) .'%</td>';
                        $rows .= '</tr>';
                        if (isset($request->expand) && $request->expand == 'true') {
                            foreach ($department['employee'] as $employeeIndex => $employee) {
                                $employee_per_total_number_customer = $employee['per_total_number_customer'] ?? 0;
                                $employee_per_number_customer_following = $employee['per_number_customer_following'] ?? 0;
                                $employee_per_number_customer_common = $employee['per_number_customer_common'] ?? 0;
                                $employee_per_number_customer_new = $employee['per_total_number_customer'] ?? 0;
                                $employee_per_product_order_quantity = $employee['per_product_order_quantity'] ?? 0;
                                $employee_per_product_order_quantity_value = $employee['per_product_order_quantity_value'] ?? 0;
                                $employee_per_service_order_quantity = $employee['per_service_order_quantity'] ?? 0;
                                $employee_per_service_order_quantity_value = $employee['per_service_order_quantity_value'] ?? 0;
                                $employee_per_total_order_quantity = $employee['per_total_number_customer'] ?? 0;
                                $employee_per_total_order_quantity_value = $employee['per_total_number_customer'] ?? 0;

                                $employee_e_total_number_customer = $employee['e_total_number_customer'] ?? 0;
                                $employee_e_number_customer_following = $employee['e_number_customer_following'] ?? 0;
                                $employee_e_number_customer_common = $employee['e_number_customer_common'] ?? 0;
                                $employee_e_number_customer_new = $employee['e_total_number_customer'] ?? 0;
                                $employee_e_product_order_quantity = $employee['e_product_order_quantity'] ?? 0;
                                $employee_e_product_order_quantity_value = $employee['e_product_order_quantity_value'] ?? 0;
                                $employee_e_service_order_quantity = $employee['e_service_order_quantity'] ?? 0;
                                $employee_e_service_order_quantity_value = $employee['e_service_order_quantity_value'] ?? 0;
                                $employee_e_total_order_quantity = $employee['e_total_number_customer'] ?? 0;
                                $employee_e_total_order_quantity_value = $employee['e_total_number_customer'] ?? 0;

                                $employee_total_number_customer = $employee['total_number_customer'] ?? 0;
                                $employee_number_customer_following = $employee['number_customer_following'] ?? 0;
                                $employee_number_customer_common = $employee['number_customer_common'] ?? 0;
                                $employee_number_customer_new = $employee['total_number_customer'] ?? 0;
                                $employee_product_order_quantity = $employee['product_order_quantity'] ?? 0;
                                $employee_product_order_quantity_value = $employee['product_order_quantity_value'] ?? 0;
                                $employee_service_order_quantity = $employee['service_order_quantity'] ?? 0;
                                $employee_service_order_quantity_value = $employee['service_order_quantity_value'] ?? 0;
                                $employee_total_order_quantity = $employee['total_number_customer'] ?? 0;
                                $employee_total_order_quantity_value = $employee['total_number_customer'] ?? 0;
                                $rows .= '<tr>';
                                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($index + 1) .'.'. ($monthIndex + 1) .'.'. ($companyindex + 1) .'.'. ($departmentIndex + 1).'.'. ($employeeIndex + 1) .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $employee['fullname'] ).'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: left;">KH</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee_total_number_customer != 0 ? formatCurrency($employee_total_number_customer, 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee_number_customer_following != 0 ? formatCurrency($employee_number_customer_following, 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee_number_customer_common != 0 ? formatCurrency($employee_number_customer_common, 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee_number_customer_new != 0 ? formatCurrency($employee_number_customer_new, 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee_product_order_quantity != 0 ? formatCurrency($employee_product_order_quantity, 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee_product_order_quantity_value != 0 ? formatCurrency($employee_product_order_quantity_value, 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee_service_order_quantity != 0 ? formatCurrency($employee_service_order_quantity, 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee_service_order_quantity_value != 0 ? formatCurrency($employee_service_order_quantity_value, 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee_total_order_quantity != 0 ? formatCurrency($employee_total_order_quantity, 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee_total_order_quantity_value != 0 ? formatCurrency($employee_total_order_quantity_value, 2) : '-') .'</td>';
                                $rows .= '</tr>';
                                $rows .= '<tr>';
                                $rows .= '<td style="border: 1px solid black; text-align: left;">TH</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee_e_total_number_customer != 0 ? formatCurrency($employee_e_total_number_customer, 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee_e_number_customer_following != 0 ? formatCurrency($employee_e_number_customer_following, 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee_e_number_customer_common != 0 ? formatCurrency($employee_e_number_customer_common, 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee_e_number_customer_new != 0 ? formatCurrency($employee_e_number_customer_new, 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee_e_product_order_quantity != 0 ? formatCurrency($employee_e_product_order_quantity, 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee_e_product_order_quantity_value != 0 ? formatCurrency($employee_e_product_order_quantity_value, 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee_e_service_order_quantity != 0 ? formatCurrency($employee_e_service_order_quantity, 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee_e_service_order_quantity_value != 0 ? formatCurrency($employee_e_service_order_quantity_value, 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee_e_total_order_quantity != 0 ? formatCurrency($employee_e_total_order_quantity, 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee_e_total_order_quantity_value != 0 ? formatCurrency($employee_e_total_order_quantity_value, 2) : '-') .'</td>';
                                $rows .= '</tr>';
                                $rows .= '<tr>';
                                $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ HT</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee_per_total_number_customer < 100 ? 'color:#c70808' : '').'">'. ($employee_per_total_number_customer != 0 ? formatCurrency($employee_per_total_number_customer, 2) : formatCurrency($employee_per_total_number_customer)) .'%</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee_per_number_customer_following < 100 ? 'color:#c70808' : '').'">'. ($employee_per_number_customer_following != 0 ? formatCurrency($employee_per_number_customer_following, 2) : formatCurrency($employee_per_number_customer_following)) .'%</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee_per_number_customer_common < 100 ? 'color:#c70808' : '').'">'. ($employee_per_number_customer_common != 0 ? formatCurrency($employee_per_number_customer_common, 2) : formatCurrency($employee_per_number_customer_common)) .'%</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee_per_number_customer_new < 100 ? 'color:#c70808' : '').'">'. ($employee_per_number_customer_new != 0 ? formatCurrency($employee_per_number_customer_new, 2) : formatCurrency($employee_per_number_customer_new)) .'%</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee_per_product_order_quantity < 100 ? 'color:#c70808' : '').'">'. ($employee_per_product_order_quantity != 0 ? formatCurrency($employee_per_product_order_quantity, 2) : formatCurrency($employee_per_product_order_quantity)) .'%</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee_per_product_order_quantity_value < 100 ? 'color:#c70808' : '').'">'. ($employee_per_product_order_quantity_value != 0 ? formatCurrency($employee_per_product_order_quantity_value, 2) : formatCurrency($employee_per_product_order_quantity_value)) .'%</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee_per_service_order_quantity < 100 ? 'color:#c70808' : '').'">'. ($employee_per_service_order_quantity != 0 ? formatCurrency($employee_per_service_order_quantity, 2) : formatCurrency($employee_per_service_order_quantity)) .'%</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee_per_service_order_quantity_value < 100 ? 'color:#c70808' : '').'">'. ($employee_per_service_order_quantity_value != 0 ? formatCurrency($employee_per_service_order_quantity_value, 2) : formatCurrency($employee_per_service_order_quantity_value)) .'%</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee_per_total_order_quantity < 100 ? 'color:#c70808' : '').'">'. ($employee_per_total_order_quantity != 0 ? formatCurrency($employee_per_total_order_quantity, 2) : formatCurrency($employee_per_total_order_quantity)) .'%</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee_per_total_order_quantity_value < 100 ? 'color:#c70808' : '').'">'. ($employee_per_total_order_quantity_value != 0 ? formatCurrency($employee_per_total_order_quantity_value, 2) : formatCurrency($employee_per_total_order_quantity_value)) .'%</td>';
                                $rows .= '</tr>';
                            }
                        }
                    }
                }
                }
        }

        $result = '<table style="width: 100%; table-layout: auto; font-size: 12px;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 300px" rowspan="2"><b>Phòng ban/Bộ phận</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>Chỉ tiêu</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>SL khách hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>KH đang theo dõi</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>KH chung</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>KH mới khai thác</b></td>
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
                <tr>
                    <td style="border: 1px solid black; text-align: center" colspan="2" rowspan="3"><b>TỔNG CỘNG</b></td>
                    <td style="border: 1px solid black; text-align: left"><b>KH</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['total_number_customer'] != 0 ? formatCurrency($data['total']['total_number_customer'], 2) : formatCurrency($data['total']['total_number_customer'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['number_customer_following'] != 0 ? formatCurrency($data['total']['number_customer_following'], 2) : formatCurrency($data['total']['number_customer_following'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['number_customer_common'] != 0 ? formatCurrency($data['total']['number_customer_common'], 2) : formatCurrency($data['total']['number_customer_common'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['number_customer_new'] != 0 ? formatCurrency($data['total']['number_customer_new'], 2) : formatCurrency($data['total']['number_customer_new'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['product_order_quantity'] != 0 ? formatCurrency($data['total']['product_order_quantity'], 2) : formatCurrency($data['total']['product_order_quantity'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['product_order_quantity_value'] != 0 ? formatCurrency($data['total']['product_order_quantity_value'], 2) : formatCurrency($data['total']['product_order_quantity_value'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['service_order_quantity'] != 0 ? formatCurrency($data['total']['service_order_quantity'], 2) : formatCurrency($data['total']['service_order_quantity'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['service_order_quantity_value'] != 0 ? formatCurrency($data['total']['service_order_quantity_value'], 2) : formatCurrency($data['total']['service_order_quantity_value'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['total_order_quantity'] != 0 ? formatCurrency($data['total']['total_order_quantity'], 2) : formatCurrency($data['total']['total_order_quantity'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['total_order_quantity_value'] != 0 ? formatCurrency($data['total']['total_order_quantity_value'], 2) : formatCurrency($data['total']['total_order_quantity_value'])) .'</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: left"><b>TH</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_total_number_customer'] != 0 ? formatCurrency($data['total']['e_total_number_customer'], 2) : formatCurrency($data['total']['e_total_number_customer'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_number_customer_following'] != 0 ? formatCurrency($data['total']['e_number_customer_following'], 2) : formatCurrency($data['total']['e_number_customer_following'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_number_customer_common'] != 0 ? formatCurrency($data['total']['e_number_customer_common'], 2) : formatCurrency($data['total']['e_number_customer_common'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_number_customer_new'] != 0 ? formatCurrency($data['total']['e_number_customer_new'], 2) : formatCurrency($data['total']['e_number_customer_new'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_product_order_quantity'] != 0 ? formatCurrency($data['total']['e_product_order_quantity'], 2) : formatCurrency($data['total']['e_product_order_quantity'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_product_order_quantity_value'] != 0 ? formatCurrency($data['total']['e_product_order_quantity_value'], 2) : formatCurrency($data['total']['e_product_order_quantity_value'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_service_order_quantity'] != 0 ? formatCurrency($data['total']['e_service_order_quantity'], 2) : formatCurrency($data['total']['e_service_order_quantity'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_service_order_quantity_value'] != 0 ? formatCurrency($data['total']['e_service_order_quantity_value'], 2) : formatCurrency($data['total']['e_service_order_quantity_value'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_total_order_quantity'] != 0 ? formatCurrency($data['total']['e_total_order_quantity'], 2) : formatCurrency($data['total']['e_total_order_quantity'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_total_order_quantity_value'] != 0 ? formatCurrency($data['total']['e_total_order_quantity_value'], 2) : formatCurrency($data['total']['e_total_order_quantity_value'])) .'</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: left"><b>Tỷ lệ HT</b></td>
                    <td style="border: 1px solid black; text-align: right; '.($data['total']['per_total_number_customer']< 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_total_number_customer'] != 0 ? formatCurrency($data['total']['per_total_number_customer'], 2) : formatCurrency($data['total']['per_total_number_customer'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right; '.($data['total']['per_number_customer_following']< 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_number_customer_following'] != 0 ? formatCurrency($data['total']['per_number_customer_following'], 2) : formatCurrency($data['total']['per_number_customer_following'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right; '.($data['total']['per_number_customer_common']< 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_number_customer_common'] != 0 ? formatCurrency($data['total']['per_number_customer_common'], 2) : formatCurrency($data['total']['per_number_customer_common'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right; '.($data['total']['per_number_customer_new']< 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_number_customer_new'] != 0 ? formatCurrency($data['total']['per_number_customer_new'], 2) : formatCurrency($data['total']['per_number_customer_new'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right; '.($data['total']['per_product_order_quantity']< 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_product_order_quantity'] != 0 ? formatCurrency($data['total']['per_product_order_quantity'], 2) : formatCurrency($data['total']['per_product_order_quantity'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right; '.($data['total']['per_product_order_quantity_value']< 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_product_order_quantity_value'] != 0 ? formatCurrency($data['total']['per_product_order_quantity_value'], 2) : formatCurrency($data['total']['per_product_order_quantity_value'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right; '.($data['total']['per_service_order_quantity']< 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_service_order_quantity'] != 0 ? formatCurrency($data['total']['per_service_order_quantity'], 2) : formatCurrency($data['total']['per_service_order_quantity'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right; '.($data['total']['per_service_order_quantity_value']< 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_service_order_quantity_value'] != 0 ? formatCurrency($data['total']['per_service_order_quantity_value'], 2) : formatCurrency($data['total']['per_service_order_quantity_value'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right; '.($data['total']['per_total_order_quantity']< 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_total_order_quantity'] != 0 ? formatCurrency($data['total']['per_total_order_quantity'], 2) : formatCurrency($data['total']['per_total_order_quantity'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right; '.($data['total']['per_total_order_quantity_value']< 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_total_order_quantity_value'] != 0 ? formatCurrency($data['total']['per_total_order_quantity_value'], 2) : formatCurrency($data['total']['per_total_order_quantity_value'])) .'%</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public static function getProcessMarket($plans, $elements, $condition) {
        $mergedCollection = [];
        // Iterate through the first collection
        foreach ($plans as $item) {
            // Find the corresponding item in the second collection
            $correspondingItem = current(array_filter($elements, function ($item1) use ($item, $condition) {
                return $item1[$condition] === $item[$condition];
            }));
            if ($correspondingItem) {
                if (is_object($item)) {
                    $item = $item->toArray();
                }
                $mergedItem = array_merge($item, $correspondingItem);
                // Lấy SL khách hàng kế hoạch
                $number_customer_following_ary = json_decode($mergedItem['number_customer_following_ary'], true);
                $number_customer_common_ary = json_decode($mergedItem['number_customer_common_ary'], true);
                $number_customer_new_ary = json_decode($mergedItem['number_customer_new_ary'], true);
                $mergedItem['number_customer_following_ary'] = array_values(array_filter(array_unique($number_customer_following_ary),  function($item) {
                    return $item !== null;
                })) ?? [];
                $mergedItem['number_customer_common_ary'] = array_values(array_filter(array_unique($number_customer_common_ary),  function($item) {
                    return $item !== null;
                })) ?? [];
                $mergedItem['number_customer_new_ary'] = array_values(array_filter(array_unique($number_customer_new_ary),  function($item) {
                    return $item !== null;
                })) ?? [];
                 // Lấy số lượng khách hàng thực hiện
                 $e_number_customer_following_ary = $mergedItem['e_number_customer_following_ary'] ?? [];
                 $e_number_customer_common_ary = $mergedItem['e_number_customer_common_ary'] ?? [];
                 $e_number_customer_new_ary = $mergedItem['e_number_customer_new_ary'] ?? [];
                 $e_common_ary = array_diff($e_number_customer_common_ary, $e_number_customer_following_ary);
                 $e_common_ary = array_values($e_common_ary);
                 $mergedItem['e_number_customer_following_ary'] = array_values(array_filter(array_unique($e_number_customer_following_ary),  function($item) {
                    return $item !== null;
                })) ?? [];
                $mergedItem['e_number_customer_common_ary'] = array_values(array_filter(array_unique($e_common_ary),  function($item) {
                    return $item !== null;
                })) ?? [];
                $mergedItem['e_number_customer_new_ary'] = array_values(array_filter(array_unique($e_number_customer_new_ary),  function($item) {
                    return $item !== null;
                })) ?? [];
                // SL Khách hàng
                $mergedItem['e_number_customer_following'] = count($mergedItem['e_number_customer_following_ary']) ?? 0;
                $mergedItem['e_number_customer_common'] =  count($mergedItem['e_number_customer_common_ary']) ?? 0;
                $mergedItem['e_number_customer_new'] =  count($mergedItem['e_number_customer_new_ary']) ?? 0;
                $mergedItem['e_total_number_customer'] = $mergedItem['e_number_customer_following'] + $mergedItem['e_number_customer_common']  + $mergedItem['e_number_customer_new'];
                // SL hợp đồng & giá trị hđ
                $mergedItem['quotations_id'] = $mergedItem['quotations_id'];
                $mergedItem['wr_id'] = $mergedItem['wr_id'];
                $mergedItem['e_product_order_quantity'] = count($mergedItem['quotations_id']) ?? 0;
                $mergedItem['e_product_order_quantity_value'] = $mergedItem['e_product_order_quantity_value'] ?? 0;
                $mergedItem['e_service_order_quantity'] = count($mergedItem['wr_id']) ?? 0;
                $mergedItem['e_service_order_quantity_value'] = $mergedItem['e_service_order_quantity_value'] ?? 0;

                $mergedItem['e_total_order_quantity'] = ($mergedItem['e_product_order_quantity'] ?? 0) + ($mergedItem['e_service_order_quantity'] ?? 0);
                $mergedItem['e_total_order_quantity_value'] = ($mergedItem['e_service_order_quantity_value'] ?? 0) + ($mergedItem['e_product_order_quantity_value'] ?? 0);

                // $number_employee_old = json_decode($mergedItem['number_employee_old_ary'] ?? "[]", true);
                // $mergedItem['number_employee_old_ary'] = array_values(array_filter(array_unique($number_employee_old), function($item) {
                //     return $item !== null;
                // })) ?? [];
               // $mergedItem['total_number_employee'] = count($mergedItem['number_employee_old_ary']) ;

                // % hđ bán hàng
                $per_product_order_quantity_value = ((int) $mergedItem['product_order_quantity_value']) ? ($mergedItem['e_product_order_quantity_value'] / $mergedItem['product_order_quantity_value']) * 100 : 0;
                $mergedItem['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
                $per_product_order_quantity = ((int) $mergedItem['product_order_quantity']) ? ($mergedItem['e_product_order_quantity'] / $mergedItem['product_order_quantity']) * 100 : 0;
                $mergedItem['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
                $per_service_order_quantity = ((int) $mergedItem['service_order_quantity']) ? ($mergedItem['e_service_order_quantity'] / $mergedItem['service_order_quantity']) * 100 : 0;
                
                // % hđ dv
                $mergedItem['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
                $per_service_order_quantity_value = ((int) $mergedItem['service_order_quantity_value']) ? ($mergedItem['e_service_order_quantity_value'] / $mergedItem['service_order_quantity_value']) * 100 : 0;
                $mergedItem['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
                $per_total_order_quantity = ((int) $mergedItem['total_order_quantity']) ? ($mergedItem['e_total_order_quantity'] / $mergedItem['total_order_quantity']) * 100 : 0;
                $mergedItem['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
                $per_total_order_quantity_value = ((int) $mergedItem['total_order_quantity_value']) ? ($mergedItem['e_total_order_quantity_value'] / $mergedItem['total_order_quantity_value']) * 100 : 0;
                $mergedItem['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);
                // % khách hàng
                $per_number_customer_following = ((int) $mergedItem['number_customer_following']) ? ($mergedItem['e_number_customer_following'] / $mergedItem['number_customer_following']) * 100 : 0;
                $mergedItem['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);
                $per_number_customer_common = ((int) $mergedItem['number_customer_common']) ? ($mergedItem['e_number_customer_common'] / $mergedItem['number_customer_common']) * 100 : 0;
                $mergedItem['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);
                $per_number_customer_new = ((int) $mergedItem['number_customer_new']) ? ($mergedItem['e_number_customer_new'] / $mergedItem['number_customer_new']) * 100 : 0;
                $mergedItem['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);
                $per_total_number_customer = ((int) $mergedItem['total_number_customer']) ? ($mergedItem['e_total_number_customer'] / $mergedItem['total_number_customer']) * 100 : 0;
                $mergedItem['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);
            } else {
                $item['e_product_order_quantity_value'] = 0;
                $item['e_product_order_quantity'] = 0;
                $item['e_service_order_quantity_value'] = 0;
                $item['e_service_order_quantity'] = 0;
                $item['e_number_customer_following'] = 0;
                $item['e_number_customer_common'] = 0;
                $item['e_number_customer_new'] = 0;
                $item['e_total_number_customer'] = 0;
                $item['e_total_order_quantity'] = 0;
                $item['e_total_order_quantity_value'] = 0;
                $item['quotations_id'] = [];
                $item['wr_id'] = [];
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
                $per_number_customer_following = ((int) $item['number_customer_following']) ? ($item['e_number_customer_following'] / $item['number_customer_following']) * 100 : 0;
                $item['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);
                $per_number_customer_common = ((int) $item['number_customer_common']) ? ($item['e_number_customer_common'] / $item['number_customer_common']) * 100 : 0;
                $item['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);
                $per_number_customer_new = ((int) $item['number_customer_new']) ? ($item['e_number_customer_new'] / $item['number_customer_new']) * 100 : 0;
                $item['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);
                $per_total_number_customer = ((int) $item['total_number_customer']) ? ($item['e_total_number_customer'] / $item['total_number_customer']) * 100 : 0;
                $item['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);
                // If no corresponding item is found, use the item from the first collection
                $mergedItem = $item;
            }
            // Add the merged item to the merged collection
            $mergedCollection[] = $mergedItem;
        }

        if (is_object($plans)) {
            $plansAry = $plans->toArray();
        } else {
            $plansAry = $plans;
        }

        // $filteredCollection = $elements->filter(function ($item) use ($plans, $condition) {
        //     $departmentId = $item[$condition];
        //     return !$plans->contains($condition, $departmentId);
        // });

        $filteredCollection = array_filter($elements, function ($item) use ($plansAry, $condition) {
            $departmentId = $item[$condition];
            $planIds = array_column($plansAry, $condition);
            return !in_array($departmentId, $planIds);
        });

         // Iterate through the first collection
         foreach ($filteredCollection as $item) {
            if ($item) {
                $item['product_order_quantity'] = 0;
                $item['product_order_quantity_value'] = 0;
                $item['service_order_quantity'] = 0;
                $item['service_order_quantity_value'] = 0;
                $item['total_order_quantity'] = 0;
                $item['total_order_quantity_value'] = 0;
                $item['number_customer_common'] = 0;
                $item['number_customer_new'] = 0;
                $item['number_customer_following'] = 0;
                $item['total_number_customer'] = 0;

                 // Lấy SL khách hàng
                 $e_number_customer_following_ary = $item['e_number_customer_following_ary'] ?? [];
                 $e_number_customer_common_ary = $item['e_number_customer_common_ary'] ?? [];
                 $e_number_customer_new_ary = $item['e_number_customer_new_ary'] ?? [];
                 $e_common_ary = array_diff($e_number_customer_common_ary, $e_number_customer_following_ary);
                 $e_common_ary = array_values($e_common_ary);
                 $item['e_number_customer_following_ary'] = array_values(array_filter(array_unique($e_number_customer_following_ary),  function($item) {
                     return $item !== null;
                 })) ?? [];
                 $item['e_number_customer_common_ary'] = array_values(array_filter(array_unique($e_common_ary),  function($item) {
                     return $item !== null;
                 })) ?? [];
                 $item['e_number_customer_new_ary'] = array_values(array_filter(array_unique($e_number_customer_new_ary),  function($item) {
                     return $item !== null;
                 })) ?? [];
                // Lấy Hợp đồng
                $item['quotations_id'] = $item['quotations_id'];
                $item['wr_id'] = $item['wr_id'];
                $item['e_product_order_quantity'] = count($item['quotations_id']) ?? 0;
                $item['e_product_order_quantity_value'] = $item['e_product_order_quantity_value'] ?? 0;
                $item['e_service_order_quantity'] = count($item['wr_id']) ?? 0;
                $item['e_service_order_quantity_value'] = $item['e_service_order_quantity_value'] ?? 0;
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
                $per_number_customer_following = ((int) $item['number_customer_following']) ? ($item['e_number_customer_following'] / $item['number_customer_following']) * 100 : 0;
                $item['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);
                $per_number_customer_common = ((int) $item['number_customer_common']) ? ($item['e_number_customer_common'] / $item['number_customer_common']) * 100 : 0;
                $item['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);
                $per_number_customer_new = ((int) $item['number_customer_new']) ? ($item['e_number_customer_new'] / $item['number_customer_new']) * 100 : 0;
                $item['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);
                $per_total_number_customer = ((int) $item['total_number_customer']) ? ($item['e_total_number_customer'] / $item['total_number_customer']) * 100 : 0;
                $item['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);
                $mergedItem = $item;
                // Add the merged item to the merged collection
                $mergedCollection[] = $mergedItem;
            }
        }
        return $mergedCollection;
    }

    public static function getProcessMarketParent($elmp, $ary, $type = 1) {
        if ($elmp->count() > 0) {
            $co = $elmp->first();
            $number_customer_following_ary = json_decode($ary['number_customer_following_ary'] ?? [], true);
            $number_customer_common_ary = json_decode($ary['number_customer_common_ary'] ?? [], true);
            $number_customer_new_ary = json_decode($ary['number_customer_new_ary'] ?? [], true);

            $ary['number_customer_following_ary'] = array_values(array_filter(array_unique($number_customer_following_ary), function($item) {
                return $item !== null;
            })) ?? [];
            $ary['number_customer_common_ary'] = array_values(array_filter(array_unique($number_customer_common_ary), function($item) {
                return $item !== null;
            })) ?? [];
            $ary['number_customer_new_ary'] = array_values(array_filter(array_unique($number_customer_new_ary), function($item) {
                return $item !== null;
            })) ?? [];
            $ary['number_customer_following'] = count($ary['number_customer_following_ary']);
            $ary['number_customer_common'] = count($ary['number_customer_common_ary']);
            $ary['number_customer_new'] = count($ary['number_customer_new_ary']);
            $ary['total_number_customer'] = $ary['number_customer_following'] + $ary['number_customer_new'] + $ary['number_customer_common'];
            $ary['e_product_order_quantity_value'] = $co['e_product_order_quantity_value'] ?? 0;
            $ary['e_product_order_quantity'] = $co['e_product_order_quantity'] ?? 0;
            $ary['e_service_order_quantity_value'] = $co['e_service_order_quantity_value'] ?? 0;
            $ary['e_service_order_quantity'] = $co['e_service_order_quantity'] ?? 0;
            $ary['e_total_order_quantity'] = ($co['e_product_order_quantity'] ?? 0) + ($co['e_service_order_quantity'] ?? 0);
            $ary['e_total_order_quantity_value'] = ($co['e_service_order_quantity_value'] ?? 0) + ($co['e_product_order_quantity_value'] ?? 0);
            $ary['e_number_customer_following'] = 0;
            $ary['e_number_customer_common'] = 0;
            $ary['e_number_customer_new'] = 0;
            $ary['e_total_number_customer'] = 0;
            $ary['quotations_id'] = $co['quotations_id'];
            $ary['wr_id'] = $co['wr_id'];
            if ($type != 1) {
                $ary['quotations_id'] = [];
                $ary['wr_id'] = [];
                $ary['e_number_customer_following_ary'] = $co['e_number_customer_following_ary'] ?? [];
                $ary['e_number_customer_common_ary'] = $co['e_number_customer_common_ary'] ?? [];
                $ary['e_number_customer_new_ary'] = $co['e_number_customer_new_ary'] ?? [];
                $ary['e_number_customer_following'] = $co['e_number_customer_following'] ?? 0;
                $ary['e_number_customer_common'] = $co['e_number_customer_common'];
                $ary['e_number_customer_new'] = $co['e_number_customer_new'];
                $ary['e_total_number_customer'] = $co['e_number_customer_following'] + $co['e_number_customer_common'] + $co['e_number_customer_new'];
                // TÍnh phần trăm
                $per_number_customer_following = ((int) $ary['number_customer_following']) ? ($ary['e_number_customer_following'] / $ary['number_customer_following']) * 100 : 0;
                $ary['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);
                $per_number_customer_common = ((int) $ary['number_customer_common']) ? ($ary['e_number_customer_common'] / $ary['number_customer_common']) * 100 : 0;
                $ary['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);
                $per_number_customer_new = ((int) $ary['number_customer_new']) ? ($ary['e_number_customer_new'] / $ary['number_customer_new']) * 100 : 0;
                $ary['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);
                $per_total_number_customer = ((int) $ary['total_number_customer']) ? ($ary['e_total_number_customer'] / $ary['total_number_customer']) * 100 : 0;
                $ary['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);
            }
            // Tính %
            $per_product_order_quantity_value = ((int) $ary['product_order_quantity_value']) ? ($ary['e_product_order_quantity_value'] / $ary['product_order_quantity_value']) * 100 : 0;
            $ary['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
            $per_product_order_quantity = ((int) $ary['product_order_quantity']) ? ($ary['e_product_order_quantity'] / $ary['product_order_quantity']) * 100 : 0;
            $ary['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
            $per_service_order_quantity = ((int) $ary['service_order_quantity']) ? ($ary['e_service_order_quantity'] / $ary['service_order_quantity']) * 100 : 0;
            $ary['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
            $per_service_order_quantity_value = ((int) $ary['service_order_quantity_value']) ? ($ary['e_service_order_quantity_value'] / $ary['service_order_quantity_value']) * 100 : 0;
            $ary['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
            $per_total_order_quantity = ((int) $ary['total_order_quantity']) ? ($ary['e_total_order_quantity'] / $ary['total_order_quantity']) * 100 : 0;
            $ary['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
            $per_total_order_quantity_value = ((int) $ary['total_order_quantity_value']) ? ($ary['e_total_order_quantity_value'] / $ary['total_order_quantity_value']) * 100 : 0;
            $ary['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);
        } else {
            $ary['e_product_order_quantity_value'] = 0;
            $ary['e_product_order_quantity'] = 0;
            $ary['e_service_order_quantity_value'] = 0;
            $ary['e_service_order_quantity'] = 0;
            $ary['e_number_customer_following'] = 0;
            $ary['e_number_customer_common'] = 0;
            $ary['e_number_customer_new'] = 0;
            $ary['e_total_number_customer'] = 0;
            $ary['e_total_order_quantity'] = 0;
            $ary['e_total_order_quantity_value'] = 0;
            $ary['quotations_id'] = [];
            $ary['wr_id'] = [];
            if ($type != 1) {
                $ary['e_number_customer_following'] = 0;
                $ary['e_number_customer_common'] = 0;
                $ary['e_number_customer_new'] = 0;
                $ary['e_total_number_customer'] = 0;
                $ary['e_number_customer_following_ary'] = [];
                $ary['e_number_customer_common_ary'] = [];
                $ary['e_number_customer_new_ary'] = [];
                $ary['quotations_id'] = [];
                $ary['wr_id'] = [];
                // Tính phần trăm
                $per_product_order_quantity_value = ((int) $ary['product_order_quantity_value']) ? ($ary['e_product_order_quantity_value'] / $ary['product_order_quantity_value']) * 100 : 0;
                $ary['per_product_order_quantity_value'] = $per_product_order_quantity_value == (int) $per_product_order_quantity_value ? sprintf('%d', $per_product_order_quantity_value) : sprintf('%.2f', $per_product_order_quantity_value);
                $per_product_order_quantity = ((int) $ary['product_order_quantity']) ? ($ary['e_product_order_quantity'] / $ary['product_order_quantity']) * 100 : 0;
                $ary['per_product_order_quantity'] = $per_product_order_quantity == (int) $per_product_order_quantity ? sprintf('%d', $per_product_order_quantity) : sprintf('%.2f', $per_product_order_quantity);
                $per_service_order_quantity = ((int) $ary['service_order_quantity']) ? ($ary['e_service_order_quantity'] / $ary['service_order_quantity']) * 100 : 0;
                $ary['per_service_order_quantity'] = $per_service_order_quantity == (int) $per_service_order_quantity ? sprintf('%d', $per_service_order_quantity) : sprintf('%.2f', $per_service_order_quantity);
                $per_service_order_quantity_value = ((int) $ary['service_order_quantity_value']) ? ($ary['e_service_order_quantity_value'] / $ary['service_order_quantity_value']) * 100 : 0;
                $ary['per_service_order_quantity_value'] = $per_service_order_quantity_value == (int) $per_service_order_quantity_value ? sprintf('%d', $per_service_order_quantity_value) : sprintf('%.2f', $per_service_order_quantity_value);
                $per_total_order_quantity = ((int) $ary['total_order_quantity']) ? ($ary['e_total_order_quantity'] / $ary['total_order_quantity']) * 100 : 0;
                $ary['per_total_order_quantity'] = $per_total_order_quantity == (int) $per_total_order_quantity ? sprintf('%d', $per_total_order_quantity) : sprintf('%.2f', $per_total_order_quantity);
                $per_total_order_quantity_value = ((int) $ary['total_order_quantity_value']) ? ($ary['e_total_order_quantity_value'] / $ary['total_order_quantity_value']) * 100 : 0;
                $ary['per_total_order_quantity_value'] = $per_total_order_quantity_value == (int) $per_total_order_quantity_value ? sprintf('%d', $per_total_order_quantity_value) : sprintf('%.2f', $per_total_order_quantity_value);
                $per_number_customer_following = ((int) $ary['number_customer_following']) ? ($ary['e_number_customer_following'] / $ary['number_customer_following']) * 100 : 0;
                $ary['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);
                $per_number_customer_common = ((int) $ary['number_customer_common']) ? ($ary['e_number_customer_common'] / $ary['number_customer_common']) * 100 : 0;
                $ary['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);
                $per_number_customer_new = ((int) $ary['number_customer_new']) ? ($ary['e_number_customer_new'] / $ary['number_customer_new']) * 100 : 0;
                $ary['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);
                $per_total_number_customer = ((int) $ary['total_number_customer']) ? ($ary['e_total_number_customer'] / $ary['total_number_customer']) * 100 : 0;
                $ary['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);
            }
        }
        return $ary;
    }

    public static function getDataFollowGroup($data, $province = null, $month = null, $department = null) {
        $result = [
            'provinceData' => [],
            'monthData' => [],
            'departmentData' => []
        ];
        foreach ($data as $item) {
            if ($department) {
                // Tạo key nhóm dựa trên province_id, company_id và department_id
                $groupKey = $item['province_id'] . '-' . $item['month'] . '-' . $item['department_id'];
                
                if (!array_key_exists($groupKey, $result['departmentData'])) {
                    // Nếu chưa tồn tại, thêm mới vào grouped
                    $result['departmentData'][$groupKey] = [
                        "province_id" => $item['province_id'],
                        "company_id" => $item['company_id'],
                        "created_by" => $item['created_by'],
                        "department_id" => $item['department_id'],
                        "year" => $item['year'],
                        "month" => $item['month'],
                        "name" => $item['name'],
                        "quotations_id" => array_filter($item['quotations_id'] ?? []),
                        "wr_id" => array_filter($item['wr_id'] ?? []),
                        "e_product_order_quantity" =>  count($item['quotations_id']) ?? 0,
                        "e_product_order_quantity_value" =>  $item['e_product_order_quantity_value'],
                        "e_service_order_quantity" =>  count($item['wr_id']) ?? 0,
                        "e_service_order_quantity_value" =>  $item['e_service_order_quantity_value'],
                        "e_number_customer_following_ary" => array_filter($item['e_number_customer_following_ary']),
                        "e_number_customer_common_ary" => array_filter($item['e_number_customer_common_ary']),
                        "e_number_customer_new_ary" => array_filter($item['e_number_customer_new_ary']),
                    ];
                } else {
                    // Nếu đã tồn tại, gộp dữ liệu
                    $existing = $result['departmentData'][$groupKey];
                    $result['departmentData'][$groupKey] = [
                        "province_id" => $existing['province_id'],
                        "company_id" => $existing['company_id'],
                        "created_by" => $existing['created_by'],
                        "department_id" => $existing['department_id'],
                        "year" => $item['year'],
                        "month" => $item['month'],
                        "name" => $existing['name'],
                        "quotations_id" => array_unique(array_merge($existing['quotations_id'], array_filter($item['quotations_id']))),
                        "wr_id" => array_unique(array_merge($existing['wr_id'], array_filter($item['wr_id'] ?? []))),
                        "e_product_order_quantity" => $existing['e_product_order_quantity'] + count($item['quotations_id']),
                        "e_product_order_quantity_value" => $existing['e_product_order_quantity_value'] + $item['e_product_order_quantity_value'],
                        "e_service_order_quantity" => $existing['e_service_order_quantity'] + count($item['wr_id']),
                        "e_service_order_quantity_value" => $existing['e_service_order_quantity_value'] + $item['e_service_order_quantity_value'],
                        "e_number_customer_following_ary" => array_unique(array_merge($existing['e_number_customer_following_ary'], array_filter($item['e_number_customer_following_ary']))),
                        "e_number_customer_common_ary" => array_unique(array_merge($existing['e_number_customer_common_ary'], array_filter($item['e_number_customer_common_ary']))),
                        "e_number_customer_new_ary" => array_unique(array_merge($existing['e_number_customer_new_ary'], array_filter($item['e_number_customer_new_ary']))),
                    ];
                }
            }
             
            if ($month) {
                // Tạo key nhóm dựa trên month
                $groupKey = $item['province_id'] . '-' . $item['month'];
                if (!array_key_exists($groupKey, $result['monthData'])) {
                    // Nếu chưa tồn tại, thêm mới vào grouped
                    $result['monthData'][$groupKey] = [
                        "name" => $item['company_name'],
                        "province_id" => $item['province_id'],
                        "company_id" => $item['company_id'],
                        "created_by" => $item['created_by'],
                        "department_id" => $item['department_id'],
                        "year" => $item['year'],
                        "month" => $item['month'],
                        "quotations_id" => array_filter($item['quotations_id'] ?? []),
                        "wr_id" => array_filter($item['wr_id'] ?? []),
                        "e_product_order_quantity" =>  count($item['quotations_id']) ?? 0,
                        "e_product_order_quantity_value" =>  $item['e_product_order_quantity_value'],
                        "e_service_order_quantity" =>  count($item['wr_id']) ?? 0,
                        "e_service_order_quantity_value" =>  $item['e_service_order_quantity_value'],
                        "e_number_customer_following_ary" => array_filter($item['e_number_customer_following_ary']),
                        "e_number_customer_common_ary" => array_filter($item['e_number_customer_common_ary']),
                        "e_number_customer_new_ary" => array_filter($item['e_number_customer_new_ary']),
                    ];
                } else {
                    // Nếu đã tồn tại, gộp dữ liệu
                    $existing = $result['monthData'][$groupKey];
    
                    $result['monthData'][$groupKey] = [
                        "name" => $existing['name'],
                        "province_id" => $existing['province_id'],
                        "company_id" => $existing['company_id'],
                        "created_by" => $existing['created_by'],
                        "department_id" => $existing['department_id'],
                        "year" => $item['year'],
                        "month" => $item['month'],
                        "quotations_id" => array_unique(array_merge($existing['quotations_id'], array_filter($item['quotations_id']))),
                        "wr_id" => array_unique(array_merge($existing['wr_id'], array_filter($item['wr_id']))),
                        "e_product_order_quantity" => $existing['e_product_order_quantity'] + count($item['quotations_id']),
                        "e_product_order_quantity_value" => $existing['e_product_order_quantity_value'] + $item['e_product_order_quantity_value'],
                        "e_service_order_quantity" => $existing['e_service_order_quantity'] + count($item['wr_id']),
                        "e_service_order_quantity_value" => $existing['e_service_order_quantity_value'] + $item['e_service_order_quantity_value'],
                        "e_number_customer_following_ary" => array_unique(array_merge($existing['e_number_customer_following_ary'], array_filter($item['e_number_customer_following_ary']))),
                        "e_number_customer_common_ary" => array_unique(array_merge($existing['e_number_customer_common_ary'], array_filter($item['e_number_customer_common_ary']))),
                        "e_number_customer_new_ary" => array_unique(array_merge($existing['e_number_customer_new_ary'], array_filter($item['e_number_customer_new_ary']))),
                    ];
                }
            }

            if ($province) {
                // Tạo key nhóm dựa trên province_id
                $groupKey = $item['province_id'];
                if (!array_key_exists($groupKey, $result['provinceData'])) {
                    // Nếu chưa tồn tại, thêm mới vào grouped
                    $result['provinceData'][$groupKey] = [
                        "province_name" => $item['province_name'],
                        "province_id" => $item['province_id'],
                        "company_id" => $item['company_id'],
                        "created_by" => $item['created_by'],
                        "department_id" => $item['department_id'],
                        "year" => $item['year'],
                        "month" => $item['month'],
                        "quotations_id" => array_filter($item['quotations_id'] ?? []),
                        "wr_id" => array_filter($item['wr_id'] ?? []),
                        "e_product_order_quantity" =>  count($item['quotations_id']) ?? 0,
                        "e_product_order_quantity_value" =>  $item['e_product_order_quantity_value'],
                        "e_service_order_quantity" =>  count($item['wr_id']) ?? 0,
                        "e_service_order_quantity_value" =>  $item['e_service_order_quantity_value'],
                        "e_number_customer_following_ary" => array_filter($item['e_number_customer_following_ary']),
                        "e_number_customer_common_ary" => array_filter($item['e_number_customer_common_ary']),
                        "e_number_customer_new_ary" => array_filter($item['e_number_customer_new_ary']),
                    ];
                } else {
                    // Nếu đã tồn tại, gộp dữ liệu
                    $existing = $result['provinceData'][$groupKey];
    
                    $result['provinceData'][$groupKey] = [
                        "province_name" => $existing['province_name'],
                        "province_id" => $existing['province_id'],
                        "company_id" => $existing['company_id'],
                        "created_by" => $existing['created_by'],
                        "department_id" => $existing['department_id'],
                        "year" => $item['year'],
                        "month" => $item['month'],
                        "quotations_id" => array_unique(array_merge($existing['quotations_id'], array_filter($item['quotations_id']))),
                        "wr_id" => array_unique(array_merge($existing['wr_id'], array_filter($item['wr_id']))),
                        "e_product_order_quantity" => $existing['e_product_order_quantity'] + count($item['quotations_id']),
                        "e_product_order_quantity_value" => $existing['e_product_order_quantity_value'] + $item['e_product_order_quantity_value'],
                        "e_service_order_quantity" => $existing['e_service_order_quantity'] + count($item['wr_id']),
                        "e_service_order_quantity_value" => $existing['e_service_order_quantity_value'] + $item['e_service_order_quantity_value'],
                        "e_number_customer_following_ary" => array_unique(array_merge($existing['e_number_customer_following_ary'], array_filter($item['e_number_customer_following_ary']))),
                        "e_number_customer_common_ary" => array_unique(array_merge($existing['e_number_customer_common_ary'], array_filter($item['e_number_customer_common_ary']))),
                        "e_number_customer_new_ary" => array_unique(array_merge($existing['e_number_customer_new_ary'], array_filter($item['e_number_customer_new_ary']))),
                    ];
                }
            }
        }
        return $result;
    }
}

