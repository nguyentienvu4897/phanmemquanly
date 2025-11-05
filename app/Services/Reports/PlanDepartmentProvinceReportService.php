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

class PlanDepartmentProvinceReportService {

    public static function getPlanDepartmentReportSearchData($request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận'),
        ];
        // Get Market Plan
        $marketPlanProvince = self::getMarketPlanProvince($request, $permissions);
        $marketPlanCompany = self::getMarketPlanProvinceCompany($request, $permissions);
        $marketPlanDepartment = self::getMarketPlanProvinceDepartment($request, $permissions);
        $marketPlanEmpl = self::getMarketPlanProvinceEmployee($request, $permissions);
        $employee = new Collection();
        $approveTime =  (count($marketPlanCompany) > 0) ? $marketPlanCompany[0]['approved_time'] : Carbon::now()->startOfYear()->format('Y-m-d');
        self::getMarketEmplementProvinceEmployee($employee, $request, $permissions, $approveTime);
        $result = self::getDataFollowGroup($employee, true, true, true);
        $departmentData =  array_values($result['departmentData']);
        $companyData =  array_values($result['companyData']);
        $provinceData =  array_values($result['provinceData']);

        $datas = static::getProcessMarket($marketPlanProvince, $provinceData, 'province_id');
        // Mapping datas
        $datas = array_map(function ($province) use ($marketPlanCompany, $marketPlanDepartment, $marketPlanEmpl, $companyData, $departmentData, $employee) {
            // Chuyển mảng thành mảng thuần
            $company_ary = $marketPlanCompany->toArray();
            // Lọc theo company_id
            $el_plan = array_filter($company_ary, function ($item) use ($province) {
                return $item['province_id'] === $province['province_id'] &&
                    $item['company_id'] === $province['company_id'];
            });
            $el_plan = array_values($el_plan);
            $el_elmt = array_filter($companyData, function ($item) use ($province) {
                return $item['province_id'] === $province['province_id'] &&
                $item['company_id'] === $province['company_id'];
            });
            $el_elmt = array_values($el_elmt);
            $company_after = static::getProcessMarket($el_plan, $el_elmt, 'company_id');
            $province['company'] = $company_after;
            // Tiến hành xử lý với mảng 'nhân viên'
            $province['company'] = array_map(function ($company) use ($marketPlanDepartment, $marketPlanEmpl, $departmentData, $employee) {
                // Chuyển mảng salesPlanCustomerGroupCustomer thành mảng thuần
                $department_ary = $marketPlanDepartment->toArray();
                // Lọc theo company_id
                $el_plan = array_filter($department_ary, function ($item) use ($company) {
                    return $item['province_id'] === $company['province_id'] &&
                        $item['company_id'] === $company['company_id'];
                });
                $el_plan = array_values($el_plan);
                $el_elmt = array_filter($departmentData, function ($item) use ($company) {
                    return $item['province_id'] === $company['province_id'] &&
                        $item['company_id'] === $company['company_id'];
                });
                $el_elmt = array_values($el_elmt);
                $department_after_ary = static::getProcessMarket($el_plan, $el_elmt, 'department_id');
                $company['department'] = $department_after_ary;
                $company['department'] = array_map(function ($de) use ($marketPlanEmpl, $employee) {
                    $employee_arys = $marketPlanEmpl->toArray();
                    $employee = $employee->toArray();
        
                    // Lọc theo company_id và department_id
                    $el_plan = array_filter($employee_arys, function ($item) use ($de) {
                        return  $item['province_id'] === $de['province_id'] && 
                            $item['company_id'] === $de['company_id'] &&
                            $item['department_id'] === $de['department_id'];
                    });
                    $el_plan = array_values($el_plan);
                    $el_elmt = array_filter($employee, function ($item) use ($de) {
                        return $item['province_id'] === $de['province_id'] &&
                            $item['company_id'] === $de['company_id'] &&
                            $item['department_id'] === $de['department_id'];
                    });
                    $el_elmt = array_values($el_elmt);
        
                    $eml_after_ary = static::getProcessMarket($el_plan, $el_elmt, 'created_by');
                    $de['employee'] = $eml_after_ary;
                    return $de;
                }, $company['department']);
                return $company;
        
            }, $province['company']);
        
            return $province;
        }, $datas);
        return $datas;
    }

    public static function getPlanDepartmentPermissionReportSearchData($request)
    {
        $datas = self::getPlanDepartmentReportSearchData($request);

        foreach ($datas as &$prov) {
            if (!empty($prov['company'])) {
                $company = reset($prov['company']);
                $department = $company['department'] ?? null;
                unset($prov['company']);
                $prov['department'] = $department;
            }
        }
        unset($prov);
        return $datas;
    }

    public static function getPlanEmployeePermissionReportSearchData($request)
    {
        $datas = self::getPlanDepartmentPermissionReportSearchData($request);
        foreach ($datas as &$prov) {
            if (!empty($prov['department'])) {
                $department = reset($prov['department']);
                $employee = $department['employee'] ?? null;
                unset($prov['department']);
                $prov['employee'] = $employee;
            }
        }
        unset($prov);
        return $datas;
    }

    public static function getMarketEmplementProvince(&$province, $request, $permissions, $company_id) {
        // Firm quotations
        $firm_quotations = FirmQuotation::fromSub(function($query) use ($request, $permissions, $company_id) {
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
            $query = $query->groupBy('c.province_id');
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

        $wr_quotations = WrServiceQuotation::fromSub(function($query) use ($request, $permissions, $company_id) {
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

    public static function getMarketEmplementProvinceCompany(&$company, $request, $permissions, $company_id, $approved_time) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        // Firm quotations
        $firm_quotations = FirmQuotation::fromSub(function($query) use ($request, $permissions, $approved_time, $company_id) {
            $query->from('firm_quotations as f')
                ->select(
                    'f.company_id',
                    'c.province_id',
                    DB::raw('JSON_ARRAYAGG(f.id) as quotations_id'),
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
                ->where('f.company_id', $company_id);
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy([
                'f.company_id',
                'c.province_id'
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
            $item['e_number_customer_new_ary'] = array_values(array_filter(array_unique($e_number_customer_new), function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_new'] = count($item['e_number_customer_new_ary']);
            $item['e_service_order_quantity_value'] = 0;
            $item['e_service_order_quantity'] = 0;

            $company->push(collect($item));
        }

        $wr_quotations = WrServiceQuotation::fromSub(function($query) use ($request, $permissions, $approved_time, $company_id) {
            $query->from('wr_service_quotations as f')
                ->select(
                    'f.company_id',
                    'c.province_id',
                    DB::raw('JSON_ARRAYAGG(f.id) as wr_id'),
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
                ->where('f.company_id', $company_id);
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy([
                'f.company_id',
                'c.province_id'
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
    }

    public static function getMarketEmplementProvinceDepartment(&$department, $request, $permissions, $company_id, $approved_time) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        // Firm quotations
        $firm_quotations = FirmQuotation::fromSub(function($query) use ($request, $permissions, $approved_time, $company_id) {
            $query->from('firm_quotations as f')
                ->select(
                    'c.province_id',
                    'f.company_id',
                    'f.department_id',
                    'departments.name',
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
            $item['e_service_order_quantity_value'] = 0;
            $item['e_service_order_quantity'] = 0;
            $department->push(collect($item));
        }

        $wr_quotations = WrServiceQuotation::fromSub(function($query) use ($request, $permissions, $approved_time, $company_id) {
            $query->from('wr_service_quotations as f')
                ->select(
                    'f.company_id',
                    'f.department_id',
                    'c.province_id',
                    'departments.name',
                    DB::raw('JSON_ARRAYAGG(f.id) as wr_id'),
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
            self::pushDatasDepartment($department, $item);
        }
        return;
    }

    public static function getMarketEmplementProvinceEmployee(&$employee, $request, $permissions, $approved_time) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        // Firm quotations
        $firm_quotations = FirmQuotation::fromSub(function($query) use ($request, $permissions, $approved_time) {
            $query->from('firm_quotations as f')
                ->select(
                    'f.company_id',
                    'f.department_id',
                    'f.created_by',
                    'ef.fullname',
                    'c.province_id',
                    'departments.name',
                    'co.name as company_name',
                    'p.name as province_name',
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

        $wr_quotations = WrServiceQuotation::fromSub(function($query) use ($request, $permissions, $approved_time) {
            $query->from('wr_service_quotations as f')
                ->select(
                    'f.company_id',
                    'f.department_id',
                    'f.created_by',
                    'c.province_id',
                    'ef.fullname',
                    'departments.name',
                    'co.name as company_name',
                    'p.name as province_name',
                    DB::raw('JSON_ARRAYAGG(f.id) as wr_id'),
                    DB::raw('SUM(f.total_after_vat) as e_service_order_quantity_value'),
                    DB::raw('COUNT(f.id) as e_service_order_quantity'),

                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND f.approved_time < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_following_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND f.approved_time > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_common_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN c.created_at > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN f.customer_id END) as e_number_customer_new_ary')
                )
                ->join('customers as c', 'f.customer_id', '=', 'c.id')
                ->leftJoin('employees as e', 'e.id', '=', 'f.created_by')
                ->leftJoin('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
                ->join('departments', 'departments.id', '=', 'f.department_id')
                ->join('provinces as p', 'p.id', '=', 'c.province_id')
                ->join('companies as co', 'co.id', '=', 'f.company_id')
                ->where(function($q) {
                    $q->where('f.status', WrServiceQuotation::STATUS_QUOTATION_APPROVED)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_HAS_CONTRACT)
                        ->orWhere('f.status', WrServiceQuotation::STATUS_QUOTATION_INVALID);
                });
            $query = self::elementFilterSearch($request, $permissions, $query);
            $query = $query->groupBy([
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

    public static function getMarketPlanProvince($request, $permissions) {
        //$sortColumn = $request->sortColumn ?? 'province_id';
        $sortColumn = 'province_name';
        $order = 'ASC';
        return MarketCompanyPlan::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'p.province_id',
                'p.province_name',
                'c.created_at',
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NOT NULL THEN cu.customer_id END) AS number_customer_following_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NULL THEN cu.customer_id END) AS number_customer_common_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NULL THEN cu.customer_name END) AS number_customer_new_ary'),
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

    public static function getMarketPlanProvinceCompany($request, $permissions) {
        $sortColumn = 'province_id';
        $order = $request->sortOrder ?? 'DESC';
        return MarketCompanyPlan::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'c.company_id',
                'companies.name',
                'c.approved_time',
                'p.province_id',
                'c.created_at',
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NOT NULL THEN cu.customer_id END) AS number_customer_following_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NULL THEN cu.customer_id END) AS number_customer_common_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NULL THEN cu.customer_name END) AS number_customer_new_ary'),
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
                'c.company_id',
                'p.province_id'
            ]);
        }, 'sub')
        ->select(['*', DB::raw('number_customer_common + number_customer_new + number_customer_following AS total_number_customer')])
        //->orderBy($sortColumn, $order)
        ->get();
    }

    public static function getMarketPlanProvinceDepartment($request, $permissions) {
        $sortColumn = 'province_id';
        $order = $request->sortOrder ?? 'DESC';
        return MarketDepartmentPlan::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'c.company_id',
                'd.department_id',
                'departments.name',
                'c.created_at',
                'c.approved_time',
                'p.province_id',
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NOT NULL THEN cu.customer_id END) AS number_customer_following_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NULL THEN cu.customer_id END) AS number_customer_common_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NULL THEN cu.customer_name END) AS number_customer_new_ary'),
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
                'd.department_id',
                'c.company_id',
                'p.province_id'
            ]);
        }, 'sub')
        ->select(['*', DB::raw('number_customer_common + number_customer_new + number_customer_following AS total_number_customer')])
       // ->orderBy($sortColumn, $order)
        ->get();
    }

    public static function getMarketPlanProvinceEmployee($request, $permissions) {
        $sortColumn =  'province_id';
        $order = $request->sortOrder ?? 'DESC';
        return MarketDepartmentPlan::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'c.company_id',
                'e.created_by',
                'd.department_id',
                'ef.fullname',
                'c.approved_time',
                'p.province_id',
                'c.created_at',
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NOT NULL THEN cu.customer_id END) AS number_customer_following_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contract IS NULL THEN cu.customer_id END) AS number_customer_common_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NULL THEN cu.customer_name END) AS number_customer_new_ary'),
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
                'c.company_id',
                'p.province_id'
            ]);
        }, 'sub')
        ->select(['*', DB::raw('number_customer_common + number_customer_new + number_customer_following AS total_number_customer')])
        //->orderBy($sortColumn, $order)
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

        if ($request->province_id) {
            $query->whereIn('c.province_id', $request->province_id);
        }
        return $query;
    }

    public static function pushDatasProvince(&$province, $item) {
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

    public static function pushDatasCompany(&$company, $item) {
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

    public static function pushDatasDepartment(&$department, $item) {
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

    public static function pushDatasEmployee(&$employee, $item) {
        $co = $employee->where('company_id', $item['company_id'])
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
        foreach ($data['data'] as $key => $province) {
            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. ($key + 1) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $province['province_name']). '</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;"><b>KH</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province['total_number_customer'] != 0 ? formatCurrency($province['total_number_customer'], 2) : formatCurrency($province['total_number_customer'])) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province['number_customer_following'] != 0 ? formatCurrency($province['number_customer_following'], 2) : formatCurrency($province['number_customer_following'])) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province['number_customer_common'] != 0 ? formatCurrency($province['number_customer_common'], 2) : formatCurrency($province['number_customer_common'])) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province['number_customer_new'] != 0 ? formatCurrency($province['number_customer_new'], 2) : formatCurrency($province['number_customer_new'])) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province['product_order_quantity'] != 0 ? formatCurrency($province['product_order_quantity'], 2) : formatCurrency($province['product_order_quantity'])) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province['product_order_quantity_value'] != 0 ? formatCurrency($province['product_order_quantity_value'], 2) : formatCurrency($province['product_order_quantity_value'])) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province['service_order_quantity'] != 0 ? formatCurrency($province['service_order_quantity'], 2) : formatCurrency($province['service_order_quantity'])) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province['service_order_quantity_value'] != 0 ? formatCurrency($province['service_order_quantity_value'], 2) : formatCurrency($province['service_order_quantity_value'])) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province['total_order_quantity'] != 0 ? formatCurrency($province['total_order_quantity'], 2) : formatCurrency($province['total_order_quantity'])) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province['total_order_quantity_value'] != 0 ? formatCurrency($province['total_order_quantity_value'], 2) : formatCurrency($province['total_order_quantity_value'])) .'</b></td>';
            $rows .= '</tr>';
            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black; text-align: left;"><b>TH</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province['e_total_number_customer'] != 0 ? formatCurrency($province['e_total_number_customer'], 2) : formatCurrency($province['e_total_number_customer'])) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province['e_number_customer_following'] != 0 ? formatCurrency($province['e_number_customer_following'], 2) : formatCurrency($province['e_number_customer_following'])) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province['e_number_customer_common'] != 0 ? formatCurrency($province['e_number_customer_common'], 2) : formatCurrency($province['e_number_customer_common'])) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province['e_number_customer_new'] != 0 ? formatCurrency($province['e_number_customer_new'], 2) : formatCurrency($province['e_number_customer_new'])) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province['e_product_order_quantity'] != 0 ? formatCurrency($province['e_product_order_quantity'], 2) : formatCurrency($province['e_product_order_quantity'])) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province['e_product_order_quantity_value'] != 0 ? formatCurrency($province['e_product_order_quantity_value'], 2) : formatCurrency($province['e_product_order_quantity_value'])) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province['e_service_order_quantity'] != 0 ? formatCurrency($province['e_service_order_quantity'], 2) : formatCurrency($province['e_service_order_quantity'])) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province['e_service_order_quantity_value'] != 0 ? formatCurrency($province['e_service_order_quantity_value'], 2) : formatCurrency($province['e_service_order_quantity_value'])) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province['e_total_order_quantity'] != 0 ? formatCurrency($province['e_total_order_quantity'], 2) : formatCurrency($province['e_total_order_quantity'])) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($province['e_total_order_quantity_value'] != 0 ? formatCurrency($province['e_total_order_quantity_value'], 2) : formatCurrency($province['e_total_order_quantity_value'])) .'</b></td>';
            $rows .= '</tr>';
            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ HT</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right; '.($province['per_total_number_customer'] < 100 ? 'color:#c70808' : '').'"><b>'. ($province['per_total_number_customer'] != 0 ? formatCurrency($province['per_total_number_customer'], 2) : formatCurrency($province['per_total_number_customer'])) .'%</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right; '.($province['per_number_customer_following'] < 100 ? 'color:#c70808' : '').'"><b>'. ($province['per_number_customer_following'] != 0 ? formatCurrency($province['per_number_customer_following'], 2) : formatCurrency($province['per_number_customer_following'])) .'%</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right; '.($province['per_number_customer_common'] < 100 ? 'color:#c70808' : '').'"><b>'. ($province['per_number_customer_common'] != 0 ? formatCurrency($province['per_number_customer_common'], 2) : formatCurrency($province['per_number_customer_common'])) .'%</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right; '.($province['per_number_customer_new'] < 100 ? 'color:#c70808' : '').'"><b>'. ($province['per_number_customer_new'] != 0 ? formatCurrency($province['per_number_customer_new'], 2) : formatCurrency($province['per_number_customer_new'])) .'%</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right; '.($province['per_product_order_quantity'] < 100 ? 'color:#c70808' : '').'"><b>'. ($province['per_product_order_quantity'] != 0 ? formatCurrency($province['per_product_order_quantity'], 2) : formatCurrency($province['per_product_order_quantity'])) .'%</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right; '.($province['per_product_order_quantity_value'] < 100 ? 'color:#c70808' : '').'"><b>'. ($province['per_product_order_quantity_value'] != 0 ? formatCurrency($province['per_product_order_quantity_value'], 2) : formatCurrency($province['per_product_order_quantity_value'])) .'%</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right; '.($province['per_service_order_quantity'] < 100 ? 'color:#c70808' : '').'"><b>'. ($province['per_service_order_quantity'] != 0 ? formatCurrency($province['per_service_order_quantity'], 2) : formatCurrency($province['per_service_order_quantity'])) .'%</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right; '.($province['per_service_order_quantity_value'] < 100 ? 'color:#c70808' : '').'"><b>'. ($province['per_service_order_quantity_value'] != 0 ? formatCurrency($province['per_service_order_quantity_value'], 2) : formatCurrency($province['per_service_order_quantity_value'])) .'%</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right; '.($province['per_total_order_quantity'] < 100 ? 'color:#c70808' : '').'"><b>'. ($province['per_total_order_quantity'] != 0 ? formatCurrency($province['per_total_order_quantity'], 2) : formatCurrency($province['per_total_order_quantity'])) .'%</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right; '.($province['per_total_order_quantity_value'] < 100 ? 'color:#c70808' : '').'"><b>'. ($province['per_total_order_quantity_value'] != 0 ? formatCurrency($province['per_total_order_quantity_value'], 2) : formatCurrency($province['per_total_order_quantity_value'])) .'%</b></td>';
            $rows .= '</tr>';
            foreach ($province['company'] as $index => $company) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: left;" rowspan="3"><b>'. ($key + 1) .'.'. ($index + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $company['name']). '</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: left;"><b>KH</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($company['total_number_customer'] != 0 ? formatCurrency($company['total_number_customer'], 2) : formatCurrency($company['total_number_customer'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($company['number_customer_following'] != 0 ? formatCurrency($company['total_number_customer'], 2) : formatCurrency($company['total_number_customer'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($company['number_customer_common'] != 0 ? formatCurrency($company['number_customer_common'], 2) : formatCurrency($company['number_customer_common'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($company['number_customer_new'] != 0 ? formatCurrency($company['number_customer_new'], 2) : formatCurrency($company['number_customer_new'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($company['product_order_quantity'] != 0 ? formatCurrency($company['product_order_quantity'], 2) : formatCurrency($company['product_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($company['product_order_quantity_value'] != 0 ? formatCurrency($company['product_order_quantity_value'], 2) : formatCurrency($company['product_order_quantity_value'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($company['service_order_quantity'] != 0 ? formatCurrency($company['service_order_quantity'], 2) : formatCurrency($company['service_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($company['service_order_quantity_value'] != 0 ? formatCurrency($company['service_order_quantity_value'], 2) : formatCurrency($company['service_order_quantity_value'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($company['total_order_quantity'] != 0 ? formatCurrency($company['total_order_quantity'], 2) : formatCurrency($company['total_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($company['total_order_quantity_value'] != 0 ? formatCurrency($company['total_order_quantity_value'], 2) : formatCurrency($company['total_order_quantity_value'])) .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: left;"><b>TH</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($company['e_total_number_customer'] != 0 ? formatCurrency($company['e_total_number_customer'], 2) : formatCurrency($company['e_total_number_customer'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($company['e_number_customer_following'] != 0 ? formatCurrency($company['e_number_customer_following'], 2) : formatCurrency($company['e_number_customer_following'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($company['e_number_customer_common'] != 0 ? formatCurrency($company['e_number_customer_common'], 2) : formatCurrency($company['e_number_customer_common'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($company['e_number_customer_new'] != 0 ? formatCurrency($company['e_number_customer_new'], 2) : formatCurrency($company['e_number_customer_new'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($company['e_product_order_quantity'] != 0 ? formatCurrency($company['e_product_order_quantity'], 2) : formatCurrency($company['e_product_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($company['e_product_order_quantity_value'] != 0 ? formatCurrency($company['e_product_order_quantity_value'], 2) : formatCurrency($company['e_product_order_quantity_value'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($company['e_service_order_quantity'] != 0 ? formatCurrency($company['e_service_order_quantity'], 2) : formatCurrency($company['e_service_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($company['e_service_order_quantity_value'] != 0 ? formatCurrency($company['e_service_order_quantity_value'], 2) : formatCurrency($company['e_service_order_quantity_value'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($company['e_total_order_quantity'] != 0 ? formatCurrency($company['e_total_order_quantity'], 2) : formatCurrency($company['e_total_order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right"><b>'. ($company['e_total_order_quantity_value'] != 0 ? formatCurrency($company['e_total_order_quantity_value'], 2) : formatCurrency($company['e_total_order_quantity_value'])) .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: left;"><b>Tỷ lệ HT</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right; '.($company['per_total_number_customer'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($company['per_total_number_customer'] != 0 ? formatCurrency($company['per_total_number_customer'], 2) : formatCurrency($company['per_total_number_customer'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right; '.($company['per_number_customer_following'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($company['per_number_customer_following'] != 0 ? formatCurrency($company['per_number_customer_following'], 2) : formatCurrency($company['per_number_customer_following'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right; '.($company['per_number_customer_common'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($company['per_number_customer_common'] != 0 ? formatCurrency($company['per_number_customer_common'], 2) : formatCurrency($company['per_number_customer_common'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right; '.($company['per_number_customer_new'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($company['per_number_customer_new'] != 0 ? formatCurrency($company['per_number_customer_new'], 2) : formatCurrency($company['per_number_customer_new'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right; '.($company['per_product_order_quantity'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($company['per_product_order_quantity'] != 0 ? formatCurrency($company['per_product_order_quantity'], 2) : formatCurrency($company['per_product_order_quantity'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right; '.($company['per_product_order_quantity_value'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($company['per_product_order_quantity_value'] != 0 ? formatCurrency($company['per_product_order_quantity_value'], 2) : formatCurrency($company['per_product_order_quantity_value'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right; '.($company['per_service_order_quantity'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($company['per_service_order_quantity'] != 0 ? formatCurrency($company['per_service_order_quantity'], 2) : formatCurrency($company['per_service_order_quantity'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right; '.($company['per_service_order_quantity'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($company['per_service_order_quantity'] != 0 ? formatCurrency($company['per_service_order_quantity_value'], 2) : formatCurrency($company['per_service_order_quantity_value'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right; '.($company['per_total_order_quantity'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($company['per_total_order_quantity'] != 0 ? formatCurrency($company['per_total_order_quantity'], 2) : formatCurrency($company['per_total_order_quantity'])) .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: right; '.($company['per_total_order_quantity_value'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. ($company['per_total_order_quantity_value'] != 0 ? formatCurrency($company['per_total_order_quantity_value'], 2) : formatCurrency($company['per_total_order_quantity_value'])) .'%</b></td>';
                $rows .= '</tr>';
                foreach ($company['department'] as $departmentIndex => $department) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. ($key + 1).'.'. ($index + 1).'.'. ($departmentIndex + 1) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $department['name']). '</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>KH</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['total_number_customer'] != 0 ? formatCurrency($department['total_number_customer'], 2) : formatCurrency($department['total_number_customer'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['number_customer_following'] != 0 ? formatCurrency($department['number_customer_following'], 2) : formatCurrency($department['number_customer_following'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['number_customer_common'] != 0 ? formatCurrency($department['number_customer_common'], 2) : formatCurrency($department['number_customer_common'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['number_customer_new'] != 0 ? formatCurrency($department['number_customer_new'], 2) : formatCurrency($department['number_customer_new'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['product_order_quantity'] != 0 ? formatCurrency($department['product_order_quantity'], 2) : formatCurrency($department['product_order_quantity'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['product_order_quantity_value'] != 0 ? formatCurrency($department['product_order_quantity_value'], 2) : formatCurrency($department['product_order_quantity_value'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['service_order_quantity'] != 0 ? formatCurrency($department['service_order_quantity'], 2) : formatCurrency($department['service_order_quantity'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['service_order_quantity_value'] != 0 ? formatCurrency($department['service_order_quantity_value'], 2) : formatCurrency($department['service_order_quantity_value'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['total_order_quantity'] != 0 ? formatCurrency($department['total_order_quantity'], 2) : formatCurrency($department['total_order_quantity'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['total_order_quantity_value'] != 0 ? formatCurrency($department['total_order_quantity_value'], 2) : formatCurrency($department['total_order_quantity_value'])) .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>TH</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['e_total_number_customer'] != 0 ? formatCurrency($department['e_total_number_customer'], 2) : formatCurrency($department['e_total_number_customer'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['e_number_customer_following'] != 0 ? formatCurrency($department['e_number_customer_following'], 2) : formatCurrency($department['e_number_customer_following'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['e_number_customer_common'] != 0 ? formatCurrency($department['e_number_customer_common'], 2) : formatCurrency($department['e_number_customer_common'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['e_number_customer_new'] != 0 ? formatCurrency($department['e_number_customer_new'], 2) : formatCurrency($department['e_number_customer_new'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['e_product_order_quantity'] != 0 ? formatCurrency($department['e_product_order_quantity'], 2) : formatCurrency($department['e_product_order_quantity'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['e_product_order_quantity_value'] != 0 ? formatCurrency($department['e_product_order_quantity_value'], 2) : formatCurrency($department['e_product_order_quantity_value'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['e_service_order_quantity'] != 0 ? formatCurrency($department['e_service_order_quantity'], 2) : formatCurrency($department['e_service_order_quantity'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['e_service_order_quantity_value'] != 0 ? formatCurrency($department['e_service_order_quantity_value'], 2) : formatCurrency($department['e_service_order_quantity_value'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['e_total_order_quantity'] != 0 ? formatCurrency($department['e_total_order_quantity'], 2) : formatCurrency($department['e_total_order_quantity'])) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['e_total_order_quantity_value'] != 0 ? formatCurrency($department['e_total_order_quantity_value'], 2) : formatCurrency($department['e_total_order_quantity_value'])) .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ HT</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_total_number_customer'] < 100 ? 'color:#c70808' : '').'"><b>'. ($department['per_total_number_customer'] != 0 ? formatCurrency($department['per_total_number_customer'], 2) : formatCurrency($department['per_total_number_customer'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_number_customer_following'] < 100 ? 'color:#c70808' : '').'"><b>'. ($department['per_number_customer_following'] != 0 ? formatCurrency($department['per_number_customer_following'], 2) : formatCurrency($department['per_number_customer_following'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_number_customer_common'] < 100 ? 'color:#c70808' : '').'"><b>'. ($department['per_number_customer_common'] != 0 ? formatCurrency($department['per_number_customer_common'], 2) : formatCurrency($department['per_number_customer_common'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_number_customer_new'] < 100 ? 'color:#c70808' : '').'"><b>'. ($department['per_number_customer_new'] != 0 ? formatCurrency($department['per_number_customer_new'], 2) : formatCurrency($department['per_number_customer_new'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_product_order_quantity'] < 100 ? 'color:#c70808' : '').'"><b>'. ($department['per_product_order_quantity'] != 0 ? formatCurrency($department['per_product_order_quantity'], 2) : formatCurrency($department['per_product_order_quantity'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_product_order_quantity_value'] < 100 ? 'color:#c70808' : '').'"><b>'. ($department['per_product_order_quantity_value'] != 0 ? formatCurrency($department['per_product_order_quantity_value'], 2) : formatCurrency($department['per_product_order_quantity_value'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_service_order_quantity'] < 100 ? 'color:#c70808' : '').'"><b>'. ($department['per_service_order_quantity'] != 0 ? formatCurrency($department['per_service_order_quantity'], 2) : formatCurrency($department['per_service_order_quantity'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_service_order_quantity_value'] < 100 ? 'color:#c70808' : '').'"><b>'. ($department['per_service_order_quantity_value'] != 0 ? formatCurrency($department['per_service_order_quantity_value'], 2) : formatCurrency($department['per_service_order_quantity_value'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_total_order_quantity'] < 100 ? 'color:#c70808' : '').'"><b>'. ($department['per_total_order_quantity'] != 0 ? formatCurrency($department['per_total_order_quantity'], 2) : formatCurrency($department['per_total_order_quantity'])) .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; '.($department['per_total_order_quantity_value'] < 100 ? 'color:#c70808' : '').'"><b>'. ($department['per_total_order_quantity_value'] != 0 ? formatCurrency($department['per_total_order_quantity_value'], 2) : formatCurrency($department['per_total_order_quantity_value'])) .'%</b></td>';
                    $rows .= '</tr>';
                    if (isset($request->expand) && $request->expand) {
                        foreach ($department['employee'] as $employeeIndex => $employee) {
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($key + 1) .'.'. ($index + 1) .'.'. ($departmentIndex + 1).'.'. ($employeeIndex + 1) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $employee['fullname'] ).'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">KH</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['total_number_customer'] != 0 ? formatCurrency($employee['total_number_customer'], 2) : formatCurrency($employee['total_number_customer'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['number_customer_following'] != 0 ? formatCurrency($employee['number_customer_following'], 2) : formatCurrency($employee['number_customer_following'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['number_customer_common'] != 0 ? formatCurrency($employee['number_customer_common'], 2) : formatCurrency($employee['number_customer_common'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['number_customer_new'] != 0 ? formatCurrency($employee['number_customer_new'], 2) : formatCurrency($employee['number_customer_new'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['product_order_quantity'] != 0 ? formatCurrency($employee['product_order_quantity'], 2) : formatCurrency($employee['product_order_quantity'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['product_order_quantity_value'] != 0 ? formatCurrency($employee['product_order_quantity_value'], 2) : formatCurrency($employee['product_order_quantity_value'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['service_order_quantity'] != 0 ? formatCurrency($employee['service_order_quantity'], 2) : formatCurrency($employee['service_order_quantity'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['service_order_quantity_value'] != 0 ? formatCurrency($employee['service_order_quantity_value'], 2) : formatCurrency($employee['service_order_quantity_value'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['total_order_quantity'] != 0 ? formatCurrency($employee['total_order_quantity'], 2) : formatCurrency($employee['total_order_quantity'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['total_order_quantity_value'] != 0 ? formatCurrency($employee['total_order_quantity_value'], 2) : formatCurrency($employee['total_order_quantity_value'])) .'</td>';
                            $rows .= '</tr>';
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">TH</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_total_number_customer'] != 0 ? formatCurrency($employee['e_total_number_customer'], 2) : formatCurrency($employee['e_total_number_customer'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_number_customer_following'] != 0 ? formatCurrency($employee['e_number_customer_following'], 2) : formatCurrency($employee['e_number_customer_following'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_number_customer_common'] != 0 ? formatCurrency($employee['e_number_customer_common'], 2) : formatCurrency($employee['e_number_customer_common'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_number_customer_new'] != 0 ? formatCurrency($employee['e_number_customer_new'], 2) : formatCurrency($employee['e_number_customer_new'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_product_order_quantity'] != 0 ? formatCurrency($employee['e_product_order_quantity'], 2) : formatCurrency($employee['e_product_order_quantity'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_product_order_quantity_value'] != 0 ? formatCurrency($employee['e_product_order_quantity_value'], 2) : formatCurrency($employee['e_product_order_quantity_value'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_service_order_quantity'] != 0 ? formatCurrency($employee['e_service_order_quantity'], 2) : formatCurrency($employee['e_service_order_quantity'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_service_order_quantity_value'] != 0 ? formatCurrency($employee['e_service_order_quantity_value'], 2) : formatCurrency($employee['e_service_order_quantity_value'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_total_order_quantity'] != 0 ? formatCurrency($employee['e_total_order_quantity'], 2) : formatCurrency($employee['e_total_order_quantity'])) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['e_total_order_quantity_value'] != 0 ? formatCurrency($employee['e_total_order_quantity_value'], 2) : formatCurrency($employee['e_total_order_quantity_value'])) .'</td>';
                            $rows .= '</tr>';
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ HT</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_total_number_customer'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_total_number_customer'] != 0 ? formatCurrency($employee['per_total_number_customer'], 2) : formatCurrency($employee['per_total_number_customer'])) .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_number_customer_following'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_number_customer_following'] != 0 ? formatCurrency($employee['per_number_customer_following'], 2) : formatCurrency($employee['per_number_customer_following'])) .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_number_customer_common'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_number_customer_common'] != 0 ? formatCurrency($employee['per_number_customer_common'], 2) : formatCurrency($employee['per_number_customer_common'])) .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_number_customer_new'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_number_customer_new'] != 0 ? formatCurrency($employee['per_number_customer_new'], 2) : formatCurrency($employee['per_number_customer_new'])) .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_product_order_quantity'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_product_order_quantity'] != 0 ? formatCurrency($employee['per_product_order_quantity'], 2) : formatCurrency($employee['per_product_order_quantity'])) .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_product_order_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_product_order_quantity_value'] != 0 ? formatCurrency($employee['per_product_order_quantity_value'], 2) : formatCurrency($employee['per_product_order_quantity_value'])) .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_service_order_quantity'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_service_order_quantity'] != 0 ? formatCurrency($employee['per_service_order_quantity'], 2) : formatCurrency($employee['per_service_order_quantity'])) .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_service_order_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_service_order_quantity_value'] != 0 ? formatCurrency($employee['per_service_order_quantity_value'], 2) : formatCurrency($employee['per_service_order_quantity_value'])) .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_total_order_quantity'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_total_order_quantity'] != 0 ? formatCurrency($employee['per_total_order_quantity'], 2) : formatCurrency($employee['per_total_order_quantity'])) .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right; '.($employee['per_total_order_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. ($employee['per_total_order_quantity_value'] != 0 ? formatCurrency($employee['per_total_order_quantity_value'], 2) : formatCurrency($employee['per_total_order_quantity_value'])) .'%</td>';
                            $rows .= '</tr>';
                        }
                    }
                }
            }
        }

        $result = '<table style="width: 100%; table-layout: auto; font-size: 14px;">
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
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_total_number_customer'] != 0 ? formatCurrency($data['total']['e_total_number_customer'], 2) : formatCurrency($data['total']['total_number_customer'])) .'</b></td>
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
                    <td style="border: 1px solid black; text-align: right; '.($data['total']['per_number_customer_following'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_number_customer_following'] != 0 ? formatCurrency($data['total']['per_number_customer_following'], 2) : formatCurrency($data['total']['per_number_customer_following'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right; '.($data['total']['per_number_customer_common'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_number_customer_common'] != 0 ? formatCurrency($data['total']['per_number_customer_common'], 2) : formatCurrency($data['total']['per_number_customer_common'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right; '.($data['total']['per_number_customer_new'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_number_customer_new'] != 0 ? formatCurrency($data['total']['per_number_customer_new'], 2) : formatCurrency($data['total']['per_number_customer_new'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right; '.($data['total']['per_product_order_quantity'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_product_order_quantity'] != 0 ? formatCurrency($data['total']['per_product_order_quantity'], 2) : formatCurrency($data['total']['per_product_order_quantity'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right; '.($data['total']['per_product_order_quantity_value'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_product_order_quantity_value'] != 0 ? formatCurrency($data['total']['per_product_order_quantity_value'], 2) : formatCurrency($data['total']['per_product_order_quantity_value'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right; '.($data['total']['per_service_order_quantity'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_service_order_quantity'] != 0 ? formatCurrency($data['total']['per_service_order_quantity'], 2) : formatCurrency($data['total']['per_service_order_quantity'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right; '.($data['total']['per_service_order_quantity_value'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_service_order_quantity_value'] != 0 ? formatCurrency($data['total']['per_service_order_quantity_value'], 2) : formatCurrency($data['total']['per_service_order_quantity_value'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right; '.($data['total']['per_total_order_quantity'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_total_order_quantity'] != 0 ? formatCurrency($data['total']['per_total_order_quantity'], 2) : formatCurrency($data['total']['per_total_order_quantity'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right; '.($data['total']['per_total_order_quantity_value'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_total_order_quantity_value'] != 0 ? formatCurrency($data['total']['per_total_order_quantity_value'], 2) : formatCurrency($data['total']['per_total_order_quantity_value'])) .'%</b></td>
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

    public static function getProcessMarketParent($elmp, $ary) {
        if ($elmp->count() > 0) {
            $co = $elmp->first();
                $number_customer_following = json_decode($ary['number_customer_following_ary'], true);
                $number_customer_common = json_decode($ary['number_customer_common_ary'], true);
                $number_customer_new = json_decode($ary['number_customer_new_ary'], true);
                $ary['number_customer_following_ary'] = array_values(array_filter(array_unique($number_customer_following), function($item) {
                    return $item !== null;
                })) ?? [];
                $ary['number_customer_common_ary'] = array_values(array_filter(array_unique($number_customer_common), function($item) {
                    return $item !== null;
                })) ?? [];
                $ary['number_customer_new_ary'] = array_values(array_filter(array_unique($number_customer_new), function($item) {
                    return $item !== null;
                })) ?? [];
                $ary['quotations_id'] = $co['quotations_id'];
                $ary['wr_id'] = $co['wr_id'];
                $ary['e_product_order_quantity_value'] = (int) $co['e_product_order_quantity_value'] ?? 0;
                $ary['e_product_order_quantity'] = (int) $co['e_product_order_quantity'] ?? 0;
                $ary['e_service_order_quantity_value'] = (int) $co['e_service_order_quantity_value'] ?? 0;
                $ary['e_service_order_quantity'] = (int) $co['e_service_order_quantity'] ?? 0;
                $ary['e_total_order_quantity'] = (int) ($co['e_product_order_quantity'] ?? 0) + ($co['e_service_order_quantity'] ?? 0);
                $ary['e_total_order_quantity_value'] = (int) ($co['e_service_order_quantity_value'] ?? 0) + ($co['e_product_order_quantity_value'] ?? 0);
                $ary['e_number_customer_following'] = 0;
                $ary['e_number_customer_common'] = 0;
                $ary['e_number_customer_new'] = 0;
                $ary['e_total_number_customer'] = 0;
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
            $ary['quotations_id'] = [];
            $ary['wr_id'] = [];
            $ary['e_number_customer_following_ary'] = [];
            $ary['e_number_customer_common_ary'] = [];
            $ary['e_number_customer_new_ary'] = [];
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
        return $ary;
    }

    public static function getDataFollowGroup($data, $province = null, $company = null, $department = null) {
        $result = [
            'provinceData' => [],
            'companyData' => [],
            'departmentData' => []
        ];
        foreach ($data as $item) {
            if ($department) {
                // Tạo key nhóm dựa trên province_id, company_id và department_id
                $groupKey = $item['province_id'] . '-' . $item['company_id'] . '-' . $item['department_id'];
                
                if (!array_key_exists($groupKey, $result['departmentData'])) {
                    // Nếu chưa tồn tại, thêm mới vào grouped
                    $result['departmentData'][$groupKey] = [
                        "province_id" => $item['province_id'],
                        "company_id" => $item['company_id'],
                        "created_by" => $item['created_by'],
                        "department_id" => $item['department_id'],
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
             
            if ($company) {
                // Tạo key nhóm dựa trên company_id
                $groupKey = $item['province_id'] . '-' . $item['company_id'];
                if (!array_key_exists($groupKey, $result['companyData'])) {
                    // Nếu chưa tồn tại, thêm mới vào grouped
                    $result['companyData'][$groupKey] = [
                        "name" => $item['company_name'],
                        "province_id" => $item['province_id'],
                        "company_id" => $item['company_id'],
                        "created_by" => $item['created_by'],
                        "department_id" => $item['department_id'],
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
                    $existing = $result['companyData'][$groupKey];
    
                    $result['companyData'][$groupKey] = [
                        "name" => $existing['name'],
                        "province_id" => $existing['province_id'],
                        "company_id" => $existing['company_id'],
                        "created_by" => $existing['created_by'],
                        "department_id" => $existing['department_id'],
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
