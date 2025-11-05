<?php
namespace App\Services\Reports;

use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\ClosingEntry;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceQuotation;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\Plan\Market\MarketCompanyPlan;
use App\Model\Plan\Market\MarketDepartmentPlan;
use App\Model\Plan\Market\MarketEmployeePlan;
use App\Model\Plan\Market\MarketEmployeePlanCustomer;
use App\Model\Plan\SalesCompanyPlan;
use App\Model\Plan\SalesEmployeePlan;
use App\Model\Plan\SalesEmployeePlanCustomer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use App\Model\Sale\Firm\Settlement\FirmSettlementContractDetail;
use App\Services\Reports\SaleReport\SearchQueryPlanSaleService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PlanImplementSaleByProvince {

    public static function getPlanDepartmentReportSearchData($request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng từng khu vực theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng từng khu vực theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng từng khu vực theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng từng khu vực theo nhân viên bộ phận'),
        ];

        // kế hoạch nhóm theo tỉnh/tp
        $salesPlanProvince = self::getMarketPlanProvince($request, $permissions);

        // kế hoạch nhóm theo cty tỉnh tp
        $salesPlanCompany = self::getMarketPlanCompany($request, $permissions);

        // kế hoạch nhóm theo phòng ban tỉnh tp
        $salesPlanDepartment = self::getMarketPlanDepartment($request, $permissions);

        // kế hoạch nhóm theo nhân viên tỉnh tp
        $salesPlanEmpl = self::getMarketPlanEmployee($request, $permissions);

        $accountDetailData =  SearchQueryPlanSaleService::filterAccountDetailTableV2Combined($request, $permissions);
        $accountDetailsFirmContract = [];
        $accountDetailsWrContract = [];
        $accountDetailsFirmContractV2 = [];
        $accountDetailsWrContractV2 = [];
        foreach ($accountDetailData as $data) {
            if ($data->identify_number == '1311') {
                if ($data->type == "firm") {
                    $accountDetailsFirmContract[] = $data->contractable_id;
                    $accountDetailsFirmContractV2[] = $data->contractable_id;
                } else {
                    $accountDetailsWrContract[] = $data->contractable_id;
                    $accountDetailsWrContractV2[] = $data->contractable_id;
                }
            } else {
                if ($data->type == "firm") {
                    $accountDetailsFirmContractV2[] = $data->contractable_id;
                } else {
                    $accountDetailsWrContractV2[] = $data->contractable_id;
                }
            }
        }
        $accountDetailsFirmContractV2 = array_filter($accountDetailsFirmContractV2, function ($value) {
            return !is_null($value);
        });
        $accountDetailsWrContractV2 = array_filter($accountDetailsWrContractV2, function ($value) {
            return !is_null($value);
        });
        $accountDetailsFirmContract = array_filter($accountDetailsFirmContract, function ($value) {
            return !is_null($value);
        });
        $accountDetailsWrContract = array_filter($accountDetailsWrContract, function ($value) {
            return !is_null($value);
        });
       // DB::statement("DROP TEMPORARY TABLE IF EXISTS temp_contract_ids");
        DB::statement("CREATE TEMPORARY TABLE temp_contract_ids (id INT PRIMARY KEY)");
        if ($accountDetailsFirmContractV2) {
            $values = implode(',', array_map(fn($id) => "($id)", $accountDetailsFirmContractV2));
            DB::statement("INSERT INTO temp_contract_ids (id) VALUES $values");
        }
       
        //DB::statement("DROP TEMPORARY TABLE IF EXISTS temp_firm_contract_ids");
        DB::statement("CREATE TEMPORARY TABLE temp_firm_contract_ids (id INT PRIMARY KEY)");
        if ($accountDetailsFirmContract) {
            $values = implode(',', array_map(fn($id) => "($id)", $accountDetailsFirmContract));
            DB::statement("INSERT INTO temp_firm_contract_ids (id) VALUES $values");
        }
       

        DB::statement("CREATE TEMPORARY TABLE temp_wr_contract2_ids (id INT PRIMARY KEY)");
        if ($accountDetailsWrContractV2) {
            $values = implode(',', array_map(fn($id) => "($id)", $accountDetailsWrContractV2));
            DB::statement("INSERT INTO temp_wr_contract2_ids (id) VALUES $values");
        }
      
    
        DB::statement("CREATE TEMPORARY TABLE temp_wr_contract_ids (id INT PRIMARY KEY)");
        if ($accountDetailsWrContract) {
            $values = implode(',', array_map(fn($id) => "($id)", $accountDetailsWrContract));
            DB::statement("INSERT INTO temp_wr_contract_ids (id) VALUES $values");
        }

        $employee = new Collection();
        $queryRevenueContract = GetDataForPlanImplementSaleService::getRevenueContract($accountDetailsWrContractV2);
        $approveTime =  (count($salesPlanCompany) > 0) ? $salesPlanCompany[0]['approved_time'] : Carbon::create($request->year, 1, 1)->format('Y-m-d');
        // Lấy thực hiện nhân viên
        self::getMarketEmplementEmployee($employee, $request, $permissions, $approveTime, $queryRevenueContract, $accountDetailsFirmContract, $accountDetailsWrContract);
        $commissionSaleSettlementProvince = GetDataForPlanImplementSaleService::getCommissionSaleSettlementProvince($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions);
        $commissionSaleSettlementCompany = GetDataForPlanImplementSaleService::getCommissionSaleSettlementByCompanyProvince($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions);
        $commissionSaleSettlementDepartment = GetDataForPlanImplementSaleService::getCommissionSaleSettlementByDepartmentProvince($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions);
        $commissionSaleSettlementEmployee = GetDataForPlanImplementSaleService::getCommissionSaleSettlementByEmployeeProvince($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions);
        
        $result = self::getDataFollowGroup($employee, $commissionSaleSettlementProvince, $commissionSaleSettlementCompany, $commissionSaleSettlementDepartment, $commissionSaleSettlementEmployee, true, true, true);
        $departmentData =  array_values($result['departmentData']);
        $companyData =  array_values($result['companyData']);
        $provinceData =  array_values($result['provinceData']);
        $datas = static::getProcessSales($salesPlanProvince, $provinceData, 'province_id');
        // Mapping datas
        $datas = array_map(function ($province) use ($salesPlanCompany, $salesPlanDepartment, $salesPlanEmpl, $companyData, $departmentData, $employee) {
            // Chuyển mảng thành mảng thuần
            $company_ary = $salesPlanCompany->toArray();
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
            $company_after = static::getProcessSales($el_plan, $el_elmt, 'company_id');
            $province['company'] = $company_after;
            // Tiến hành xử lý với mảng 'nhân viên'
            $province['company'] = array_map(function ($company) use ($salesPlanDepartment, $salesPlanEmpl, $departmentData, $employee) {
                // Chuyển mảng salesPlanCustomerGroupCustomer thành mảng thuần
                $department_ary = $salesPlanDepartment->toArray();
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
                $department_after_ary = static::getProcessSales($el_plan, $el_elmt, 'department_id');
                $company['department'] = $department_after_ary;
                $company['department'] = array_map(function ($de) use ($salesPlanEmpl, $employee) {
                    $employee_arys = $salesPlanEmpl->toArray();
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
        
                    $eml_after_ary = static::getProcessSales($el_plan, $el_elmt, 'created_by');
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
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng từng khu vực theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng từng khu vực theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng từng khu vực theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng từng khu vực theo nhân viên bộ phận'),
        ];

        // kế hoạch nhóm theo tỉnh/tp
        $salesPlanProvince = self::getMarketPlanProvince($request, $permissions);

        // kế hoạch nhóm theo phòng ban tỉnh tp
        $salesPlanDepartment = self::getMarketPlanDepartment($request, $permissions);

        // kế hoạch nhóm theo nhân viên tỉnh tp
        $salesPlanEmpl = self::getMarketPlanEmployee($request, $permissions);

        $accountDetailData =  SearchQueryPlanSaleService::filterAccountDetailTableV2Combined($request, $permissions);
        $accountDetailsFirmContract = [];
        $accountDetailsWrContract = [];
        $accountDetailsFirmContractV2 = [];
        $accountDetailsWrContractV2 = [];
        foreach ($accountDetailData as $data) {
            if ($data->identify_number == '1311') {
                if ($data->type == "firm") {
                    $accountDetailsFirmContract[] = $data->contractable_id;
                    $accountDetailsFirmContractV2[] = $data->contractable_id;
                } else {
                    $accountDetailsWrContract[] = $data->contractable_id;
                    $accountDetailsWrContractV2[] = $data->contractable_id;
                }
            } else {
                if ($data->type == "firm") {
                    $accountDetailsFirmContractV2[] = $data->contractable_id;
                } else {
                    $accountDetailsWrContractV2[] = $data->contractable_id;
                }
            }
        }
        $accountDetailsFirmContractV2 = array_filter($accountDetailsFirmContractV2, function ($value) {
            return !is_null($value);
        });
        $accountDetailsWrContractV2 = array_filter($accountDetailsWrContractV2, function ($value) {
            return !is_null($value);
        });
        $accountDetailsFirmContract = array_filter($accountDetailsFirmContract, function ($value) {
            return !is_null($value);
        });
        $accountDetailsWrContract = array_filter($accountDetailsWrContract, function ($value) {
            return !is_null($value);
        });
    // DB::statement("DROP TEMPORARY TABLE IF EXISTS temp_contract_ids");
        DB::statement("CREATE TEMPORARY TABLE temp_contract_ids (id INT PRIMARY KEY)");
        if ($accountDetailsFirmContractV2) {
            $values = implode(',', array_map(fn($id) => "($id)", $accountDetailsFirmContractV2));
            DB::statement("INSERT INTO temp_contract_ids (id) VALUES $values");
        }
    
        //DB::statement("DROP TEMPORARY TABLE IF EXISTS temp_firm_contract_ids");
        DB::statement("CREATE TEMPORARY TABLE temp_firm_contract_ids (id INT PRIMARY KEY)");
        if ($accountDetailsFirmContract) {
            $values = implode(',', array_map(fn($id) => "($id)", $accountDetailsFirmContract));
            DB::statement("INSERT INTO temp_firm_contract_ids (id) VALUES $values");
        }
    

        DB::statement("CREATE TEMPORARY TABLE temp_wr_contract2_ids (id INT PRIMARY KEY)");
        if ($accountDetailsWrContractV2) {
            $values = implode(',', array_map(fn($id) => "($id)", $accountDetailsWrContractV2));
            DB::statement("INSERT INTO temp_wr_contract2_ids (id) VALUES $values");
        }
    
    
        DB::statement("CREATE TEMPORARY TABLE temp_wr_contract_ids (id INT PRIMARY KEY)");
        if ($accountDetailsWrContract) {
            $values = implode(',', array_map(fn($id) => "($id)", $accountDetailsWrContract));
            DB::statement("INSERT INTO temp_wr_contract_ids (id) VALUES $values");
        }

        $employee = new Collection();
        $queryRevenueContract = GetDataForPlanImplementSaleService::getRevenueContract($accountDetailsWrContractV2);
        // Lấy thực hiện nhân viên
        self::getMarketEmplementEmployee($employee, $request, $permissions, $salesPlanDepartment[0], $queryRevenueContract, $accountDetailsFirmContract, $accountDetailsWrContract);
        $commissionSaleSettlementProvince = GetDataForPlanImplementSaleService::getCommissionSaleSettlementProvince($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions);
        $commissionSaleSettlementDepartment = GetDataForPlanImplementSaleService::getCommissionSaleSettlementByDepartmentProvince($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions);
        $commissionSaleSettlementEmployee = GetDataForPlanImplementSaleService::getCommissionSaleSettlementByEmployeeProvince($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions);
        
        $result = self::getDataFollowGroup($employee, $commissionSaleSettlementProvince, [], $commissionSaleSettlementDepartment, $commissionSaleSettlementEmployee, true, '', true);
        $departmentData =  array_values($result['departmentData']);
        $provinceData =  array_values($result['provinceData']);
        $datas = static::getProcessSales($salesPlanProvince, $provinceData, 'province_id');
        // Mapping datas
        $datas = array_map(function ($province) use ($salesPlanDepartment, $salesPlanEmpl, $departmentData, $employee) {
            // Chuyển mảng salesPlanCustomerGroupCustomer thành mảng thuần
            $department_ary = $salesPlanDepartment->toArray();
            // Lọc theo company_id
            $el_plan = array_filter($department_ary, function ($item) use ($province) {
                return $item['province_id'] === $province['province_id'];
            });
            $el_plan = array_values($el_plan);
            $el_elmt = array_filter($departmentData, function ($item) use ($province) {
                return $item['province_id'] === $province['province_id'];
            });
            $el_elmt = array_values($el_elmt);
            $department_after_ary = static::getProcessSales($el_plan, $el_elmt, 'department_id');
            $province['department'] = $department_after_ary;
            $province['department'] = array_map(function ($de) use ($salesPlanEmpl, $employee) {
                $employee_arys = $salesPlanEmpl->toArray();
                $employee = $employee->toArray();
    
                // Lọc theo company_id và department_id
                $el_plan = array_filter($employee_arys, function ($item) use ($de) {
                    return  $item['province_id'] === $de['province_id'] && 
                        $item['department_id'] === $de['department_id'];
                });
                $el_plan = array_values($el_plan);
                $el_elmt = array_filter($employee, function ($item) use ($de) {
                    return $item['province_id'] === $de['province_id'] &&
                        $item['department_id'] === $de['department_id'];
                });
                $el_elmt = array_values($el_elmt);
    
                $eml_after_ary = static::getProcessSales($el_plan, $el_elmt, 'created_by');
                $de['employee'] = $eml_after_ary;
                return $de;
            }, $province['department']);
            return $province;
        }, $datas);
        return $datas;
    }

    public static function getPlanEmployeePermissionReportSearchData($request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng từng khu vực theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng từng khu vực theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng từng khu vực theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng từng khu vực theo nhân viên bộ phận'),
        ];

        // kế hoạch nhóm theo tỉnh/tp
        $salesPlanProvince = self::getMarketPlanProvince($request, $permissions);

        // kế hoạch nhóm theo nhân viên tỉnh tp
        $salesPlanEmpl = self::getMarketPlanEmployee($request, $permissions);

        $accountDetailData =  SearchQueryPlanSaleService::filterAccountDetailTableV2Combined($request, $permissions);
        $accountDetailsFirmContract = [];
        $accountDetailsWrContract = [];
        $accountDetailsFirmContractV2 = [];
        $accountDetailsWrContractV2 = [];
        foreach ($accountDetailData as $data) {
            if ($data->identify_number == '1311') {
                if ($data->type == "firm") {
                    $accountDetailsFirmContract[] = $data->contractable_id;
                    $accountDetailsFirmContractV2[] = $data->contractable_id;
                } else {
                    $accountDetailsWrContract[] = $data->contractable_id;
                    $accountDetailsWrContractV2[] = $data->contractable_id;
                }
            } else {
                if ($data->type == "firm") {
                    $accountDetailsFirmContractV2[] = $data->contractable_id;
                } else {
                    $accountDetailsWrContractV2[] = $data->contractable_id;
                }
            }
        }
        $accountDetailsFirmContractV2 = array_filter($accountDetailsFirmContractV2, function ($value) {
            return !is_null($value);
        });
        $accountDetailsWrContractV2 = array_filter($accountDetailsWrContractV2, function ($value) {
            return !is_null($value);
        });
        $accountDetailsFirmContract = array_filter($accountDetailsFirmContract, function ($value) {
            return !is_null($value);
        });
        $accountDetailsWrContract = array_filter($accountDetailsWrContract, function ($value) {
            return !is_null($value);
        });
    // DB::statement("DROP TEMPORARY TABLE IF EXISTS temp_contract_ids");
        DB::statement("CREATE TEMPORARY TABLE temp_contract_ids (id INT PRIMARY KEY)");
        if ($accountDetailsFirmContractV2) {
            $values = implode(',', array_map(fn($id) => "($id)", $accountDetailsFirmContractV2));
            DB::statement("INSERT INTO temp_contract_ids (id) VALUES $values");
        }
    
        //DB::statement("DROP TEMPORARY TABLE IF EXISTS temp_firm_contract_ids");
        DB::statement("CREATE TEMPORARY TABLE temp_firm_contract_ids (id INT PRIMARY KEY)");
        if ($accountDetailsFirmContract) {
            $values = implode(',', array_map(fn($id) => "($id)", $accountDetailsFirmContract));
            DB::statement("INSERT INTO temp_firm_contract_ids (id) VALUES $values");
        }
    

        DB::statement("CREATE TEMPORARY TABLE temp_wr_contract2_ids (id INT PRIMARY KEY)");
        if ($accountDetailsWrContractV2) {
            $values = implode(',', array_map(fn($id) => "($id)", $accountDetailsWrContractV2));
            DB::statement("INSERT INTO temp_wr_contract2_ids (id) VALUES $values");
        }
    
    
        DB::statement("CREATE TEMPORARY TABLE temp_wr_contract_ids (id INT PRIMARY KEY)");
        if ($accountDetailsWrContract) {
            $values = implode(',', array_map(fn($id) => "($id)", $accountDetailsWrContract));
            DB::statement("INSERT INTO temp_wr_contract_ids (id) VALUES $values");
        }

        $employee = new Collection();
        $queryRevenueContract = GetDataForPlanImplementSaleService::getRevenueContract($accountDetailsWrContractV2);
        // Lấy thực hiện nhân viên
        self::getMarketEmplementEmployee($employee, $request, $permissions, $salesPlanEmpl[0], $queryRevenueContract, $accountDetailsFirmContract, $accountDetailsWrContract);
        $commissionSaleSettlementProvince = GetDataForPlanImplementSaleService::getCommissionSaleSettlementProvince($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions);
        $commissionSaleSettlementEmployee = GetDataForPlanImplementSaleService::getCommissionSaleSettlementByEmployeeProvince($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions);
        
        $result = self::getDataFollowGroup($employee, $commissionSaleSettlementProvince, [], [], $commissionSaleSettlementEmployee, true, '', '');
        $provinceData =  array_values($result['provinceData']);
        $datas = static::getProcessSales($salesPlanProvince, $provinceData, 'province_id');
        // Mapping datas
        $datas = array_map(function ($province) use ($salesPlanEmpl, $employee) {
            // Chuyển mảng salesPlanCustomerGroupCustomer thành mảng thuần
            $employee_arys = $salesPlanEmpl->toArray();
            $employee = $employee->toArray();
            // Lọc theo company_id và department_id
            $el_plan = array_filter($employee_arys, function ($item) use ($province) {
                return  $item['province_id'] === $province['province_id'];
            });
            $el_plan = array_values($el_plan);
            $el_elmt = array_filter($employee, function ($item) use ($province) {
                return $item['province_id'] === $province['province_id'];
            });
            $el_elmt = array_values($el_elmt);

            $eml_after_ary = static::getProcessSales($el_plan, $el_elmt, 'created_by');
            $province['employee'] = $eml_after_ary;
            return $province;
        }, $datas);
        return $datas;
    }

    public static function mapEmplement($result, $emplementSaleEmployee) {
        if ($emplementSaleEmployee->count() > 0) {
            $co = $emplementSaleEmployee->first();
            $number_customer_following_ary = json_decode($result['number_customer_following_ary'], true);
            $number_customer_common_ary = json_decode($result['number_customer_common_ary'], true);
            $number_customer_new_ary = json_decode($result['number_customer_new_ary'], true);

            $result['number_customer_following_ary'] = array_values(array_filter(array_unique($number_customer_following_ary),  function($item) {
                return $item !== null;
            })) ?? [];
            $result['number_customer_common_ary'] = array_values(array_filter(array_unique($number_customer_common_ary),  function($item) {
                return $item !== null;
            })) ?? [];
            $result['number_customer_new_ary'] = array_values(array_filter(array_unique($number_customer_new_ary),  function($item) {
                return $item !== null;
            })) ?? [];

            // $result['total_number_customer'] = count($result['number_customer_following_ary']) + count($result['number_customer_common_ary']) + count($result['number_customer_new_ary']);

            $result['e_number_customer_following_ary'] = $co['e_number_customer_following_ary'] ?? [];
            $result['e_number_customer_common_ary'] = $co['e_number_customer_common_ary'] ?? [];
            $result['e_number_customer_new_ary'] = $co['e_number_customer_new_ary'] ?? [];
            $result['e_number_contract_ary'] = $co['e_number_contract_ary'] ?? [];
            $result['e_number_wr_contract_ary'] = $co['e_number_wr_contract_ary'] ?? [];
//            $result['e_settlement_contract_ary'] = $co['e_settlement_contract_ary'] ?? [];

            $result['e_number_contract'] = $co['e_number_contract'] ?? 0;
            $result['e_commission_sale'] = $co['e_commission_sale'] ?? 0;
            $result['e_number_customer'] = $co['e_number_customer'] ?? 0;
            $result['e_revenue_contract'] = $co['e_revenue_contract'] ?? 0;
            $result['e_number_wr_contract'] = $co['e_number_wr_contract'] ?? 0;
            $result['e_wr_commission_sale'] = $co['e_wr_commission_sale'] ?? 0;
            $result['e_wr_number_customer'] = $co['e_wr_number_customer'] ?? 0;
            $result['e_wr_revenue_contract'] = $co['e_wr_revenue_contract'] ?? 0;
//            $result['e_commission_sale_settlement'] = $co['e_commission_sale_settlement'] ?? 0;

            $result['e_total_contract_quantity'] = ($co['e_number_contract'] ?? 0) + ($co['e_number_wr_contract'] ?? 0);
            $result['e_total_commission_sale_value'] = ($co['e_commission_sale'] ?? 0) + ($co['e_wr_commission_sale'] ?? 0);
            $result['e_total_revenue_contract'] = ($co['e_revenue_contract'] ?? 0) + ($co['e_wr_revenue_contract'] ?? 0);

            $arr_e_number_customer_following = array_unique(array_merge( array_filter(explode(',', $co['e_number_customer_following'] ?? '')),  array_filter(explode(',', $co['e_wr_number_customer_following'] ?? ''))));
            $arr_e_number_customer_common = array_unique(array_merge( array_filter(explode(',', $co['e_number_customer_common'] ?? '')),  array_filter(explode(',', $co['e_wr_number_customer_common'] ?? '')) ));
            $arr_e_number_customer_new = array_unique(array_merge( array_filter(explode(',', $co['e_number_customer_new'] ?? '')), array_filter(explode(',', $co['e_wr_number_customer_new'] ?? ''))));

            $result['e_number_customer_following'] = count($arr_e_number_customer_following);
            $result['e_number_customer_common'] = count($arr_e_number_customer_common);
            $result['e_number_customer_new'] = count($arr_e_number_customer_new);

            $result['e_total_number_customer'] = $result['e_number_customer_following'] + $result['e_number_customer_common']  + $result['e_number_customer_new'];

            // % hd hãng
            $per_order_quantity = ((int)$result['order_quantity']) ? ($result['e_number_contract'] / $result['order_quantity']) * 100 : 0;
            $result['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

            $per_order_quantity_value = ((int)$result['order_quantity_value']) ? ($result['e_revenue_contract'] / $result['order_quantity_value']) * 100 : 0;
            $result['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

            $per_standard_sale = ((int)$result['standard_sale']) ? ($result['e_commission_sale'] / $result['standard_sale']) * 100 : 0;
            $result['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

            // % hd dich vu
            $per_service_quantity = ((int)$result['service_quantity']) ? ($result['e_number_wr_contract'] / $result['service_quantity']) * 100 : 0;
            $result['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

            $per_service_quantity_value = ((int)$result['service_quantity_value']) ? ($result['e_wr_revenue_contract'] / $result['service_quantity_value']) * 100 : 0;
            $result['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

            $per_service_standard_sale = ((int)$result['service_standard_sale']) ? ($result['e_wr_commission_sale'] / $result['service_standard_sale']) * 100 : 0;
            $result['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

            // % khách hàng
            $per_number_customer_following = ((int)$result['number_customer_following']) ? ($result['e_number_customer_following'] / $result['number_customer_following']) * 100 : 0;
            $result['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);

            $per_number_customer_common = ((int)$result['number_customer_common']) ? ($result['e_number_customer_common'] / $result['number_customer_common']) * 100 : 0;
            $result['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);

            $per_number_customer_new = ((int)$result['number_customer_new']) ? ($result['e_number_customer_new'] / $result['number_customer_new']) * 100 : 0;
            $result['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);

            $per_total_number_customer = ((int)$result['total_number_customer']) ? ($result['e_total_number_customer'] / $result['total_number_customer']) * 100 : 0;
            $result['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);

            // tổng cộng
            $per_total_quantity = ((int)$result['total_quantity']) ? ($result['e_total_contract_quantity'] / $result['total_quantity']) * 100 : 0;
            $result['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

            $per_total_quantity_value = ((int)$result['total_quantity_value']) ? ($result['e_total_revenue_contract'] / $result['total_quantity_value']) * 100 : 0;
            $result['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

            $per_total_standard_sale = ((int)$result['total_standard_sale']) ? ($result['e_total_commission_sale_value'] / $result['total_standard_sale']) * 100 : 0;
            $result['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);
        } else {
            $result['e_number_customer_following_ary'] = [];
            $result['e_number_customer_common_ary'] = [];
            $result['e_number_customer_new_ary'] = [];
            $result['e_number_contract_ary'] = [];
            $result['e_number_wr_contract_ary'] = [];
//            $result['e_settlement_contract_ary'] = [];

            $result['e_number_contract'] = 0;
            $result['e_commission_sale'] = 0;
            $result['e_number_customer'] = 0;
            $result['e_revenue_contract'] = 0;
            $result['e_number_wr_contract'] = 0;
            $result['e_wr_commission_sale'] = 0;
            $result['e_wr_number_customer'] = 0;
            $result['e_wr_revenue_contract'] = 0;

            $result['e_total_contract_quantity'] = 0;
            $result['e_total_commission_sale_value'] = 0;
            $result['e_total_number_customer'] = 0;
            $result['e_total_revenue_contract'] = 0;
//            $result['e_commission_sale_settlement'] = 0;

            $result['e_number_customer_following'] =  0;
            $result['e_number_customer_common'] =  0;
            $result['e_number_customer_new'] =  0;

            // % hd hãng
            $per_order_quantity = ((int)$result['order_quantity'] ?? 0) ? ($result['e_number_contract'] / $result['order_quantity']) * 100 : 0;
            $result['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

            $per_order_quantity_value = ((int)$result['order_quantity_value']) ? ($result['e_revenue_contract'] / $result['order_quantity_value']) * 100 : 0;
            $result['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

            $per_standard_sale = ((int)$result['standard_sale']) ? ($result['e_commission_sale'] / $result['standard_sale']) * 100 : 0;
            $result['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

            // % hd dich vu
            $per_service_quantity = ((int)$result['service_quantity']) ? ($result['e_number_wr_contract'] / $result['service_quantity']) * 100 : 0;
            $result['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

            $per_service_quantity_value = ((int)$result['service_quantity_value']) ? ($result['e_wr_revenue_contract'] / $result['service_quantity_value']) * 100 : 0;
            $result['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

            $per_service_standard_sale = ((int)$result['service_standard_sale']) ? ($result['e_wr_commission_sale'] / $result['service_standard_sale']) * 100 : 0;
            $result['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

            // % khách hàng
            $per_number_customer_following = ((int)$result['number_customer_following']) ? ($result['e_number_customer_following'] / $result['number_customer_following']) * 100 : 0;
            $result['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);

            $per_number_customer_common = ((int)$result['number_customer_common']) ? ($result['e_number_customer_common'] / $result['number_customer_common']) * 100 : 0;
            $result['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);

            $per_number_customer_new = ((int)$result['number_customer_new']) ? ($result['e_number_customer_new'] / $result['number_customer_new']) * 100 : 0;
            $result['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);

            $per_total_number_customer = ((int)$result['total_number_customer']) ? ($result['e_total_number_customer'] / $result['total_number_customer']) * 100 : 0;
            $result['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);

            // tổng cộng
            $per_total_quantity = ((int)$result['total_quantity']) ? ($result['e_total_contract_quantity'] / $result['total_quantity']) * 100 : 0;
            $result['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

            $per_total_quantity_value = ((int)$result['total_quantity_value']) ? ($result['e_total_revenue_contract'] / $result['total_quantity_value']) * 100 : 0;
            $result['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

            $per_total_standard_sale = ((int)$result['total_standard_sale']) ? ($result['e_total_commission_sale_value'] / $result['total_standard_sale']) * 100 : 0;
            $result['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);

            $per_settlement_standard_value = ((int)$result['settlement_standard_value']) ? ($result['e_commission_sale_settlement'] / $result['settlement_standard_value']) * 100 : 0;
            $result['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);
        }
        return $result;
    }

    public static function mapPlanWithEmplement($plans, $elements, $condition) {
        $mergedCollection = new Collection();
        foreach ($plans as $item) {
            // Find the corresponding item in the second collection
            $correspondingItem = $elements->first(function ($item1) use ($item, $condition) {
                return $item1[$condition] === $item[$condition];
            });
            if ($correspondingItem) {
                $mergedItem = collect($item)->merge($correspondingItem);
                $mergedItem = $mergedItem->toArray();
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

                $mergedItem['e_number_customer_following_ary'] = $mergedItem['e_number_customer_following_ary'] ?? [];
                $mergedItem['e_number_customer_common_ary'] = $mergedItem['e_number_customer_common_ary'] ?? [];
                $mergedItem['e_number_customer_new_ary'] = $mergedItem['e_number_customer_new_ary'] ?? [];
                $mergedItem['e_number_contract_ary'] = $mergedItem['e_number_contract_ary'] ?? [];
                $mergedItem['e_number_wr_contract_ary'] = $mergedItem['e_number_wr_contract_ary'] ?? [];
//                $mergedItem['e_settlement_contract_ary'] = $mergedItem['e_settlement_contract_ary'] ?? [];

                $mergedItem['e_number_contract'] = $mergedItem['e_number_contract'] ?? 0;
                $mergedItem['e_commission_sale'] = $mergedItem['e_commission_sale'] ?? 0;
                $mergedItem['e_number_customer'] = $mergedItem['e_number_customer'] ?? 0;
                $mergedItem['e_revenue_contract'] = $mergedItem['e_revenue_contract'] ?? 0;
                $mergedItem['e_number_wr_contract'] = $mergedItem['e_number_wr_contract'] ?? 0;
                $mergedItem['e_wr_commission_sale'] = $mergedItem['e_wr_commission_sale'] ?? 0;
                $mergedItem['e_wr_number_customer'] = $mergedItem['e_wr_number_customer'] ?? 0;
                $mergedItem['e_wr_revenue_contract'] = $mergedItem['e_wr_revenue_contract'] ?? 0;
//                $mergedItem['e_commission_sale_settlement'] = $mergedItem['e_commission_sale_settlement'] ?? 0;

                $mergedItem['e_total_contract_quantity'] = ($mergedItem['e_number_contract'] ?? 0) + ($mergedItem['e_number_wr_contract'] ?? 0);
                $mergedItem['e_total_commission_sale_value'] = ($mergedItem['e_commission_sale'] ?? 0) + ($mergedItem['e_wr_commission_sale'] ?? 0);
                $mergedItem['e_total_revenue_contract'] = ($mergedItem['e_revenue_contract'] ?? 0) + ($mergedItem['e_wr_revenue_contract'] ?? 0);

                $arr_e_number_customer_following = array_unique(array_merge( array_filter(explode(',', $mergedItem['e_number_customer_following'] ?? '')),  array_filter(explode(',', $mergedItem['e_wr_number_customer_following'] ?? ''))));
                $arr_e_number_customer_common = array_unique(array_merge( array_filter(explode(',', $mergedItem['e_number_customer_common'] ?? '')),  array_filter(explode(',', $mergedItem['e_wr_number_customer_common'] ?? '')) ));
                $arr_e_number_customer_new = array_unique(array_merge( array_filter(explode(',', $mergedItem['e_number_customer_new'] ?? '')), array_filter(explode(',', $mergedItem['e_wr_number_customer_new'] ?? ''))));

                $mergedItem['e_number_customer_following'] = count($arr_e_number_customer_following);
                $mergedItem['e_number_customer_common'] = count($arr_e_number_customer_common);
                $mergedItem['e_number_customer_new'] = count($arr_e_number_customer_new);

                $mergedItem['e_total_number_customer'] = $mergedItem['e_number_customer_following'] + $mergedItem['e_number_customer_common']  + $mergedItem['e_number_customer_new'];

                // % hd hãng
                $per_order_quantity = ((int)$mergedItem['order_quantity']) ? ($mergedItem['e_number_contract'] / $mergedItem['order_quantity']) * 100 : 0;
                $mergedItem['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

                $per_order_quantity_value = ((int)$mergedItem['order_quantity_value']) ? ($mergedItem['e_revenue_contract'] / $mergedItem['order_quantity_value']) * 100 : 0;
                $mergedItem['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

                $per_standard_sale = ((int)$mergedItem['standard_sale']) ? ($mergedItem['e_commission_sale'] / $mergedItem['standard_sale']) * 100 : 0;
                $mergedItem['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

                // % hd dich vu
                $per_service_quantity = ((int)$mergedItem['service_quantity']) ? ($mergedItem['e_number_wr_contract'] / $mergedItem['service_quantity']) * 100 : 0;
                $mergedItem['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

                $per_service_quantity_value = ((int)$mergedItem['service_quantity_value']) ? ($mergedItem['e_wr_revenue_contract'] / $mergedItem['service_quantity_value']) * 100 : 0;
                $mergedItem['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

                $per_service_standard_sale = ((int)$mergedItem['service_standard_sale']) ? ($mergedItem['e_wr_commission_sale'] / $mergedItem['service_standard_sale']) * 100 : 0;
                $mergedItem['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

                // % khách hàng
                $per_number_customer_following = ((int)$mergedItem['number_customer_following']) ? ($mergedItem['e_number_customer_following'] / $mergedItem['number_customer_following']) * 100 : 0;
                $mergedItem['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);

                $per_number_customer_common = ((int)$mergedItem['number_customer_common']) ? ($mergedItem['e_number_customer_common'] / $mergedItem['number_customer_common']) * 100 : 0;
                $mergedItem['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);

                $per_number_customer_new = ((int)$mergedItem['number_customer_new']) ? ($mergedItem['e_number_customer_new'] / $mergedItem['number_customer_new']) * 100 : 0;
                $mergedItem['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);

                $per_total_number_customer = ((int)$mergedItem['total_number_customer']) ? ($mergedItem['e_total_number_customer'] / $mergedItem['total_number_customer']) * 100 : 0;
                $mergedItem['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);

                // tổng cộng
                $per_total_quantity = ((int)$mergedItem['total_quantity']) ? ($mergedItem['e_total_contract_quantity'] / $mergedItem['total_quantity']) * 100 : 0;
                $mergedItem['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

                $per_total_quantity_value = ((int)$mergedItem['total_quantity_value']) ? ($mergedItem['e_total_revenue_contract'] / $mergedItem['total_quantity_value']) * 100 : 0;
                $mergedItem['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

                $per_total_standard_sale = ((int)$mergedItem['total_standard_sale']) ? ($mergedItem['e_total_commission_sale_value'] / $mergedItem['total_standard_sale']) * 100 : 0;
                $mergedItem['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);
            } else {
                $item['e_number_customer_following_ary'] = [];
                $item['e_number_customer_common_ary'] = [];
                $item['e_number_customer_new_ary'] = [];
                $item['e_number_contract_ary'] = [];
                $item['e_number_wr_contract_ary'] = [];
//                $item['e_settlement_contract_ary'] = [];

                $item['e_number_contract'] = 0;
                $item['e_commission_sale'] = 0;
                $item['e_number_customer'] = 0;
                $item['e_revenue_contract'] = 0;
                $item['e_number_wr_contract'] = 0;
                $item['e_wr_commission_sale'] = 0;
                $item['e_wr_number_customer'] = 0;
                $item['e_wr_revenue_contract'] = 0;

                $item['e_total_contract_quantity'] = 0;
                $item['e_total_commission_sale_value'] = 0;
                $item['e_total_number_customer'] = 0;
                $item['e_total_revenue_contract'] = 0;
//                $item['e_commission_sale_settlement'] = 0;

                $item['e_number_customer_following'] =  0;
                $item['e_number_customer_common'] =  0;
                $item['e_number_customer_new'] =  0;

                // % hd hãng
                $per_order_quantity = ((int)$item['order_quantity']) ? ($item['e_number_contract'] /$item['order_quantity']) * 100 : 0;
                $item['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

                $per_order_quantity_value = ((int)$item['order_quantity_value']) ? ($item['e_revenue_contract'] /$item['order_quantity_value']) * 100 : 0;
                $item['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

                $per_standard_sale = ((int)$item['standard_sale']) ? ($item['e_commission_sale'] /$item['standard_sale']) * 100 : 0;
                $item['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

                // % hd dich vu
                $per_service_quantity = ((int)$item['service_quantity']) ? ($item['e_number_wr_contract'] /$item['service_quantity']) * 100 : 0;
                $item['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

                $per_service_quantity_value = ((int)$item['service_quantity_value']) ? ($item['e_wr_revenue_contract'] /$item['service_quantity_value']) * 100 : 0;
                $item['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

                $per_service_standard_sale = ((int)$item['service_standard_sale']) ? ($item['e_wr_commission_sale'] /$item['service_standard_sale']) * 100 : 0;
                $item['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

                // % khách hàng
                $per_number_customer_following = ((int)$item['number_customer_following']) ? ($item['e_number_customer_following'] /$item['number_customer_following']) * 100 : 0;
                $item['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);

                $per_number_customer_common = ((int)$item['number_customer_common']) ? ($item['e_number_customer_common'] /$item['number_customer_common']) * 100 : 0;
                $item['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);

                $per_number_customer_new = ((int)$item['number_customer_new']) ? ($item['e_number_customer_new'] /$item['number_customer_new']) * 100 : 0;
                $item['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);

                $per_total_number_customer = ((int)$item['total_number_customer']) ? ($item['e_total_number_customer'] /$item['total_number_customer']) * 100 : 0;
                $item['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);

                // tổng cộng
                $per_total_quantity = ((int)$item['total_quantity']) ? ($item['e_total_contract_quantity'] /$item['total_quantity']) * 100 : 0;
                $item['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

                $per_total_quantity_value = ((int)$item['total_quantity_value']) ? ($item['e_total_revenue_contract'] /$item['total_quantity_value']) * 100 : 0;
                $item['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

                $per_total_standard_sale = ((int)$item['total_standard_sale']) ? ($item['e_total_commission_sale_value'] /$item['total_standard_sale']) * 100 : 0;
                $item['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);

                $per_settlement_standard_value = ((int)$item['settlement_standard_value']) ? ($item['e_commission_sale_settlement'] /$item['settlement_standard_value']) * 100 : 0;
                $item['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);
                $mergedItem = $item;
            }
            // Add the merged item to the merged collection
            $mergedCollection->push(collect($mergedItem));
        }

        $filteredCollection = $elements->filter(function ($item) use ($plans, $condition) {
            $departmentId = $item[$condition];
            return !$plans->contains($condition, $departmentId);
        });

        foreach ($filteredCollection as $item) {
            if ($item) {
                $item['number_customer_common'] = 0;
                $item['number_customer_new'] = 0;
                $item['number_customer_following'] = 0;
                $item['total_number_customer'] = 0;
                $item['number_customer_following_ary'] = [];
                $item['number_customer_common_ary'] = [];
                $item['number_customer_new_ary'] = [];
                $item['order_quantity'] = 0;
                $item['order_quantity_value'] = 0;
                $item['standard_sale'] = 0;
                $item['service_standard_sale'] = 0;
                $item['service_quantity'] = 0;
                $item['service_quantity_value'] = 0;
                $item['total_quantity'] = 0;
                $item['total_quantity_value'] = 0;
                $item['total_standard_sale'] = 0;
                $item['e_number_customer_following_ary'] = $item['e_number_customer_following_ary'] ?? [];
                $item['e_number_customer_common_ary'] = $item['e_number_customer_common_ary'] ?? [];
                $item['e_number_customer_new_ary'] = $item['e_number_customer_new_ary'] ?? [];
                $item['e_number_contract_ary'] = $item['e_number_contract_ary'] ?? [];
                $item['e_number_wr_contract_ary'] = $item['e_number_wr_contract_ary'] ?? [];
//                $item['e_settlement_contract_ary'] = $item['e_settlement_contract_ary'] ?? [];

                $item['e_number_contract'] = $item['e_number_contract'] ?? 0;
                $item['e_commission_sale'] = $item['e_commission_sale'] ?? 0;
                $item['e_number_customer'] = $item['e_number_customer'] ?? 0;
                $item['e_revenue_contract'] = $item['e_revenue_contract'] ?? 0;
                $item['e_number_wr_contract'] = $item['e_number_wr_contract'] ?? 0;
                $item['e_wr_commission_sale'] = $item['e_wr_commission_sale'] ?? 0;
                $item['e_wr_number_customer'] = $item['e_wr_number_customer'] ?? 0;
                $item['e_wr_revenue_contract'] = $item['e_wr_revenue_contract'] ?? 0;
//                $item['e_commission_sale_settlement'] = $item['e_commission_sale_settlement'] ?? 0;

                $item['e_total_contract_quantity'] = ($item['e_number_contract'] ?? 0) + ($item['e_number_wr_contract'] ?? 0);
                $item['e_total_commission_sale_value'] = ($item['e_commission_sale'] ?? 0) + ($item['e_wr_commission_sale'] ?? 0);
                $item['e_total_revenue_contract'] = ($item['e_revenue_contract'] ?? 0) + ($item['e_wr_revenue_contract'] ?? 0);

                $arr_e_number_customer_following = array_unique(array_merge( array_filter(explode(',', $item['e_number_customer_following'] ?? '')),  array_filter(explode(',', $item['e_wr_number_customer_following'] ?? ''))));
                $arr_e_number_customer_common = array_unique(array_merge( array_filter(explode(',', $item['e_number_customer_common'] ?? '')),  array_filter(explode(',', $item['e_wr_number_customer_common'] ?? '')) ));
                $arr_e_number_customer_new = array_unique(array_merge( array_filter(explode(',', $item['e_number_customer_new'] ?? '')), array_filter(explode(',', $item['e_wr_number_customer_new'] ?? ''))));

                $item['e_number_customer_following'] = count($arr_e_number_customer_following);
                $item['e_number_customer_common'] = count($arr_e_number_customer_common);
                $item['e_number_customer_new'] = count($arr_e_number_customer_new);

                $item['e_total_number_customer'] = $item['e_number_customer_following'] + $item['e_number_customer_common']  + $item['e_number_customer_new'];

                // % hd hãng
                $per_order_quantity = ((int)$item['order_quantity']) ? ($item['e_number_contract'] / $item['order_quantity']) * 100 : 0;
                $item['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

                $per_order_quantity_value = ((int)$item['order_quantity_value']) ? ($item['e_revenue_contract'] / $item['order_quantity_value']) * 100 : 0;
                $item['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

                $per_standard_sale = ((int)$item['standard_sale']) ? ($item['e_commission_sale'] / $item['standard_sale']) * 100 : 0;
                $item['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

                // % hd dich vu
                $per_service_quantity = ((int)$item['service_quantity']) ? ($item['e_number_wr_contract'] / $item['service_quantity']) * 100 : 0;
                $item['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

                $per_service_quantity_value = ((int)$item['service_quantity_value']) ? ($item['e_wr_revenue_contract'] / $item['service_quantity_value']) * 100 : 0;
                $item['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

                $per_service_standard_sale = ((int)$item['service_standard_sale']) ? ($item['e_wr_commission_sale'] / $item['service_standard_sale']) * 100 : 0;
                $item['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

                // % khách hàng
                $per_number_customer_following = ((int)$item['number_customer_following']) ? ($item['e_number_customer_following'] / $item['number_customer_following']) * 100 : 0;
                $item['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);

                $per_number_customer_common = ((int)$item['number_customer_common']) ? ($item['e_number_customer_common'] / $item['number_customer_common']) * 100 : 0;
                $item['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);

                $per_number_customer_new = ((int)$item['number_customer_new']) ? ($item['e_number_customer_new'] / $item['number_customer_new']) * 100 : 0;
                $item['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);

                $per_total_number_customer = ((int)$item['total_number_customer']) ? ($item['e_total_number_customer'] / $item['total_number_customer']) * 100 : 0;
                $item['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);

                // tổng cộng
                $per_total_quantity = ((int)$item['total_quantity']) ? ($item['e_total_contract_quantity'] / $item['total_quantity']) * 100 : 0;
                $item['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

                $per_total_quantity_value = ((int)$item['total_quantity_value']) ? ($item['e_total_revenue_contract'] / $item['total_quantity_value']) * 100 : 0;
                $item['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

                $per_total_standard_sale = ((int)$item['total_standard_sale']) ? ($item['e_total_commission_sale_value'] / $item['total_standard_sale']) * 100 : 0;
                $item['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);
                $mergedItem = $item;
                // Add the merged item to the merged collection
                $mergedCollection->push(collect($mergedItem));
            }
        }
        return $mergedCollection;
    }

    // thực hiện theo tỉnh thành phố
    public static function getMarketEmplementProvince(&$province, $request, $permissions, $company_id, $queryRevenueContract, $accountDetailsFirmContract, $accountDetailsWrContract) {
        $contractableIds = array_unique($accountDetailsFirmContract);
        $contractableIdsList = implode(',', $contractableIds);

        // hợp đồng hãng thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($addition_annex, $annex) = GetDataForPlanImplementSaleService::getAnnexDataForFirmContract($contractableIds);

        $firm_contracts = FirmContract::query()
            ->fromSub(function ($q) use ($request, $company_id, $annex, $addition_annex, $contractableIdsList) {
                $q->select([
                    'c.province_id',
                    'fc.approved_time',
                    'fc.id',
                    'fc.customer_id',
                    'c.created_at',
//                    'fscd.settlement_contract_id',
//                    DB::raw("(COALESCE(fscd.commission_sale, 0)) as commission_sale_settlement"),

                    DB::raw('fs.commission_sale as revenue_standard'),
                    DB::raw('(fctp.revenue_contract +  COALESCE(fcc.revenue_contract, 0) +
                    (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) -
                    fs.redundancy_cost + COALESCE(annex.revenue_contract, 0)
                     + COALESCE(addition_annex.revenue_contract, 0)) as revenue_contract'),
                ])
                    ->from('firm_contracts as fc')
                    ->join('firm_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
                    ->joinSub(function ($q) use ($contractableIdsList)  {
                        $q->select(['fctp.firm_contract_id',
                            DB::raw('SUM(fctp.root_quantity * fctp.price) as revenue_contract'),
                            DB::raw('SUM(fctp.root_quantity * fctp.standard_price) as revenue_standard'),
                        ])
                            ->from('firm_contract_tab_products as fctp');
                        if (!empty($contractableIdsList)) {
                            $q->whereRaw("firm_contract_id IN ($contractableIdsList)");
                        }
                        $q->groupBy('fctp.firm_contract_id');
                    }, 'fctp', function ($join) {
                        $join->on('fc.id', '=', 'fctp.firm_contract_id');
                    })
                    ->leftJoinSub(function ($q)  use ($contractableIdsList) {
                        $q->select(['fcc.firm_contract_id',
                            DB::raw('SUM(fcc.price) as revenue_contract'),
                            DB::raw('SUM(fcc.standard_price) as revenue_standard')
                        ])
                            ->from('firm_contract_costs as fcc')
                            ->where('fcc.revenue_calculation', 1);
                        if (!empty($contractableIdsList)) {
                            $q->whereRaw("firm_contract_id IN ($contractableIdsList)");
                        }
                        $q->groupBy('fcc.firm_contract_id');
                    }, 'fcc', function ($join) {
                        $join->on('fc.id', '=', 'fcc.firm_contract_id');
                    })
                    ->leftJoinSub($annex, 'annex', function ($join) {
                        $join->on('fc.id', '=', 'annex.parent_contract_id');
                    })
                    ->leftJoinSub($addition_annex, 'addition_annex', function ($join) {
                        $join->on('fc.id', '=', 'addition_annex.parent_contract_id');
                    })
                    ->leftJoinSub(function ($q) {
                        $q->select(['fscd.contractable_id', 'fscd.commission_sale', 'fscd.settlement_contract_id'])
                            ->from('firm_settlement_contract_detail as fscd')
                            ->where('fscd.type', 2);
                    }, 'fscd', function ($join) {
                        $join->on('fc.id', '=', 'fscd.contractable_id');
                    })
                    ->join('customers as c', 'fc.customer_id', '=', 'c.id')
                    ->where('fs.status', 2)
                    ->whereIn('fc.company_id', $company_id)
                    ->whereIn('fc.status', [FirmContract::CO_HIEU_LUC, FirmContract::DANG_QUYET_TOAN, FirmContract::DA_QUYET_TOAN]);
                if (!empty($contractableIdsList)) {
                    $q->join('temp_firm_contract_ids as tci', 'fc.id', '=', 'tci.id');
                    //$q->whereRaw("fc.id IN ($contractableIdsList)");
                }else {
                    $q->whereNull('fc.id');
                }

                if ($request->province_id) {
                    $q->whereIn('c.province_id', $request->province_id);
                }
            }, 'fc')
            ->groupBy('fc.province_id')
            ->select([
                    'fc.province_id',
//                    DB::raw('JSON_ARRAYAGG(fc.settlement_contract_id) as e_settlement_contract_ary'),
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_contract_ary'),
                    DB::raw('COUNT(fc.id) as e_number_contract'),
//                    DB::raw('SUM(fc.commission_sale_settlement) as e_commission_sale_settlement'),
                    DB::raw('SUM(fc.revenue_standard) as e_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_revenue_contract'),
                ]
            )
            ->get();

        foreach ($firm_contracts as $item) {
            $e_number_contract_ary = json_decode($item['e_number_contract_ary'], true) ?? [];
//            $e_settlement_contract_ary = json_decode($item['e_settlement_contract_ary'], true) ?? [];
//            $item['e_settlement_contract_ary'] = array_values(array_filter(array_unique($e_settlement_contract_ary),  function($item) {
//                return $item !== null;
//            })) ?? [];

            $item['e_number_contract_ary'] = array_values(array_filter(array_unique($e_number_contract_ary),  function($item) {
                return $item !== null;
            })) ?? [];

            $item['e_number_wr_contract_ary'] = [];
            $province->push(collect($item));
        }
        // hợp đồng dich vu thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($annex, $addition_annex) = GetDataForPlanImplementSaleService::getAnnexDataForWrContract($queryRevenueContract);
        $contractableIds = array_unique($accountDetailsWrContract);
        $contractableIdsList = implode(',', $contractableIds);

        $wr_contracts = WrServiceContract::query()
            ->fromSub(function ($q) use ($request, $company_id, $annex, $addition_annex, $queryRevenueContract, $contractableIdsList){
                $q->select(
                    [
                        'fc.id', 'c.province_id', 'fs.commission_sale',   'fc.approved_time',   'fc.customer_id',
                        'c.created_at',
                        DB::raw('( (d.revenue_standard + (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) - fs.contingency_expense) + COALESCE(addition_annex.revenue_standard, 0) - COALESCE(annex.revenue_standard, 0)) as revenue_standard'),
                        DB::raw('(d.revenue_contract  + (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) - fs.contingency_expense) + COALESCE(addition_annex.revenue_contract, 0) + COALESCE(addition_annex.revenue_contract, 0) as revenue_contract'),
                    ])
                    ->from('wr_service_contracts as fc')
                    ->join('wr_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
                    ->leftJoinSub($queryRevenueContract, 'd', function ($join) {
                        $join->on('fc.id', '=', 'd.wr_contract_id');
                    })
                    ->leftJoinSub($annex, 'annex', function ($join) {
                        $join->on('fc.id', '=', 'annex.parent_id');
                    })
                    ->leftJoinSub($addition_annex, 'addition_annex', function ($join) {
                        $join->on('fc.id', '=', 'addition_annex.parent_id');
                    })
                    ->join('customers as c', 'fc.customer_id', '=', 'c.id')
                    ->where('fs.status', 2)
                    ->whereIn('fc.company_id', $company_id)
                    ->whereIn('fc.status', [WrServiceContract::CO_HIEU_LUC, WrServiceContract::DANG_QUYET_TOAN, WrServiceContract::DA_QUYET_TOAN]);
                if ($request->province_id) {
                    $q->whereIn('c.province_id', $request->province_id);
                }

                if (!empty($contractableIdsList)) {
                    $q->join('temp_wr_contract_ids as wtci', 'fc.id', '=', 'wtci.id');
                    // $q->whereRaw("fc.id IN ($contractableIdsList)");
                }else {
                    $q->whereNull('fc.id');
                }
            }, 'fc', function ($join) {
                $join->on('sub.contractable_id', '=', 'fc.id');
            })
            ->groupBy('fc.province_id')
            ->select([
                    'fc.province_id',
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_wr_contract_ary'),
                    DB::raw('COUNT(fc.id) as e_number_wr_contract'),
                    DB::raw('SUM(fc.revenue_standard) as e_wr_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_wr_revenue_contract'),
                ]


            )
            ->get();
        foreach ($wr_contracts as $item) {
            self::pushDatasProvince($province, $item);
        }
    }

    // thực hiện theo công ty
    public static function getMarketEmplementCompany(&$company, $request, $permissions, $company_id, $approved_time, $queryRevenueContract, $accountDetailsFirmContract, $accountDetailsWrContract) {
        $contractableIds = array_unique($accountDetailsFirmContract);
        $contractableIdsList = implode(',', $contractableIds);

        // hợp đồng hãng thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($addition_annex, $annex) = GetDataForPlanImplementSaleService::getAnnexDataForFirmContract($contractableIds);

        $firm_contracts = FirmContract::query()
            ->fromSub(function ($q) use ($request, $company_id, $annex, $addition_annex, $contractableIdsList) {
                $q->select([
                    'fc.company_id',
                    'fc.customer_id',
                    'fc.approved_time',
                    'c.province_id',
                    'c.created_at',
//                    'fscd.settlement_contract_id',
                    'fc.id',
//                    DB::raw("(COALESCE(fscd.commission_sale, 0)) as commission_sale_settlement"),
                    DB::raw('fs.commission_sale as revenue_standard'),
                    DB::raw('(fctp.revenue_contract +  COALESCE(fcc.revenue_contract, 0) +
                    (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) -
                    fs.redundancy_cost + COALESCE(annex.revenue_contract, 0)
                     + COALESCE(addition_annex.revenue_contract, 0)) as revenue_contract'),
                ])
                    ->from('firm_contracts as fc')
                    ->join('firm_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
                    ->joinSub(function ($q) use ($contractableIdsList) {
                        $q->select(['fctp.firm_contract_id',
                            DB::raw('SUM(fctp.root_quantity * fctp.price) as revenue_contract'),
                            DB::raw('SUM(fctp.root_quantity * fctp.standard_price) as revenue_standard'),
                        ])
                            ->from('firm_contract_tab_products as fctp');

                        if (!empty($contractableIdsList)) {
                            $q->whereRaw("firm_contract_id IN ($contractableIdsList)");
                        }

                        $q->groupBy('fctp.firm_contract_id');
                    }, 'fctp', function ($join) {
                        $join->on('fc.id', '=', 'fctp.firm_contract_id');
                    })
                    ->leftJoinSub(function ($q) use ($contractableIdsList) {
                        $q->select(['fcc.firm_contract_id',
                            DB::raw('SUM(fcc.price) as revenue_contract'),
                            DB::raw('SUM(fcc.standard_price) as revenue_standard')
                        ])
                            ->from('firm_contract_costs as fcc')
                            ->where('fcc.revenue_calculation', 1);

                        if (!empty($contractableIdsList)) {
                            $q->whereRaw("firm_contract_id IN ($contractableIdsList)");
                        }

                        $q->groupBy('fcc.firm_contract_id');
                    }, 'fcc', function ($join) {
                        $join->on('fc.id', '=', 'fcc.firm_contract_id');
                    })
                    ->leftJoinSub($annex, 'annex', function ($join) {
                        $join->on('fc.id', '=', 'annex.parent_contract_id');
                    })
                    ->leftJoinSub($addition_annex, 'addition_annex', function ($join) {
                        $join->on('fc.id', '=', 'addition_annex.parent_contract_id');
                    })
                    ->leftJoinSub(function ($q) {
                        $q->select(['fscd.contractable_id', 'fscd.commission_sale', 'fscd.settlement_contract_id'])
                            ->from('firm_settlement_contract_detail as fscd')
                            ->where('fscd.type', 2);
                    }, 'fscd', function ($join) {
                        $join->on('fc.id', '=', 'fscd.contractable_id');
                    })
                    ->join('customers as c', 'fc.customer_id', '=', 'c.id')
                    ->where('fs.status', 2)
                    ->where('fc.company_id', $company_id)
                    ->whereNotNull('fc.approved_time')
                    ->whereIn('fc.status', [FirmContract::CO_HIEU_LUC, FirmContract::DANG_QUYET_TOAN, FirmContract::DA_QUYET_TOAN]);

                if (!empty($contractableIdsList)) {
                    //$q->whereRaw("fc.id IN ($contractableIdsList)");
                    $q->join('temp_firm_contract_ids as tci', 'fc.id', '=', 'tci.id');
                }else {
                    $q->whereNull('fc.id');
                }

                if ($request->province_id) {
                    $q->whereIn('c.province_id', $request->province_id);
                }
            }, 'fc')
            ->select([
                    'fc.company_id',
                    'fc.province_id',

                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND fc.approved_time < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN fc.customer_id END)) ) as e_number_customer_following'),
                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND fc.approved_time > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN fc.customer_id END)) ) as e_number_customer_common'),
                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN fc.customer_id END)) ) as e_number_customer_new'),


                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND fc.approved_time < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_following_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND fc.approved_time > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_common_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_new_ary'),


                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_contract_ary'),
//                    DB::raw('JSON_ARRAYAGG(fc.settlement_contract_id) as e_settlement_contract_ary'),

                    DB::raw('COUNT(fc.id) as e_number_contract'),
//                    DB::raw('SUM(fc.commission_sale_settlement) as e_commission_sale_settlement'),

                    DB::raw('SUM(fc.revenue_standard) as e_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_revenue_contract'),
                ]
            )->groupBy('fc.company_id', 'fc.province_id')->get();

        foreach ($firm_contracts as $item) {
            $e_number_customer_following_ary = json_decode($item['e_number_customer_following_ary'], true);
            $e_number_customer_common_ary = json_decode($item['e_number_customer_common_ary'], true);
            $e_number_customer_new_ary = json_decode($item['e_number_customer_new_ary'], true);
            $e_number_contract_ary = json_decode($item['e_number_contract_ary'], true);
//            $e_settlement_contract_ary = json_decode($item['e_settlement_contract_ary'], true);
            $item['e_number_customer_following_ary'] = array_values(array_filter(array_unique($e_number_customer_following_ary),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_common_ary'] = array_values(array_filter(array_unique($e_number_customer_common_ary),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_new_ary'] = array_values(array_filter(array_unique($e_number_customer_new_ary),  function($item) {
                return $item !== null;
            })) ?? [];
//            $item['e_settlement_contract_ary'] = array_values(array_filter(array_unique($e_settlement_contract_ary),  function($item) {
//                return $item !== null;
//            })) ?? [];

            $item['e_number_contract_ary'] = array_values(array_filter(array_unique($e_number_contract_ary),  function($item) {
                return $item !== null;
            })) ?? [];

            $item['e_number_wr_contract_ary'] = [];
            $company->push(collect($item));
        }

        // hợp đồng dich vu thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($annex, $addition_annex) = GetDataForPlanImplementSaleService::getAnnexDataForWrContract($queryRevenueContract);
        $contractableIds = array_unique($accountDetailsWrContract);
        $contractableIdsList = implode(',', $contractableIds);

        $wr_contracts = WrServiceContract::query()
            ->fromSub(function ($q) use ($request, $approved_time, $company_id, $annex, $addition_annex, $queryRevenueContract, $contractableIdsList)  {
                $q->select(
                    [
                        'fc.company_id',
                        'fc.approved_time',
                        'fc.customer_id',
                        'c.created_at',
                        'fc.id', 'c.province_id',
                        DB::raw('( (d.revenue_standard + (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) - fs.contingency_expense) + COALESCE(addition_annex.revenue_standard, 0) - COALESCE(annex.revenue_standard, 0)) as revenue_standard'),
                        DB::raw('(d.revenue_contract  + (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) - fs.contingency_expense) + COALESCE(addition_annex.revenue_contract, 0) + COALESCE(addition_annex.revenue_contract, 0) as revenue_contract'),
                    ])
                    ->from('wr_service_contracts as fc')
                    ->join('wr_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
                    ->leftJoinSub($queryRevenueContract, 'd', function ($join) {
                        $join->on('fc.id', '=', 'd.wr_contract_id');
                    })
                    ->leftJoinSub($annex, 'annex', function ($join) {
                        $join->on('fc.id', '=', 'annex.parent_id');
                    })
                    ->leftJoinSub($addition_annex, 'addition_annex', function ($join) {
                        $join->on('fc.id', '=', 'addition_annex.parent_id');
                    })
                    ->join('customers as c', 'fc.customer_id', '=', 'c.id')
                    ->where('fs.status', 2)
                    ->where('fc.company_id', $company_id)
                    ->whereIn('fc.status', [WrServiceContract::CO_HIEU_LUC, WrServiceContract::DANG_QUYET_TOAN, WrServiceContract::DA_QUYET_TOAN]);
                if ($request->province_id) {
                    $q->whereIn('c.province_id', $request->province_id);
                }

                if (!empty($contractableIdsList)) {
                    $q->join('temp_wr_contract_ids as wtci', 'fc.id', '=', 'wtci.id');
                    //$q->whereRaw("fc.id IN ($contractableIdsList)");
                }else {
                    $q->whereNull('fc.id');
                }
            }, 'fc')
            ->select([
                    'fc.company_id', 'fc.province_id',

                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND fc.approved_time < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN fc.customer_id END)) ) as e_wr_number_customer_following'),
                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND fc.approved_time > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN fc.customer_id END)) ) as e_wr_number_customer_common'),
                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN fc.customer_id END)) ) as e_wr_number_customer_new'),

                    DB::raw('COUNT(fc.id) as e_wr_number_contract'),

                    DB::raw('SUM(fc.revenue_standard) as e_wr_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_wr_revenue_contract'),
                    DB::raw('COUNT(DISTINCT CASE WHEN fc.approved_time < '.Carbon::parse($approved_time)->format('Y-m-d').' THEN fc.customer_id END) as e_number_customer_following'),
                    DB::raw('COUNT(DISTINCT CASE WHEN fc.approved_time >= '.Carbon::parse($approved_time)->format('Y-m-d').' THEN fc.customer_id END) as e_number_customer_common'),
                    DB::raw('COUNT(DISTINCT CASE WHEN fc.created_at > '.Carbon::parse($approved_time)->format('Y-m-d').' THEN fc.customer_id END) as e_number_customer_new'),
                    DB::raw('COUNT(fc.id) as e_number_contract'),
                    DB::raw('SUM(fc.revenue_contract) as e_revenue_contract'),

                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND fc.approved_time < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_following_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND fc.approved_time > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_common_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_new_ary'),

                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_wr_contract_ary'),
                    DB::raw('COUNT(fc.id) as e_number_wr_contract'),
                ]
            )->groupBy('fc.company_id', 'fc.province_id')
            ->get();
        foreach ($wr_contracts as $item) {
            self::pushDatasCompany($company, $item);
        }
        return;
    }

    //  thực hiện theo phòng ban
    public static function getMarketEmplementDepartment(&$department, $request, $permissions, $company_id, $approved_time, $queryRevenueContract, $accountDetailsFirmContract, $accountDetailsWrContract) {
        $contractableIds = array_unique($accountDetailsFirmContract);
        $contractableIdsList = implode(',', $contractableIds);

        // hợp đồng hãng thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($addition_annex, $annex) = GetDataForPlanImplementSaleService::getAnnexDataForFirmContract($contractableIds);

        $firm_contracts = FirmContract::query()
            ->fromSub(function ($q) use ($request, $approved_time, $company_id, $annex, $addition_annex, $contractableIdsList)  {
                $q->select([
                    'fc.id',
                    'fc.company_id',
                    'fc.approved_time',
                    'c.created_at',
                    'c.province_id',
                    'fc.customer_id',
                    'fc.department_id',
                    'departments.name',
//                    'fscd.settlement_contract_id',
//                    DB::raw("COALESCE(fscd.commission_sale, 0) as commission_sale_settlement"),
                    DB::raw('fs.commission_sale as revenue_standard'),
                    DB::raw('(fctp.revenue_contract +  COALESCE(fcc.revenue_contract, 0) +
                    (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) -
                    fs.redundancy_cost + COALESCE(annex.revenue_contract, 0)
                     + COALESCE(addition_annex.revenue_contract, 0)) as revenue_contract'),
                ])
                    ->from('firm_contracts as fc')
                    ->join('departments', 'departments.id', '=', 'fc.department_id')
                    ->join('firm_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
                    ->joinSub(function ($q) use ($contractableIdsList) {
                        $q->select(['fctp.firm_contract_id',
                            DB::raw('SUM(fctp.root_quantity * fctp.price) as revenue_contract'),
                            DB::raw('SUM(fctp.root_quantity * fctp.standard_price) as revenue_standard'),
                        ])
                            ->from('firm_contract_tab_products as fctp');
                        if (!empty($contractableIdsList)) {
                            $q->whereRaw("firm_contract_id IN ($contractableIdsList)");
                        }

                        $q->groupBy('fctp.firm_contract_id');
                    }, 'fctp', function ($join) {
                        $join->on('fc.id', '=', 'fctp.firm_contract_id');
                    })
                    ->leftJoinSub(function ($q) use ($contractableIdsList) {
                        $q->select(['fcc.firm_contract_id',
                            DB::raw('SUM(fcc.price) as revenue_contract'),
                            DB::raw('SUM(fcc.standard_price) as revenue_standard')
                        ])
                            ->from('firm_contract_costs as fcc')
                            ->where('fcc.revenue_calculation', 1);

                        if (!empty($contractableIdsList)) {
                            $q->whereRaw("firm_contract_id IN ($contractableIdsList)");
                        }

                        $q->groupBy('fcc.firm_contract_id');
                    }, 'fcc', function ($join) {
                        $join->on('fc.id', '=', 'fcc.firm_contract_id');
                    })
                    ->leftJoinSub($annex, 'annex', function ($join) {
                        $join->on('fc.id', '=', 'annex.parent_contract_id');
                    })
                    ->leftJoinSub($addition_annex, 'addition_annex', function ($join) {
                        $join->on('fc.id', '=', 'addition_annex.parent_contract_id');
                    })
                    ->leftJoinSub(function ($q) {
                        $q->select(['fscd.contractable_id', 'fscd.commission_sale', 'fscd.settlement_contract_id'])
                            ->from('firm_settlement_contract_detail as fscd')
                            ->where('fscd.type', 2);
                    }, 'fscd', function ($join) {
                        $join->on('fc.id', '=', 'fscd.contractable_id');
                    })
                    ->join('customers as c', 'fc.customer_id', '=', 'c.id')
                    ->where('fs.status', 2)
                    ->where('fc.company_id', $company_id)
                    ->whereIn('fc.status', [FirmContract::CO_HIEU_LUC, FirmContract::DANG_QUYET_TOAN, FirmContract::DA_QUYET_TOAN]);
                if (!empty($contractableIdsList)) {
                    $q->join('temp_firm_contract_ids as tci', 'fc.id', '=', 'tci.id');
                    //$q->whereRaw("fc.id IN ($contractableIdsList)");
                }else {
                    $q->whereNull('fc.id');
                }

                if ($request->province_id) {
                    $q->whereIn('c.province_id', $request->province_id);
                }
            }, 'fc')
            ->select([
                    'fc.id',
                    'fc.company_id',
                    'fc.province_id',
                    'fc.department_id',
                    'fc.name',

                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND fc.approved_time < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN fc.customer_id END)) ) as e_number_customer_following'),
                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND fc.approved_time > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN fc.customer_id END)) ) as e_number_customer_common'),
                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN fc.customer_id END)) ) as e_number_customer_new'),


                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND fc.approved_time < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_following_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND fc.approved_time > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_common_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_new_ary'),


                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_contract_ary'),
//                    DB::raw('JSON_ARRAYAGG(fc.settlement_contract_id) as e_settlement_contract_ary'),

                    DB::raw('COUNT(*) as e_number_contract'),
//                    DB::raw('SUM(fc.commission_sale_settlement) as e_commission_sale_settlement'),
                    DB::raw('COUNT(DISTINCT fc.customer_id) AS e_number_customer'),
                    DB::raw('SUM(fc.revenue_standard) as e_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_revenue_contract'),
                ]
            )
            ->groupBy('fc.department_id', 'fc.company_id', 'fc.province_id')
            ->get();

        foreach ($firm_contracts as $item) {
            $e_number_customer_following_ary = json_decode($item['e_number_customer_following_ary'], true);
            $e_number_customer_common_ary = json_decode($item['e_number_customer_common_ary'], true);
            $e_number_customer_new_ary = json_decode($item['e_number_customer_new_ary'], true);
            $e_number_contract_ary = json_decode($item['e_number_contract_ary'], true);
//            $e_settlement_contract_ary = json_decode($item['e_settlement_contract_ary'], true);
            $item['e_number_customer_following_ary'] = array_values(array_filter(array_unique($e_number_customer_following_ary),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_common_ary'] = array_values(array_filter(array_unique($e_number_customer_common_ary),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_new_ary'] = array_values(array_filter(array_unique($e_number_customer_new_ary),  function($item) {
                return $item !== null;
            })) ?? [];
//            $item['e_settlement_contract_ary'] = array_values(array_filter(array_unique($e_settlement_contract_ary),  function($item) {
//                return $item !== null;
//            })) ?? [];

            $item['e_number_contract_ary'] = array_values(array_filter(array_unique($e_number_contract_ary),  function($item) {
                return $item !== null;
            })) ?? [];

            $item['e_number_wr_contract_ary'] = [];
            $department->push(collect($item));
        }

        // hợp đồng dich vu thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($annex, $addition_annex) = GetDataForPlanImplementSaleService::getAnnexDataForWrContract($queryRevenueContract);
        $contractableIds = array_unique($accountDetailsWrContract);
        $contractableIdsList = implode(',', $contractableIds);

        $wr_contracts = WrServiceContract::query()
            ->fromSub(function ($q) use ($request,  $approved_time, $company_id, $annex, $addition_annex, $queryRevenueContract, $contractableIdsList)  {
                $q->select([
                    'fc.id', 'fc.customer_id', 'fs.commission_sale', 'fc.department_id',  'fc.company_id', 'fc.approved_time',
                    'c.created_at',
                    'c.province_id',
                    'departments.name',
                    DB::raw('( (d.revenue_standard + (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) - fs.contingency_expense) + COALESCE(addition_annex.revenue_standard, 0) - COALESCE(annex.revenue_standard, 0)) as revenue_standard'),
                    DB::raw('(d.revenue_contract  + (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) - fs.contingency_expense) + COALESCE(addition_annex.revenue_contract, 0) + COALESCE(addition_annex.revenue_contract, 0) as revenue_contract'),
                ])
                    ->from('wr_service_contracts as fc')
                    ->join('departments', 'departments.id', '=', 'fc.department_id')
                    ->join('wr_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
                    ->leftJoinSub($queryRevenueContract, 'd', function ($join) {
                        $join->on('fc.id', '=', 'd.wr_contract_id');
                    })
                    ->leftJoinSub($annex, 'annex', function ($join) {
                        $join->on('fc.id', '=', 'annex.parent_id');
                    })
                    ->leftJoinSub($addition_annex, 'addition_annex', function ($join) {
                        $join->on('fc.id', '=', 'addition_annex.parent_id');
                    })
                    ->join('customers as c', 'fc.customer_id', '=', 'c.id')
                    ->where('fs.status', 2)
                    ->where('fc.company_id', $company_id)
                    ->whereIn('fc.status', [WrServiceContract::CO_HIEU_LUC, WrServiceContract::DANG_QUYET_TOAN, WrServiceContract::DA_QUYET_TOAN]);
                if ($request->province_id) {
                    $q->whereIn('c.province_id', $request->province_id);
                }

                if (!empty($contractableIdsList)) {
                    $q->join('temp_wr_contract_ids as wtci', 'fc.id', '=', 'wtci.id');
                    // $q->whereRaw("fc.id IN ($contractableIdsList)");
                }else {
                    $q->whereNull('fc.id');
                }
            }, 'fc', function ($join) {
                $join->on('sub.contractable_id', '=', 'fc.id');
            })->groupBy('fc.department_id', 'fc.company_id', 'fc.province_id')
            ->select([
                    'fc.department_id',
                    'fc.company_id',
                    'fc.province_id',
                    'fc.name',

                    DB::raw('COUNT(DISTINCT CASE WHEN fc.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND fc.approved_time < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_following'),
                    DB::raw('COUNT(DISTINCT CASE WHEN fc.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND fc.approved_time > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_common'),
                    DB::raw('COUNT(DISTINCT CASE WHEN fc.created_at > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_new'),


                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND fc.approved_time < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN fc.customer_id END)) ) as e_wr_number_customer_following'),
                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND fc.approved_time > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN fc.customer_id END)) ) as e_wr_number_customer_common'),
                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN fc.customer_id END)) ) as e_wr_number_customer_new'),


                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND fc.approved_time < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_following_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at < "' . Carbon::parse($approved_time)->format('Y-m-d') . '" AND fc.approved_time > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_common_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at > "' . Carbon::parse($approved_time)->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_new_ary'),


                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_wr_contract_ary'),

                    DB::raw('COUNT(fc.id) as e_number_wr_contract'),
                    DB::raw('COUNT(DISTINCT fc.customer_id) AS e_wr_number_customer'),

                    DB::raw('SUM(fc.revenue_standard) as e_wr_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_wr_revenue_contract'),
                ]
            )
            ->get();

        foreach ($wr_contracts as $item) {
            self::pushDatasDepartment($department, $item);
        }
        return;
    }

    // thực hiện theo nhân viên
    public static function getMarketEmplementEmployee(&$employee, $request, $permissions, $approveTime, $queryRevenueContract, $accountDetailsFirmContract, $accountDetailsWrContract) {
        $contractableIds = array_unique($accountDetailsFirmContract);
        $contractableIdsList = implode(',', $contractableIds);
        // hợp đồng hãng thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($addition_annex, $annex) = GetDataForPlanImplementSaleService::getAnnexDataForFirmContract($contractableIds);

        $firm_contracts = FirmContract::query()
            ->fromSub(function ($q) use ($request, $permissions, $annex, $addition_annex, $contractableIdsList) {
                $q->select([
                    'fc.id',
                    'fc.customer_id',
                    'fc.department_id',
                    'fc.created_by',
                    'fc.company_id',
                    'c.province_id',
                    'fc.approved_time',
                    'c.created_at',
                    'departments.name',
                    'provinces.name as province_name',
                    'companies.name as company_name',
                    'ef.fullname',
                    DB::raw('fs.commission_sale as revenue_standard'),
                    DB::raw('(fctp.revenue_contract +  COALESCE(fcc.revenue_contract, 0) +
                    (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) -
                    fs.redundancy_cost + COALESCE(annex.revenue_contract, 0)
                     + COALESCE(addition_annex.revenue_contract, 0)) as revenue_contract'),
                ])
                    ->from('firm_contracts as fc')
                    ->leftJoin('employees as e', 'e.id', '=', 'fc.created_by')
                    ->leftJoin('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
                    ->join('departments', 'departments.id', '=', 'fc.department_id')
                    ->join('companies', 'companies.id', '=', 'fc.company_id')
                    ->join('firm_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
                    ->joinSub(function ($q) use ($contractableIdsList) {
                        $q->select(['fctp.firm_contract_id',
                            DB::raw('SUM(fctp.root_quantity * fctp.price) as revenue_contract'),
                            DB::raw('SUM(fctp.root_quantity * fctp.standard_price) as revenue_standard'),
                        ])
                            ->from('firm_contract_tab_products as fctp');

                        if (!empty($contractableIdsList)) {
                            $q->whereRaw("firm_contract_id IN ($contractableIdsList)");
                        }

                        $q->groupBy('fctp.firm_contract_id');
                    }, 'fctp', function ($join) {
                        $join->on('fc.id', '=', 'fctp.firm_contract_id');
                    })
                    ->leftJoinSub(function ($q) use ($contractableIdsList) {
                        $q->select(['fcc.firm_contract_id',
                                DB::raw('SUM(fcc.price) as revenue_contract'),
                                DB::raw('SUM(fcc.standard_price) as revenue_standard')                            ]
                        )
                            ->from('firm_contract_costs as fcc')
                            ->where('fcc.revenue_calculation', 1);

                        if (!empty($contractableIdsList)) {
                            $q->whereRaw("firm_contract_id IN ($contractableIdsList)");
                        }

                        $q->groupBy('fcc.firm_contract_id');
                    }, 'fcc', function ($join) {
                        $join->on('fc.id', '=', 'fcc.firm_contract_id');
                    })
                    ->leftJoinSub($annex, 'annex', function ($join) {
                        $join->on('fc.id', '=', 'annex.parent_contract_id');
                    })
                    ->leftJoinSub($addition_annex, 'addition_annex', function ($join) {
                        $join->on('fc.id', '=', 'addition_annex.parent_contract_id');
                    })
                    ->leftJoinSub(function ($q) {
                        $q->select(['fscd.contractable_id', 'fscd.commission_sale', 'fscd.settlement_contract_id'])
                            ->from('firm_settlement_contract_detail as fscd')
                            ->where('fscd.type', 2);
                    }, 'fscd', function ($join) {
                        $join->on('fc.id', '=', 'fscd.contractable_id');
                    })
                    ->join('customers as c', 'fc.customer_id', '=', 'c.id')
                    ->join('provinces', 'provinces.id', '=', 'c.province_id')
                    ->where('fs.status', 2)
                    ->whereIn('fc.status', [FirmContract::CO_HIEU_LUC, FirmContract::DANG_QUYET_TOAN, FirmContract::DA_QUYET_TOAN]);
                if (!empty($contractableIdsList)) {
                    $q->join('temp_firm_contract_ids as tci', 'fc.id', '=', 'tci.id');
                }else {
                    $q->whereNull('fc.id');
                }

                $q = self::searchFilter($q, $request, $permissions);

            }, 'fc')->groupBy(
                'fc.created_by',
                'fc.department_id',
                'fc.company_id',
                'fc.province_id')
            ->select([
                    'fc.department_id',
                    'fc.created_by',
                    'fc.province_id',
                    'fc.company_id',
                    'fc.fullname',
                    'fc.name',
                    'fc.province_name',
                    'fc.company_name',
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_contract_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at < "' . Carbon::parse($approveTime)->format('Y-m-d') . '" AND fc.approved_time < "' . Carbon::parse($approveTime)->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_following_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at < "' . Carbon::parse($approveTime)->format('Y-m-d') . '" AND fc.approved_time > "' . Carbon::parse($approveTime)->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_common_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at > "' . Carbon::parse($approveTime)->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_new_ary'),
                    DB::raw('SUM(fc.revenue_standard) as e_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_revenue_contract'),
                ]
            )
            ->get();
        foreach ($firm_contracts as $item) {
            $e_number_customer_following = json_decode($item['e_number_customer_following_ary'], true);
            $e_number_customer_common = json_decode($item['e_number_customer_common_ary'], true);
            $e_number_customer_new = json_decode($item['e_number_customer_new_ary'], true);
            $e_number_contract_ary = json_decode($item['e_number_contract_ary'], true);
            $item['e_number_customer_following_ary'] = array_values(array_filter(array_unique($e_number_customer_following),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_common_ary'] = array_values(array_filter(array_unique($e_number_customer_common),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_new_ary'] = array_values(array_filter(array_unique($e_number_customer_new),  function($item) {
                return $item !== null;
            })) ?? [];

            $item['e_number_contract_ary'] = array_values(array_filter(array_unique($e_number_contract_ary),  function($item) {
                return $item !== null;
            })) ?? [];

            $item['e_number_wr_contract_ary'] = [];
            $item['e_wr_commission_sale'] = 0;
            $item['e_wr_revenue_contract'] = 0;
            $employee->push(collect($item));
        }

        // hợp đồng dich vu thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($annex, $addition_annex) = GetDataForPlanImplementSaleService::getAnnexDataForWrContract($queryRevenueContract);
        $contractableIds = array_unique($accountDetailsWrContract);
        $contractableIdsList = implode(',', $contractableIds);

        $wr_contracts = WrServiceContract::query()
            ->fromSub(function ($q) use ($request, $permissions, $annex, $addition_annex, $queryRevenueContract, $contractableIdsList) {
                $q->select([
                    'fc.id',
                    'fc.customer_id',
                    'fc.department_id',
                    'fc.created_by',
                    'fc.company_id',
                    'c.province_id',
                    'fc.approved_time',
                    'c.created_at',
                    'departments.name',
                    'provinces.name as province_name',
                    'companies.name as company_name',
                    'ef.fullname',
                    DB::raw('( (d.revenue_standard + (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) - fs.contingency_expense) + COALESCE(addition_annex.revenue_standard, 0) - COALESCE(annex.revenue_standard, 0)) as revenue_standard'),
                    DB::raw('(d.revenue_contract  + (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) - fs.contingency_expense) + COALESCE(addition_annex.revenue_contract, 0) + COALESCE(addition_annex.revenue_contract, 0) as revenue_contract'),
                ])
                    ->from('wr_service_contracts as fc')
                    ->leftJoin('employees as e', 'e.id', '=', 'fc.created_by')
                    ->leftJoin('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
                    ->join('departments', 'departments.id', '=', 'fc.department_id')
                    ->join('companies', 'companies.id', '=', 'fc.company_id')
                    ->join('wr_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
                    ->leftJoinSub($queryRevenueContract, 'd', function ($join) {
                        $join->on('fc.id', '=', 'd.wr_contract_id');
                    })
                    ->leftJoinSub($annex, 'annex', function ($join) {
                        $join->on('fc.id', '=', 'annex.parent_id');
                    })
                    ->leftJoinSub($addition_annex, 'addition_annex', function ($join) {
                        $join->on('fc.id', '=', 'addition_annex.parent_id');
                    })
                    ->join('customers as c', 'fc.customer_id', '=', 'c.id')
                    ->join('provinces', 'provinces.id', '=', 'c.province_id')
                    ->where('fs.status', 2)
                    ->whereIn('fc.status', [WrServiceContract::CO_HIEU_LUC, WrServiceContract::DANG_QUYET_TOAN, WrServiceContract::DA_QUYET_TOAN]);

                if (!empty($contractableIdsList)) {
                    $q->join('temp_wr_contract_ids as wtci', 'fc.id', '=', 'wtci.id');
                }else {
                    $q->whereNull('fc.id');
                }

                $q = self::searchFilter($q, $request, $permissions);

            }, 'fc')
            ->groupBy('fc.created_by',
            'fc.department_id',
            'fc.company_id',
            'fc.province_id')
            ->select([
                    'fc.department_id',
                    'fc.created_by',
                    'fc.province_id',
                    'fc.company_id',
                    'fc.fullname',
                    'fc.name',
                    'fc.province_name',
                    'fc.company_name',
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_wr_contract_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at < "' . Carbon::parse($approveTime)->format('Y-m-d') . '" AND fc.approved_time < "' . Carbon::parse($approveTime)->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_following_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at < "' . Carbon::parse($approveTime)->format('Y-m-d') . '" AND fc.approved_time > "' . Carbon::parse($approveTime)->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_common_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at > "' . Carbon::parse($approveTime)->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_new_ary'),
                    DB::raw('SUM(fc.revenue_standard) as e_wr_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_wr_revenue_contract'),
                ]
            )
            ->get();

        foreach ($wr_contracts as $item) {
            self::pushDatasEmployee($employee, $item);
        }

        return;
    }

    // kế hoạch theo công ty
    public static function getMarketPlanCompany($request, $permissions) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        return SalesCompanyPlan::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'c.company_id',
                'p.province_name',
                'p.province_id',
                'companies.name',
                'c.created_at',
                'c.approved_time',
                DB::raw('(c.number_employee_old + c.number_employee_new) as total_number_employee'),
                DB::raw('c.number_employee_new as number_employee_new'),
                DB::raw('SUM(cu.order_quantity) as order_quantity'),
                DB::raw('SUM(cu.order_quantity_value) as order_quantity_value'),
                DB::raw('SUM(cu.standard_sale) as standard_sale'),
                DB::raw('SUM(cu.settlement_standard_value) as settlement_standard_value'),
                DB::raw('SUM(cu.service_quantity) as service_quantity'),
                DB::raw('SUM(cu.service_quantity_value) as service_quantity_value'),
                DB::raw('SUM(cu.service_standard_sale) as service_standard_sale'),
                DB::raw('SUM(cu.total_quantity) as total_quantity'),
                DB::raw('SUM(cu.total_quantity_value) as total_quantity_value'),
                DB::raw('SUM(cu.total_standard_sale) as total_standard_sale'),

                DB::raw('COUNT(DISTINCT p.province_id) AS number_province'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NULL THEN cu.customer_id END) AS number_customer_common'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NULL THEN cu.customer_name END) AS number_customer_new'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NOT NULL THEN cu.customer_id END) AS number_customer_following'),

                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NULL THEN cu.customer_id END) AS number_customer_common_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NULL THEN cu.customer_name END) AS number_customer_new_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NOT NULL THEN cu.customer_id END) AS number_customer_following_ary'),
            ])
                ->from('sales_company_plans as c')
                ->join('sales_department_plans as d', 'd.sales_company_plan_id', '=', 'c.id')
                ->join('sales_employee_plans as e', 'e.sale_department_plan_id', '=', 'd.id')
                ->join('sales_employee_plan_months as m', 'm.sale_employee_plan_id', '=', 'e.id')
                ->join('sales_employee_plan_provinces as p', 'p.sale_employee_plan_month_id', '=', 'm.id')
                ->join('sales_employee_plan_customers as cu', 'cu.sale_employee_plan_province_id', '=', 'p.id')
                ->join('companies', 'companies.id', '=', 'c.company_id')
                ->where('c.status', MarketCompanyPlan::DA_DUYET);
            $query = self::filterSearch($request, $permissions, $query);
            $query->groupBy('c.company_id', 'p.province_id');
        }, 'sub')
            ->select(['*',
                DB::raw('number_customer_common + number_customer_new + number_customer_following AS total_number_customer')
            ])
            ->orderBy($sortColumn, $order)
            ->get();
    }

    // kế hoạch theo tỉnh/tp
    public static function getMarketPlanProvince($request, $permissions) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        return SalesCompanyPlan::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'p.province_id',
                'p.province_name',
                'c.company_id',
                'p.created_at',
                'c.approved_time',
                'p.updated_at',
                DB::raw('SUM(cu.order_quantity) as order_quantity'),
                DB::raw('SUM(cu.order_quantity_value) as order_quantity_value'),
                DB::raw('SUM(cu.standard_sale) as standard_sale'),
                DB::raw('SUM(cu.settlement_standard_value) as settlement_standard_value'),
                DB::raw('SUM(cu.service_quantity) as service_quantity'),
                DB::raw('SUM(cu.service_quantity_value) as service_quantity_value'),
                DB::raw('SUM(cu.service_standard_sale) as service_standard_sale'),
                DB::raw('SUM(cu.total_quantity) as total_quantity'),
                DB::raw('SUM(cu.total_quantity_value) as total_quantity_value'),
                DB::raw('SUM(cu.total_standard_sale) as total_standard_sale'),

                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NULL THEN cu.customer_id END) AS number_customer_common'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NULL THEN cu.customer_name END) AS number_customer_new'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NOT NULL THEN cu.customer_id END) AS number_customer_following'),

                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NULL THEN cu.customer_id END) AS number_customer_common_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NULL THEN cu.customer_name END) AS number_customer_new_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NOT NULL THEN cu.customer_id END) AS number_customer_following_ary'),
            ])
                ->from('sales_company_plans as c')
                ->join('sales_department_plans as d', 'd.sales_company_plan_id', '=', 'c.id')
                ->join('sales_employee_plans as e', 'e.sale_department_plan_id', '=', 'd.id')
                ->join('sales_employee_plan_months as m', 'm.sale_employee_plan_id', '=', 'e.id')
                ->join('sales_employee_plan_provinces as p', 'p.sale_employee_plan_month_id', '=', 'm.id')
                ->join('sales_employee_plan_customers as cu', 'cu.sale_employee_plan_province_id', '=', 'p.id')
                ->join('companies', 'companies.id', '=', 'c.company_id')
                ->where('c.status', MarketCompanyPlan::DA_DUYET);
            $query = self::filterSearch($request, $permissions, $query);
            $query->groupBy('p.province_id');
        }, 'sub')
            ->select(['*',
                DB::raw('number_customer_common + number_customer_new + number_customer_following AS total_number_customer')
            ])
            ->orderBy($sortColumn, $order)
            ->get();
    }

    // kế hoạch theo phòng ban
    public static function getMarketPlanDepartment($request, $permissions) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        return SalesCompanyPlan::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'c.company_id',
                'd.department_id',
                'p.province_id',
                'p.province_name',
                'departments.name',
                'c.created_at',
                'c.approved_time',
                DB::raw('(c.number_employee_old + c.number_employee_new) as total_number_employee'),
                DB::raw('c.number_employee_new as number_employee_new'),
                DB::raw('SUM(cu.order_quantity) as order_quantity'),
                DB::raw('SUM(cu.order_quantity_value) as order_quantity_value'),
                DB::raw('SUM(cu.standard_sale) as standard_sale'),
                DB::raw('SUM(cu.settlement_standard_value) as settlement_standard_value'),
                DB::raw('SUM(cu.service_quantity) as service_quantity'),
                DB::raw('SUM(cu.service_quantity_value) as service_quantity_value'),
                DB::raw('SUM(cu.service_standard_sale) as service_standard_sale'),
                DB::raw('SUM(cu.total_quantity) as total_quantity'),
                DB::raw('SUM(cu.total_quantity_value) as total_quantity_value'),
                DB::raw('SUM(cu.total_standard_sale) as total_standard_sale'),

                DB::raw('COUNT(DISTINCT p.province_id) AS number_province'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NULL THEN cu.customer_id END) AS number_customer_common'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NULL THEN cu.customer_name END) AS number_customer_new'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NOT NULL THEN cu.customer_id END) AS number_customer_following'),

                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NULL THEN cu.customer_id END) AS number_customer_common_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NULL THEN cu.customer_name END) AS number_customer_new_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NOT NULL THEN cu.customer_id END) AS number_customer_following_ary'),
            ])
                ->from('sales_company_plans as c')
                ->join('sales_department_plans as d', 'd.sales_company_plan_id', '=', 'c.id')
                ->join('sales_employee_plans as e', 'e.sale_department_plan_id', '=', 'd.id')
                ->join('sales_employee_plan_months as m', 'm.sale_employee_plan_id', '=', 'e.id')
                ->join('sales_employee_plan_provinces as p', 'p.sale_employee_plan_month_id', '=', 'm.id')
                ->join('sales_employee_plan_customers as cu', 'cu.sale_employee_plan_province_id', '=', 'p.id')
                ->join('companies', 'companies.id', '=', 'c.company_id')
                ->join('departments', 'departments.id', '=', 'd.department_id')
                ->where('c.status', MarketCompanyPlan::DA_DUYET);
            $query = self::filterSearch($request, $permissions, $query);
            $query->groupBy(['d.department_id', 'c.company_id', 'p.province_id']);
        }, 'sub')
            ->select(['*', DB::raw('number_customer_common + number_customer_new + number_customer_following AS total_number_customer')])
            ->orderBy($sortColumn, $order)
            ->get();
    }

    // kế hoạch theo nhân viên
    public static function getMarketPlanEmployee($request, $permissions) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        return SalesCompanyPlan::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'c.company_id',
                'e.created_by',
                'd.department_id',
                'p.province_id',
                'p.province_name',
                'ef.fullname',
                'c.created_at',
                'c.approved_time',
                DB::raw('(c.number_employee_old + c.number_employee_new) as total_number_employee'),
                DB::raw('c.number_employee_new as number_employee_new'),
                DB::raw('SUM(cu.order_quantity) as order_quantity'),
                DB::raw('SUM(cu.order_quantity_value) as order_quantity_value'),
                DB::raw('SUM(cu.standard_sale) as standard_sale'),
                DB::raw('SUM(cu.settlement_standard_value) as settlement_standard_value'),
                DB::raw('SUM(cu.service_quantity) as service_quantity'),
                DB::raw('SUM(cu.service_quantity_value) as service_quantity_value'),
                DB::raw('SUM(cu.service_standard_sale) as service_standard_sale'),
                DB::raw('SUM(cu.total_quantity) as total_quantity'),
                DB::raw('SUM(cu.total_quantity_value) as total_quantity_value'),
                DB::raw('SUM(cu.total_standard_sale) as total_standard_sale'),

                DB::raw('COUNT(DISTINCT p.province_id) AS number_province'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NULL THEN cu.customer_id END) AS number_customer_common'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NULL THEN cu.customer_name END) AS number_customer_new'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NOT NULL THEN cu.customer_id END) AS number_customer_following'),

                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NULL THEN cu.customer_id END) AS number_customer_common_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NULL THEN cu.customer_name END) AS number_customer_new_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NOT NULL THEN cu.customer_id END) AS number_customer_following_ary'),
            ])
                ->from('sales_company_plans as c')
                ->join('sales_department_plans as d', 'd.sales_company_plan_id', '=', 'c.id')
                ->join('sales_employee_plans as e', 'e.sale_department_plan_id', '=', 'd.id')
                ->join('sales_employee_plan_months as m', 'm.sale_employee_plan_id', '=', 'e.id')
                ->join('sales_employee_plan_provinces as p', 'p.sale_employee_plan_month_id', '=', 'm.id')
                ->join('sales_employee_plan_customers as cu', 'cu.sale_employee_plan_province_id', '=', 'p.id')
                ->leftJoin('employees as ep', 'ep.id', '=', 'e.created_by')
                ->leftJoin('employee_infos as ef', 'ep.employee_info_id', '=', 'ef.id')
                ->where('c.status', MarketCompanyPlan::DA_DUYET);
            $query = self::filterSearch($request, $permissions, $query);
            $query->groupBy(
                [
                    'e.created_by',
                    'd.department_id',
                    'c.company_id',
                    'p.province_id'
                ]);
        }, 'sub')
            ->select(['*', DB::raw('number_customer_common + number_customer_new + number_customer_following AS total_number_customer')])
            ->orderBy($sortColumn, $order)
            ->get();
    }

    public static function filterDate($request, $permissions, $query)
    {
        if (isset($request->year)) {
            $query->whereYear('account_details.invoiceable_date_accounting', $request->year);
        }

        if (isset($request->from_month)) {
            $query->whereMonth('account_details.invoiceable_date_accounting', '>=', $request->from_month);
        }

        if (isset($request->to_month)) {
            $query->whereMonth('account_details.invoiceable_date_accounting', '<=', $request->to_month);
        }

        if ($permissions['is_all_company']) {
        } else if($permissions['is_company']) {
            $query->where('account_details.company_id', '=', auth()->user()->info->company_id);
        } else if($permissions['is_department']) {
            $query->where('account_details.department_id', '=', auth()->user()->info->department_id);
        } else if($permissions['is_part']) {
            $query->where('account_details.part_id', '=', auth()->user()->info->part_id);
        } else {
            $query->where('account_details.employee_id', '=', auth()->user()->id);
        }

        if ($request->company_id) {
            $query->where('company_id', $request->company_id);
        }

        if ($request->department_id) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->part_id) {
            $query->where('part_id', $request->part_id);
        }

        if ($request->employee_id) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->contract_code) {
            $query->where('contractable_code', 'like', '%' . $request->contract_code . '%');
        }

        return $query;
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

        if ($request->province_ids) {
            $query->whereIn('p.province_id', $request->province_ids);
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
            $e_number_customer_following_ary = json_decode($item['e_number_customer_following_ary'], true) ?? [];
            $e_number_customer_common_ary = json_decode($item['e_number_customer_common_ary'], true) ?? [];
            $e_number_customer_new_ary = json_decode($item['e_number_customer_new_ary'], true) ?? [];
            $e_number_wr_contract_ary = json_decode($item['e_number_wr_contract_ary'], true) ?? [];
            $merged_e_number_customer_following_ary = array_unique(array_merge($co['e_number_customer_following_ary'] ?? [], $e_number_customer_following_ary)) ?? [];
            $merged_e_number_customer_common_ary = array_unique(array_merge($co['e_number_customer_common_ary'] ?? [], $e_number_customer_common_ary)) ?? [];
            $merged_e_number_customer_new_ary = array_unique(array_merge($co['e_number_customer_new_ary'] ?? [], $e_number_customer_new_ary)) ?? [];
            $co['e_number_customer_following_ary'] = array_values($merged_e_number_customer_following_ary);
            $co['e_number_customer_common_ary'] = array_values($merged_e_number_customer_common_ary);
            $co['e_number_customer_new_ary'] = array_values($merged_e_number_customer_new_ary);
            $co['e_number_wr_contract_ary'] = array_values(array_filter(array_unique($e_number_wr_contract_ary),  function($item) {
                return $item !== null;
            })) ?? [];
            $co['e_number_wr_contract'] = $item['e_number_wr_contract'];
            $co['e_wr_commission_sale'] = $item['e_wr_commission_sale'];
            $co['e_wr_number_customer'] = $item['e_wr_number_customer'];
            $co['e_wr_revenue_contract'] = $item['e_wr_revenue_contract'];

            $co['e_wr_number_customer_following'] = $item['e_wr_number_customer_following'];
            $co['e_wr_number_customer_common'] = $item['e_wr_number_customer_common'];
            $co['e_wr_number_customer_new'] = $item['e_wr_number_customer_new'];

        } else {
            $company->push(collect($item));
        }
    }

    public static function pushDatasProvince(&$province, $item) {
        $co = $province->where('province_id', $item['province_id'])->first();
        if ($co) {
            $e_number_wr_contract_ary = json_decode($item['e_number_wr_contract_ary'], true) ?? [];
            $co['e_number_wr_contract_ary'] = array_values(array_filter(array_unique($e_number_wr_contract_ary),  function($item) {
                return $item !== null;
            })) ?? [];

            $co['e_number_wr_contract'] = $item['e_number_wr_contract'];
            $co['e_wr_commission_sale'] = $item['e_wr_commission_sale'];
            $co['e_wr_revenue_contract'] = $item['e_wr_revenue_contract'];

            $co['e_wr_number_customer_following'] = $item['e_wr_number_customer_following'];
            $co['e_wr_number_customer_common'] = $item['e_wr_number_customer_common'];
            $co['e_wr_number_customer_new'] = $item['e_wr_number_customer_new'];
        } else {
            $province->push(collect($item));
        }
    }

    public static function pushDatasDepartment(&$department, $item) {

        $co = $department->where('department_id', $item['department_id'])->first();
        if ($co) {
            $e_number_customer_following_ary = json_decode($item['e_number_customer_following_ary'], true) ?? [];
            $e_number_customer_common_ary = json_decode($item['e_number_customer_common_ary'], true) ?? [];
            $e_number_customer_new_ary = json_decode($item['e_number_customer_new_ary'], true) ?? [];
            $e_number_wr_contract_ary = json_decode($item['e_number_wr_contract_ary'], true) ?? [];
            if(!is_array($co['e_number_customer_following_ary'])) {
                $co['e_number_customer_following_ary'] = json_decode($co['e_number_customer_following_ary'], true) ?? [];
            }

            if(!is_array($co['e_number_customer_common_ary'])) {
                $co['e_number_customer_common_ary'] = json_decode($co['e_number_customer_common_ary'], true) ?? [];
            }

            if(!is_array($co['e_number_customer_new_ary'])) {
                $co['e_number_customer_new_ary'] = json_decode($co['e_number_customer_new_ary'], true) ?? [];
            }


            $merged_e_number_customer_following_ary = array_unique(array_merge($co['e_number_customer_following_ary'] ?? [], $e_number_customer_following_ary));
            $merged_e_number_customer_common_ary = array_unique(array_merge($co['e_number_customer_common_ary'] ?? [], $e_number_customer_common_ary));
            $merged_e_number_customer_new_ary = array_unique(array_merge($co['e_number_customer_new_ary'] ?? [], $e_number_customer_new_ary));
            $co['e_number_customer_following_ary'] = array_values($merged_e_number_customer_following_ary);
            $co['e_number_customer_common_ary'] = array_values($merged_e_number_customer_common_ary);
            $co['e_number_customer_new_ary'] = array_values($merged_e_number_customer_new_ary);
            $co['e_number_wr_contract_ary'] = array_values(array_filter(array_unique($e_number_wr_contract_ary),  function($item) {
                return $item !== null;
            })) ?? [];
            $co['e_number_wr_contract'] = $item['e_number_wr_contract'];
            $co['e_wr_commission_sale'] = $item['e_wr_commission_sale'];
            $co['e_wr_number_customer'] = $item['e_wr_number_customer'];
            $co['e_wr_revenue_contract'] = $item['e_wr_revenue_contract'];

            $co['e_wr_number_customer_following'] = $item['e_wr_number_customer_following'];
            $co['e_wr_number_customer_common'] = $item['e_wr_number_customer_common'];
            $co['e_wr_number_customer_new'] = $item['e_wr_number_customer_new'];

        } else {
            $department->push(collect($item));
        }
    }

    public static function pushDatasEmployee(&$employee, $item) {
        $co = $employee
            ->where('province_id', $item['province_id'])
            ->where('company_id', $item['company_id'])
            ->where('department_id', $item['department_id'])
            ->where('created_by', $item['created_by'])
            ->first();

        if ($co) {
            $e_number_customer_following = json_decode($item['e_number_customer_following_ary'], true);
            $e_number_customer_common = json_decode($item['e_number_customer_common_ary'], true);
            $e_number_customer_new = json_decode($item['e_number_customer_new_ary'], true);
            $e_number_wr_contract_ary = json_decode($item['e_number_wr_contract_ary'], true);
            $item['e_number_customer_following_ary'] = array_values(array_filter(array_unique($e_number_customer_following),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_common_ary'] = array_values(array_filter(array_unique($e_number_customer_common),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_new_ary'] = array_values(array_filter(array_unique($e_number_customer_new),  function($item) {
                return $item !== null;
            })) ?? [];

            $co['e_number_wr_contract_ary'] = array_values(array_filter(array_unique($e_number_wr_contract_ary),  function($item) {
                return $item !== null;
            })) ?? [];

            $merged_number_customer_following_ary = array_unique(array_merge($co['e_number_customer_following_ary'], $item['e_number_customer_following_ary']));
            $merged_e_number_customer_common_ary = array_unique(array_merge($co['e_number_customer_common_ary'], $item['e_number_customer_common_ary']));
            $merged_e_number_customer_new_ary = array_unique(array_merge($co['e_number_customer_new_ary'], $item['e_number_customer_new_ary']));
            $co['e_number_customer_following_ary'] = array_values($merged_number_customer_following_ary);
            $co['e_number_customer_common_ary'] = array_values($merged_e_number_customer_common_ary);
            $co['e_number_customer_new_ary'] = array_values($merged_e_number_customer_new_ary);
            $co['e_number_wr_contract'] = $item['e_number_wr_contract'];
            $co['e_wr_commission_sale'] = $item['e_wr_commission_sale'];
            $co['e_wr_revenue_contract'] = $item['e_wr_revenue_contract'];
        } else {
            $e_number_customer_following = json_decode($item['e_number_customer_following_ary'], true);
            $e_number_customer_common = json_decode($item['e_number_customer_common_ary'], true);
            $e_number_customer_new = json_decode($item['e_number_customer_new_ary'], true);
            $e_number_wr_contract_ary = json_decode($item['e_number_wr_contract_ary'], true);

            $item['e_number_customer_following_ary'] = array_values(array_filter(array_unique($e_number_customer_following),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_common_ary'] = array_values(array_filter(array_unique($e_number_customer_common),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer_new_ary'] = array_values(array_filter(array_unique($e_number_customer_new),  function($item) {
                return $item !== null;
            })) ?? [];

            $item['e_number_wr_contract_ary'] = array_values(array_filter(array_unique($e_number_wr_contract_ary),  function($item) {
                return $item !== null;
            })) ?? [];

            $item['e_number_contract_ary'] = [];
            $item['e_commission_sale'] = 0;
            $item['e_revenue_contract'] = 0;
            $employee->push(collect($item));
        }
    }

    public static function printDataTable($data, $permissions, $request)
    {
        $rows = '';
        if ($permissions['is_all_company']) {
            foreach ($data['data'] as $index => $province) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $province['province_name']). '</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Kế hoạch</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['total_number_customer']) && $province['total_number_customer'] != 0 ? formatCurrency($province['total_number_customer']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['number_customer_following']) && $province['number_customer_following'] != 0 ? formatCurrency($province['number_customer_following']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['number_customer_common'] ) && $province['number_customer_common'] != 0 ? formatCurrency($province['number_customer_common']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['number_customer_new']) && $province['number_customer_new'] != 0 ? formatCurrency($province['number_customer_new']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['settlement_standard_value']) && $province['settlement_standard_value'] != 0 ? formatCurrency($province['settlement_standard_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['order_quantity']) && $province['order_quantity'] != 0 ? formatCurrency($province['order_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['order_quantity_value']) && $province['order_quantity_value'] != 0 ? formatCurrency($province['order_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['standard_sale']) && $province['standard_sale'] != 0 ? formatCurrency($province['standard_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['service_quantity']) && $province['service_quantity'] != 0 ? formatCurrency($province['service_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['service_quantity_value']) && $province['service_quantity_value'] != 0 ? formatCurrency($province['service_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['service_standard_sale'] ) && $province['service_standard_sale'] != 0 ? formatCurrency($province['service_standard_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['total_quantity']) && $province['total_quantity'] != 0 ? formatCurrency($province['total_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['total_quantity_value']) && $province['total_quantity_value'] != 0 ? formatCurrency($province['total_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['total_standard_sale']) && $province['total_standard_sale'] != 0 ? formatCurrency($province['total_standard_sale']) : '-') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Thực hiện</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['e_total_number_customer']) && $province['e_total_number_customer'] != 0 ? formatCurrency($province['e_total_number_customer']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['e_number_customer_following']) && $province['e_number_customer_following'] != 0 ? formatCurrency($province['e_number_customer_following']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['e_number_customer_common']) && $province['e_number_customer_common'] != 0 ? formatCurrency($province['e_number_customer_common']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['e_number_customer_new']) && $province['e_number_customer_new'] != 0 ? formatCurrency($province['e_number_customer_new']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['e_commission_sale_settlement']) && $province['e_commission_sale_settlement'] != 0 ? formatCurrency($province['e_commission_sale_settlement']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['e_number_contract']) && $province['e_number_contract'] != 0 ? formatCurrency($province['e_number_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['e_revenue_contract']) && $province['e_revenue_contract'] != 0 ? formatCurrency($province['e_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['e_commission_sale']) && $province['e_commission_sale'] != 0 ? formatCurrency($province['e_commission_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['e_number_wr_contract']) && $province['e_number_wr_contract'] != 0 ? formatCurrency($province['e_number_wr_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['e_wr_revenue_contract']) && $province['e_wr_revenue_contract'] != 0 ? formatCurrency($province['e_wr_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['e_wr_commission_sale']) && $province['e_wr_commission_sale'] != 0 ? formatCurrency($province['e_wr_commission_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['e_total_contract_quantity']) && $province['e_total_contract_quantity'] != 0 ? formatCurrency($province['e_total_contract_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['e_total_revenue_contract']) && $province['e_total_revenue_contract'] != 0 ? formatCurrency($province['e_total_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['e_total_commission_sale_value']) && $province['e_total_commission_sale_value'] != 0 ? formatCurrency($province['e_total_commission_sale_value']) : '-') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ hoàn thành</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['per_total_number_customer']) && $province['per_total_number_customer'] != 0 ? ($province['per_total_number_customer'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['per_number_customer_following']) && $province['per_number_customer_following'] != 0 ? ($province['per_number_customer_following'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['per_number_customer_common']) && $province['per_number_customer_common'] != 0 ? ($province['per_number_customer_common'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['per_number_customer_new']) && $province['per_number_customer_new'] != 0 ? ($province['per_number_customer_new'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['per_settlement_standard_value']) && $province['per_settlement_standard_value'] != 0 ? ($province['per_settlement_standard_value'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['per_order_quantity'] ) && $province['per_order_quantity'] != 0 ? ($province['per_order_quantity'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['per_order_quantity_value']) && $province['per_order_quantity_value'] != 0 ? ($province['per_order_quantity_value'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['per_standard_sale']) && $province['per_standard_sale'] != 0 ? ($province['per_standard_sale'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['per_service_quantity']) && $province['per_service_quantity'] != 0 ? ($province['per_service_quantity'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['per_service_quantity_value']) && $province['per_service_quantity_value'] != 0 ? ($province['per_service_quantity_value'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset( $province['per_service_standard_sale']) && $province['per_service_standard_sale'] != 0 ? ($province['per_service_standard_sale'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['per_total_quantity']) && $province['per_total_quantity'] != 0 ? ($province['per_total_quantity'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['per_total_quantity_value']) && $province['per_total_quantity_value'] != 0 ? ($province['per_total_quantity_value'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['per_total_standard_sale']) && $province['per_total_standard_sale'] != 0 ? ($province['per_total_standard_sale'] . '%') : '-') .'</b></td>';
                $rows .= '</tr>';
                foreach ($province['company'] as $companyindex => $company) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. ($index + 1) .'.'. ($companyindex + 1) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $company['name']). '</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Kế hoạch</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['total_number_customer']) && $company['total_number_customer'] != 0 ? formatCurrency($company['total_number_customer']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['number_customer_following']) && $company['number_customer_following'] != 0 ? formatCurrency($company['number_customer_following']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['number_customer_common']) && $company['number_customer_common'] != 0 ? formatCurrency($company['number_customer_common']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['number_customer_new']) && $company['number_customer_new'] != 0 ? formatCurrency($company['number_customer_new']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['settlement_standard_value']) && $company['settlement_standard_value'] != 0 ? formatCurrency($company['settlement_standard_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['order_quantity']) && $company['order_quantity'] != 0 ? formatCurrency($company['order_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['order_quantity_value']) && $company['order_quantity_value'] != 0 ? formatCurrency($company['order_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['standard_sale']) && $company['standard_sale'] != 0 ? formatCurrency($company['standard_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['service_quantity']) && $company['service_quantity'] != 0 ? formatCurrency($company['service_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['service_quantity_value']) && $company['service_quantity_value'] != 0 ? formatCurrency($company['service_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['service_standard_sale']) && $company['service_standard_sale'] != 0 ? formatCurrency($company['service_standard_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['total_quantity']) && $company['total_quantity'] != 0 ? formatCurrency($company['total_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['total_quantity_value']) && $company['total_quantity_value'] != 0 ? formatCurrency($company['total_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['total_standard_sale']) && $company['total_standard_sale'] != 0 ? formatCurrency($company['total_standard_sale']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Thực hiện</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_total_number_customer']) && $company['e_total_number_customer'] != 0 ? formatCurrency($company['e_total_number_customer']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_customer_following']) && $company['e_number_customer_following'] != 0 ? formatCurrency($company['e_number_customer_following']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_customer_common']) && $company['e_number_customer_common'] != 0 ? formatCurrency($company['e_number_customer_common']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_customer_new']) && $company['e_number_customer_new'] != 0 ? formatCurrency($company['e_number_customer_new']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_commission_sale_settlement']) && $company['e_commission_sale_settlement'] != 0 ? formatCurrency($company['e_commission_sale_settlement']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_contract']) && $company['e_number_contract'] != 0 ? formatCurrency($company['e_number_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_revenue_contract']) && $company['e_revenue_contract'] != 0 ? formatCurrency($company['e_revenue_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_commission_sale']) && $company['e_commission_sale'] != 0 ? formatCurrency($company['e_commission_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_wr_contract']) && $company['e_number_wr_contract'] != 0 ? formatCurrency($company['e_number_wr_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_wr_revenue_contract']) && $company['e_wr_revenue_contract'] != 0 ? formatCurrency($company['e_wr_revenue_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_wr_commission_sale']) && $company['e_wr_commission_sale'] != 0 ? formatCurrency($company['e_wr_commission_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_total_contract_quantity']) && $company['e_total_contract_quantity'] != 0 ? formatCurrency($company['e_total_contract_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_total_revenue_contract'] ) && $company['e_total_revenue_contract'] != 0 ? formatCurrency($company['e_total_revenue_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_total_commission_sale_value'] ) && $company['e_total_commission_sale_value'] != 0 ? formatCurrency($company['e_total_commission_sale_value']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ hoàn thành</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_total_number_customer'] ) && $company['per_total_number_customer'] != 0 ? ($company['per_total_number_customer'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_number_customer_following']) && $company['per_number_customer_following'] != 0 ? ($company['per_number_customer_following'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_number_customer_common']) && $company['per_number_customer_common'] != 0 ? ($company['per_number_customer_common'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_number_customer_new']) && $company['per_number_customer_new'] != 0 ? ($company['per_number_customer_new'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_settlement_standard_value']) && $company['per_settlement_standard_value'] != 0 ? ($company['per_settlement_standard_value'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_order_quantity']) && $company['per_order_quantity'] != 0 ? ($company['per_order_quantity'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_order_quantity_value']) && $company['per_order_quantity_value'] != 0 ? ($company['per_order_quantity_value'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_standard_sale']) && $company['per_standard_sale'] != 0 ? ($company['per_standard_sale'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_service_quantity']) && $company['per_service_quantity'] != 0 ? ($company['per_service_quantity'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_service_quantity_value']) && $company['per_service_quantity_value'] != 0 ? ($company['per_service_quantity_value'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_service_standard_sale']) && $company['per_service_standard_sale'] != 0 ? ($company['per_service_standard_sale'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_total_quantity']) && $company['per_total_quantity'] != 0 ? ($company['per_total_quantity'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_total_quantity_value']) && $company['per_total_quantity_value'] != 0 ? ($company['per_total_quantity_value'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_total_standard_sale'] ) && $company['per_total_standard_sale'] != 0 ? ($company['per_total_standard_sale'] . '%') : '-') .'</b></td>';
                    $rows .= '</tr>';
                    foreach ($company['department'] as $departmentIndex => $department) {
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;" rowspan="3"><b>'. ($index + 1) .'.'. ($companyindex + 1) .'.'. ($departmentIndex + 1) .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;" rowspan="3"><b>Tháng '. str_replace('&', ' &amp; ', $department['name']). '</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Kế hoạch</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_number_customer']) && $department['total_number_customer'] != 0 ? formatCurrency($department['total_number_customer']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['number_customer_following']) && $department['number_customer_following'] != 0 ? formatCurrency($department['number_customer_following']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['number_customer_common']) && $department['number_customer_common'] != 0 ? formatCurrency($department['number_customer_common']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['number_customer_new']) && $department['number_customer_new'] != 0 ? formatCurrency($department['number_customer_new']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['settlement_standard_value']) && $department['settlement_standard_value'] != 0 ? formatCurrency($department['settlement_standard_value']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['order_quantity']) && $department['order_quantity'] != 0 ? formatCurrency($department['order_quantity']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['order_quantity_value']) && $department['order_quantity_value'] != 0 ? formatCurrency($department['order_quantity_value']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['standard_sale']) && $department['standard_sale'] != 0 ? formatCurrency($department['standard_sale']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['service_quantity']) && $department['service_quantity'] != 0 ? formatCurrency($department['service_quantity']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['service_quantity_value']) && $department['service_quantity_value'] != 0 ? formatCurrency($department['service_quantity_value']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['service_standard_sale']) && $department['service_standard_sale'] != 0 ? formatCurrency($department['service_standard_sale']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_quantity']) && $department['total_quantity'] != 0 ? formatCurrency($department['total_quantity']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_quantity_value']) && $department['total_quantity_value'] != 0 ? formatCurrency($department['total_quantity_value']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_standard_sale']) && $department['total_standard_sale'] != 0 ? formatCurrency($department['total_standard_sale']) : '-') .'</b></td>';
                        $rows .= '</tr>';
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Thực hiện</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_number_customer']) && $department['e_total_number_customer'] != 0 ? formatCurrency($department['e_total_number_customer']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_customer_following']) && $department['e_number_customer_following'] != 0 ? formatCurrency($department['e_number_customer_following']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_customer_common']) && $department['e_number_customer_common'] != 0 ? formatCurrency($department['e_number_customer_common']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_customer_new']) && $department['e_number_customer_new'] != 0 ? formatCurrency($department['e_number_customer_new']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_commission_sale_settlement']) && $department['e_commission_sale_settlement'] != 0 ? formatCurrency($department['e_commission_sale_settlement']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_contract']) && $department['e_number_contract'] != 0 ? formatCurrency($department['e_number_contract']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_revenue_contract']) && $department['e_revenue_contract'] != 0 ? formatCurrency($department['e_revenue_contract']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_commission_sale']) && $department['e_commission_sale'] != 0 ? formatCurrency($department['e_commission_sale']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_wr_contract']) && $department['e_number_wr_contract'] != 0 ? formatCurrency($department['e_number_wr_contract']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_wr_revenue_contract']) && $department['e_wr_revenue_contract'] != 0 ? formatCurrency($department['e_wr_revenue_contract']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_wr_commission_sale']) && $department['e_wr_commission_sale'] != 0 ? formatCurrency($department['e_wr_commission_sale']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_contract_quantity']) && $department['e_total_contract_quantity'] != 0 ? formatCurrency($department['e_total_contract_quantity']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_revenue_contract']) && $department['e_total_revenue_contract'] != 0 ? formatCurrency($department['e_total_revenue_contract']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_commission_sale_value']) && $department['e_total_commission_sale_value'] != 0 ? formatCurrency($department['e_total_commission_sale_value']) : '-') .'</b></td>';
                        $rows .= '</tr>';
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ hoàn thành</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_number_customer']) && $department['per_total_number_customer'] != 0 ? ($department['per_total_number_customer'] . '%') : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_number_customer_following']) && $department['per_number_customer_following'] != 0 ? ($department['per_number_customer_following'] . '%') : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_number_customer_common']) && $department['per_number_customer_common'] != 0 ? ($department['per_number_customer_common'] . '%') : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_number_customer_new']) && $department['per_number_customer_new'] != 0 ? ($department['per_number_customer_new'] . '%') : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_settlement_standard_value']) && $department['per_settlement_standard_value'] != 0 ? ($department['per_settlement_standard_value'] . '%') : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_order_quantity']) && $department['per_order_quantity'] != 0 ? ($department['per_order_quantity'] . '%') : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_order_quantity_value']) && $department['per_order_quantity_value'] != 0 ? ($department['per_order_quantity_value'] . '%') : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_standard_sale']) && $department['per_standard_sale'] != 0 ? ($department['per_standard_sale'] . '%') : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_quantity']) && $department['per_service_quantity'] != 0 ? ($department['per_service_quantity'] . '%') : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_quantity_value']) && $department['per_service_quantity_value'] != 0 ? ($department['per_service_quantity_value'] . '%') : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_standard_sale']) && $department['per_service_standard_sale'] != 0 ? ($department['per_service_standard_sale'] . '%') : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_quantity']) && $department['per_total_quantity'] != 0 ? ($department['per_total_quantity'] . '%') : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_quantity_value']) && $department['per_total_quantity_value'] != 0 ? ($department['per_total_quantity_value'] . '%') : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_standard_sale']) && $department['per_total_standard_sale'] != 0 ? ($department['per_total_standard_sale'] . '%') : '-') .'</b></td>';
                        $rows .= '</tr>';
                        if (isset($request->expand) && $request->expand) {
                            foreach ($department['employee'] as $employeeindex => $employee) {
                                $rows .= '<tr>';
                                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($index + 1) .'.'. ($companyindex + 1) .'.'. ($departmentIndex + 1) .'.'. ($employeeindex + 1) .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $employee['fullname']). '</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: left;">Kế hoạch</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_number_customer']) && $employee['total_number_customer'] != 0 ? formatCurrency($employee['total_number_customer']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_following']) && $employee['number_customer_following'] != 0 ? formatCurrency($employee['number_customer_following']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_common']) && $employee['number_customer_common'] != 0 ? formatCurrency($employee['number_customer_common']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_new']) && $employee['number_customer_new'] != 0 ? formatCurrency($employee['number_customer_new']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['settlement_standard_value']) && $employee['settlement_standard_value'] != 0 ? formatCurrency($employee['settlement_standard_value']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['order_quantity']) && $employee['order_quantity'] != 0 ? formatCurrency($employee['order_quantity']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['order_quantity_value']) && $employee['order_quantity_value'] != 0 ? formatCurrency($employee['order_quantity_value']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['standard_sale']) && $employee['standard_sale'] != 0 ? formatCurrency($employee['standard_sale']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_quantity']) && $employee['service_quantity'] != 0 ? formatCurrency($employee['service_quantity']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_quantity_value']) && $employee['service_quantity_value'] != 0 ? formatCurrency($employee['service_quantity_value']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_standard_sale']) && $employee['service_standard_sale'] != 0 ? formatCurrency($employee['service_standard_sale']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity']) && $employee['total_quantity'] != 0 ? formatCurrency($employee['total_quantity']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity_value']) && $employee['total_quantity_value'] != 0 ? formatCurrency($employee['total_quantity_value']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_standard_sale']) && $employee['total_standard_sale'] != 0 ? formatCurrency($employee['total_standard_sale']) : '-') .'</td>';
                                $rows .= '</tr>';
                                $rows .= '<tr>';
                                $rows .= '<td style="border: 1px solid black; text-align: left;">Thực hiện</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_number_customer']) && $employee['e_total_number_customer'] != 0 ? formatCurrency($employee['e_total_number_customer']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_following']) && $employee['e_number_customer_following'] != 0 ? formatCurrency($employee['e_number_customer_following']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_common']) && $employee['e_number_customer_common'] != 0 ? formatCurrency($employee['e_number_customer_common']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_new']) && $employee['e_number_customer_new'] != 0 ? formatCurrency($employee['e_number_customer_new']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_commission_sale_settlement']) && $employee['e_commission_sale_settlement'] != 0 ? formatCurrency($employee['e_commission_sale_settlement']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_contract']) && $employee['e_number_contract'] != 0 ? formatCurrency($employee['e_number_contract']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_revenue_contract']) && $employee['e_revenue_contract'] != 0 ? formatCurrency($employee['e_revenue_contract']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_commission_sale']) && $employee['e_commission_sale'] != 0 ? formatCurrency($employee['e_commission_sale']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_wr_contract']) && $employee['e_number_wr_contract'] != 0 ? formatCurrency($employee['e_number_wr_contract']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_wr_revenue_contract']) && $employee['e_wr_revenue_contract'] != 0 ? formatCurrency($employee['e_wr_revenue_contract']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_wr_commission_sale']) && $employee['e_wr_commission_sale'] != 0 ? formatCurrency($employee['e_wr_commission_sale']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_contract_quantity']) && $employee['e_total_contract_quantity'] != 0 ? formatCurrency($employee['e_total_contract_quantity']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_revenue_contract']) && $employee['e_total_revenue_contract'] != 0 ? formatCurrency($employee['e_total_revenue_contract']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_commission_sale_value']) && $employee['e_total_commission_sale_value'] != 0 ? formatCurrency($employee['e_total_commission_sale_value']) : '-') .'</td>';
                                $rows .= '</tr>';
                                $rows .= '<tr>';
                                $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ hoàn thành</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_number_customer']) && $employee['per_total_number_customer'] != 0 ? ($employee['per_total_number_customer']  . '%') : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_number_customer_following']) && $employee['per_number_customer_following'] != 0 ? ($employee['per_number_customer_following'] . '%') : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_number_customer_common']) && $employee['per_number_customer_common'] != 0 ? ($employee['per_number_customer_common'] . '%') : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_number_customer_new']) && $employee['per_number_customer_new'] != 0 ? ($employee['per_number_customer_new'] . '%') : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_settlement_standard_value']) && $employee['per_settlement_standard_value'] != 0 ? ($employee['per_settlement_standard_value'] . '%') : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_order_quantity']) && $employee['per_order_quantity'] != 0 ? ($employee['per_order_quantity'] . '%') : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_order_quantity_value']) && $employee['per_order_quantity_value'] != 0 ? ($employee['per_order_quantity_value'] . '%') : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_standard_sale']) && $employee['per_standard_sale'] != 0 ? ($employee['per_standard_sale'] . '%') : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_service_quantity']) && $employee['per_service_quantity'] != 0 ? ($employee['per_service_quantity'] . '%') : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_service_quantity_value']) && $employee['per_service_quantity_value'] != 0 ? ($employee['per_service_quantity_value'] . '%') : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_service_standard_sale']) && $employee['per_service_standard_sale'] != 0 ? ($employee['per_service_standard_sale'] . '%') : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_quantity']) && $employee['per_total_quantity'] != 0 ? ($employee['per_total_quantity'] . '%') : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_quantity_value']) && $employee['per_total_quantity_value'] != 0 ? ($employee['per_total_quantity_value'] . '%') : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_standard_sale']) && $employee['per_total_standard_sale'] != 0 ? ($employee['per_total_standard_sale'] . '%') : '-') .'</td>';
                                $rows .= '</tr>';
                            }
                        }
                    }
                }
            }
        } else if ($permissions['is_company']){
            foreach ($data['data'] as $companyindex => $company) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. ($companyindex + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $company['name']). '</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Kế hoạch</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['total_number_customer']) && $company['total_number_customer'] != 0 ? formatCurrency($company['total_number_customer']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['number_customer_following']) && $company['number_customer_following'] != 0 ? formatCurrency($company['number_customer_following']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['number_customer_common']) && $company['number_customer_common'] != 0 ? formatCurrency($company['number_customer_common']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['number_customer_new']) && $company['number_customer_new'] != 0 ? formatCurrency($company['number_customer_new']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['settlement_standard_value']) && $company['settlement_standard_value'] != 0 ? formatCurrency($company['settlement_standard_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['order_quantity']) && $company['order_quantity'] != 0 ? formatCurrency($company['order_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['order_quantity_value']) && $company['order_quantity_value'] != 0 ? formatCurrency($company['order_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['standard_sale']) && $company['standard_sale'] != 0 ? formatCurrency($company['standard_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['service_quantity']) && $company['service_quantity'] != 0 ? formatCurrency($company['service_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['service_quantity_value']) && $company['service_quantity_value'] != 0 ? formatCurrency($company['service_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['service_standard_sale']) && $company['service_standard_sale'] != 0 ? formatCurrency($company['service_standard_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['total_quantity']) && $company['total_quantity'] != 0 ? formatCurrency($company['total_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['total_quantity_value']) && $company['total_quantity_value'] != 0 ? formatCurrency($company['total_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['total_standard_sale']) && $company['total_standard_sale'] != 0 ? formatCurrency($company['total_standard_sale']) : '-') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Thực hiện</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_total_number_customer']) && $company['e_total_number_customer'] != 0 ? formatCurrency($company['e_total_number_customer']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_customer_following']) && $company['e_number_customer_following'] != 0 ? formatCurrency($company['e_number_customer_following']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_customer_common']) && $company['e_number_customer_common'] != 0 ? formatCurrency($company['e_number_customer_common']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_customer_new']) && $company['e_number_customer_new'] != 0 ? formatCurrency($company['e_number_customer_new']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_commission_sale_settlement']) && $company['e_commission_sale_settlement'] != 0 ? formatCurrency($company['e_commission_sale_settlement']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_contract']) && $company['e_number_contract'] != 0 ? formatCurrency($company['e_number_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_revenue_contract']) && $company['e_revenue_contract'] != 0 ? formatCurrency($company['e_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_commission_sale']) && $company['e_commission_sale'] != 0 ? formatCurrency($company['e_commission_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_wr_contract']) && $company['e_number_wr_contract'] != 0 ? formatCurrency($company['e_number_wr_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_wr_revenue_contract']) && $company['e_wr_revenue_contract'] != 0 ? formatCurrency($company['e_wr_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_wr_commission_sale']) && $company['e_wr_commission_sale'] != 0 ? formatCurrency($company['e_wr_commission_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_total_contract_quantity']) && $company['e_total_contract_quantity'] != 0 ? formatCurrency($company['e_total_contract_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_total_revenue_contract'] ) && $company['e_total_revenue_contract'] != 0 ? formatCurrency($company['e_total_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_total_commission_sale_value'] ) && $company['e_total_commission_sale_value'] != 0 ? formatCurrency($company['e_total_commission_sale_value']) : '-') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ hoàn thành</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_total_number_customer'] ) && $company['per_total_number_customer'] != 0 ? ($company['per_total_number_customer'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_number_customer_following']) && $company['per_number_customer_following'] != 0 ? ($company['per_number_customer_following'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_number_customer_common']) && $company['per_number_customer_common'] != 0 ? ($company['per_number_customer_common'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_number_customer_new']) && $company['per_number_customer_new'] != 0 ? ($company['per_number_customer_new'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_settlement_standard_value']) && $company['per_settlement_standard_value'] != 0 ? ($company['per_settlement_standard_value'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_order_quantity']) && $company['per_order_quantity'] != 0 ? ($company['per_order_quantity'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_order_quantity_value']) && $company['per_order_quantity_value'] != 0 ? ($company['per_order_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_standard_sale']) && $company['per_standard_sale'] != 0 ? ($company['per_standard_sale'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_service_quantity']) && $company['per_service_quantity'] != 0 ? ($company['per_service_quantity'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_service_quantity_value']) && $company['per_service_quantity_value'] != 0 ? ($company['per_service_quantity_value'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_service_standard_sale']) && $company['per_service_standard_sale'] != 0 ? ($company['per_service_standard_sale'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_total_quantity']) && $company['per_total_quantity'] != 0 ? ($company['per_total_quantity'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_total_quantity_value']) && $company['per_total_quantity_value'] != 0 ? ($company['per_total_quantity_value'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_total_standard_sale'] ) && $company['per_total_standard_sale'] != 0 ? ($company['per_total_standard_sale'] . '%') : '-') .'</b></td>';
                $rows .= '</tr>';
                foreach ($company['department'] as $departmentIndex => $department) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;" rowspan="3"><b>'. ($companyindex + 1) .'.'. ($departmentIndex + 1) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;" rowspan="3"><b>Tháng '. str_replace('&', ' &amp; ', $department['name']). '</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Kế hoạch</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_number_customer']) && $department['total_number_customer'] != 0 ? formatCurrency($department['total_number_customer']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['number_customer_following']) && $department['number_customer_following'] != 0 ? formatCurrency($department['number_customer_following']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['number_customer_common']) && $department['number_customer_common'] != 0 ? formatCurrency($department['number_customer_common']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['number_customer_new']) && $department['number_customer_new'] != 0 ? formatCurrency($department['number_customer_new']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['settlement_standard_value']) && $department['settlement_standard_value'] != 0 ? formatCurrency($department['settlement_standard_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['order_quantity']) && $department['order_quantity'] != 0 ? formatCurrency($department['order_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['order_quantity_value']) && $department['order_quantity_value'] != 0 ? formatCurrency($department['order_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['standard_sale']) && $department['standard_sale'] != 0 ? formatCurrency($department['standard_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['service_quantity']) && $department['service_quantity'] != 0 ? formatCurrency($department['service_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['service_quantity_value']) && $department['service_quantity_value'] != 0 ? formatCurrency($department['service_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['service_standard_sale']) && $department['service_standard_sale'] != 0 ? formatCurrency($department['service_standard_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_quantity']) && $department['total_quantity'] != 0 ? formatCurrency($department['total_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_quantity_value']) && $department['total_quantity_value'] != 0 ? formatCurrency($department['total_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_standard_sale']) && $department['total_standard_sale'] != 0 ? formatCurrency($department['total_standard_sale']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Thực hiện</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_number_customer']) && $department['e_total_number_customer'] != 0 ? formatCurrency($department['e_total_number_customer']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_customer_following']) && $department['e_number_customer_following'] != 0 ? formatCurrency($department['e_number_customer_following']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_customer_common']) && $department['e_number_customer_common'] != 0 ? formatCurrency($department['e_number_customer_common']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_customer_new']) && $department['e_number_customer_new'] != 0 ? formatCurrency($department['e_number_customer_new']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_commission_sale_settlement']) && $department['e_commission_sale_settlement'] != 0 ? formatCurrency($department['e_commission_sale_settlement']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_contract']) && $department['e_number_contract'] != 0 ? formatCurrency($department['e_number_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_revenue_contract']) && $department['e_revenue_contract'] != 0 ? formatCurrency($department['e_revenue_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_commission_sale']) && $department['e_commission_sale'] != 0 ? formatCurrency($department['e_commission_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_wr_contract']) && $department['e_number_wr_contract'] != 0 ? formatCurrency($department['e_number_wr_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_wr_revenue_contract']) && $department['e_wr_revenue_contract'] != 0 ? formatCurrency($department['e_wr_revenue_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_wr_commission_sale']) && $department['e_wr_commission_sale'] != 0 ? formatCurrency($department['e_wr_commission_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_contract_quantity']) && $department['e_total_contract_quantity'] != 0 ? formatCurrency($department['e_total_contract_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_revenue_contract']) && $department['e_total_revenue_contract'] != 0 ? formatCurrency($department['e_total_revenue_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_commission_sale_value']) && $department['e_total_commission_sale_value'] != 0 ? formatCurrency($department['e_total_commission_sale_value']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ hoàn thành</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_number_customer']) && $department['per_total_number_customer'] != 0 ? ($department['per_total_number_customer'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_number_customer_following']) && $department['per_number_customer_following'] != 0 ? ($department['per_number_customer_following'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_number_customer_common']) && $department['per_number_customer_common'] != 0 ? ($department['per_number_customer_common'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_number_customer_new']) && $department['per_number_customer_new'] != 0 ? ($department['per_number_customer_new'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_settlement_standard_value']) && $department['per_settlement_standard_value'] != 0 ? ($department['per_settlement_standard_value'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_order_quantity']) && $department['per_order_quantity'] != 0 ? ($department['per_order_quantity'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_order_quantity_value']) && $department['per_order_quantity_value'] != 0 ? ($department['per_order_quantity_value'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_standard_sale']) && $department['per_standard_sale'] != 0 ? ($department['per_standard_sale'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_quantity']) && $department['per_service_quantity'] != 0 ? ($department['per_service_quantity'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_quantity_value']) && $department['per_service_quantity_value'] != 0 ? ($department['per_service_quantity_value'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_standard_sale']) && $department['per_service_standard_sale'] != 0 ? ($department['per_service_standard_sale'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_quantity']) && $department['per_total_quantity'] != 0 ? ($department['per_total_quantity'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_quantity_value']) && $department['per_total_quantity_value'] != 0 ? ($department['per_total_quantity_value'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_standard_sale']) && $department['per_total_standard_sale'] != 0 ? ($department['per_total_standard_sale'] . '%') : '-') .'</b></td>';
                    $rows .= '</tr>';
                    if (isset($request->expand) && $request->expand) {
                        foreach ($department['employee'] as $employeeindex => $employee) {
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($companyindex + 1) .'.'. ($departmentIndex + 1) .'.'. ($employeeindex + 1) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $employee['fullname']). '</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">Kế hoạch</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_number_customer']) && $employee['total_number_customer'] != 0 ? formatCurrency($employee['total_number_customer']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_following']) && $employee['number_customer_following'] != 0 ? formatCurrency($employee['number_customer_following']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_common']) && $employee['number_customer_common'] != 0 ? formatCurrency($employee['number_customer_common']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_new']) && $employee['number_customer_new'] != 0 ? formatCurrency($employee['number_customer_new']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['settlement_standard_value']) && $employee['settlement_standard_value'] != 0 ? formatCurrency($employee['settlement_standard_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['order_quantity']) && $employee['order_quantity'] != 0 ? formatCurrency($employee['order_quantity']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['order_quantity_value']) && $employee['order_quantity_value'] != 0 ? formatCurrency($employee['order_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['standard_sale']) && $employee['standard_sale'] != 0 ? formatCurrency($employee['standard_sale']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_quantity']) && $employee['service_quantity'] != 0 ? formatCurrency($employee['service_quantity']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_quantity_value']) && $employee['service_quantity_value'] != 0 ? formatCurrency($employee['service_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_standard_sale']) && $employee['service_standard_sale'] != 0 ? formatCurrency($employee['service_standard_sale']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity']) && $employee['total_quantity'] != 0 ? formatCurrency($employee['total_quantity']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity_value']) && $employee['total_quantity_value'] != 0 ? formatCurrency($employee['total_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_standard_sale']) && $employee['total_standard_sale'] != 0 ? formatCurrency($employee['total_standard_sale']) : '-') .'</td>';
                            $rows .= '</tr>';
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">Thực hiện</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_number_customer']) && $employee['e_total_number_customer'] != 0 ? formatCurrency($employee['e_total_number_customer']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_following']) && $employee['e_number_customer_following'] != 0 ? formatCurrency($employee['e_number_customer_following']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_common']) && $employee['e_number_customer_common'] != 0 ? formatCurrency($employee['e_number_customer_common']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_new']) && $employee['e_number_customer_new'] != 0 ? formatCurrency($employee['e_number_customer_new']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_commission_sale_settlement']) && $employee['e_commission_sale_settlement'] != 0 ? formatCurrency($employee['e_commission_sale_settlement']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_contract']) && $employee['e_number_contract'] != 0 ? formatCurrency($employee['e_number_contract']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_revenue_contract']) && $employee['e_revenue_contract'] != 0 ? formatCurrency($employee['e_revenue_contract']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_commission_sale']) && $employee['e_commission_sale'] != 0 ? formatCurrency($employee['e_commission_sale']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_wr_contract']) && $employee['e_number_wr_contract'] != 0 ? formatCurrency($employee['e_number_wr_contract']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_wr_revenue_contract']) && $employee['e_wr_revenue_contract'] != 0 ? formatCurrency($employee['e_wr_revenue_contract']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_wr_commission_sale']) && $employee['e_wr_commission_sale'] != 0 ? formatCurrency($employee['e_wr_commission_sale']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_contract_quantity']) && $employee['e_total_contract_quantity'] != 0 ? formatCurrency($employee['e_total_contract_quantity']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_revenue_contract']) && $employee['e_total_revenue_contract'] != 0 ? formatCurrency($employee['e_total_revenue_contract']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_commission_sale_value']) && $employee['e_total_commission_sale_value'] != 0 ? formatCurrency($employee['e_total_commission_sale_value']) : '-') .'</td>';
                            $rows .= '</tr>';
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ hoàn thành</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_number_customer']) && $employee['per_total_number_customer'] != 0 ? ($employee['per_total_number_customer'] . '%') : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_number_customer_following']) && $employee['per_number_customer_following'] != 0 ? ($employee['per_number_customer_following'] . '%') : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_number_customer_common']) && $employee['per_number_customer_common'] != 0 ? ($employee['per_number_customer_common'] . '%') : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_number_customer_new']) && $employee['per_number_customer_new'] != 0 ? ($employee['per_number_customer_new'] . '%') : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_settlement_standard_value']) && $employee['per_settlement_standard_value'] != 0 ? ($employee['per_settlement_standard_value'] . '%') : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_order_quantity']) && $employee['per_order_quantity'] != 0 ? ($employee['per_order_quantity'] . '%') : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_order_quantity_value']) && $employee['per_order_quantity_value'] != 0 ? ($employee['per_order_quantity_value'] . '%') : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_standard_sale']) && $employee['per_standard_sale'] != 0 ? ($employee['per_standard_sale'] . '%') : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_service_quantity']) && $employee['per_service_quantity'] != 0 ? ($employee['per_service_quantity'] . '%') : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_service_quantity_value']) && $employee['per_service_quantity_value'] != 0 ? ($employee['per_service_quantity_value'] . '%') : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_service_standard_sale']) && $employee['per_service_standard_sale'] != 0 ? ($employee['per_service_standard_sale'] . '%') : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_quantity']) && $employee['per_total_quantity'] != 0 ? ($employee['per_total_quantity'] . '%') : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_quantity_value']) && $employee['per_total_quantity_value'] != 0 ? ($employee['per_total_quantity_value'] . '%') : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_standard_sale']) && $employee['per_total_standard_sale'] != 0 ? ($employee['per_total_standard_sale'] . '%') : '-') .'</td>';
                            $rows .= '</tr>';
                        }
                    }
                }
            }
        } elseif ($permissions['is_department']) {
            foreach ($data['data'] as $departmentIndex => $department) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;" rowspan="3"><b>'. ($departmentIndex + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;" rowspan="3"><b>Tháng '. str_replace('&', ' &amp; ', $department['name']). '</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Kế hoạch</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_number_customer']) && $department['total_number_customer'] != 0 ? formatCurrency($department['total_number_customer']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['number_customer_following']) && $department['number_customer_following'] != 0 ? formatCurrency($department['number_customer_following']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['number_customer_common']) && $department['number_customer_common'] != 0 ? formatCurrency($department['number_customer_common']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['number_customer_new']) && $department['number_customer_new'] != 0 ? formatCurrency($department['number_customer_new']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['settlement_standard_value']) && $department['settlement_standard_value'] != 0 ? formatCurrency($department['settlement_standard_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['order_quantity']) && $department['order_quantity'] != 0 ? formatCurrency($department['order_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['order_quantity_value']) && $department['order_quantity_value'] != 0 ? formatCurrency($department['order_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['standard_sale']) && $department['standard_sale'] != 0 ? formatCurrency($department['standard_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['service_quantity']) && $department['service_quantity'] != 0 ? formatCurrency($department['service_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['service_quantity_value']) && $department['service_quantity_value'] != 0 ? formatCurrency($department['service_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['service_standard_sale']) && $department['service_standard_sale'] != 0 ? formatCurrency($department['service_standard_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_quantity']) && $department['total_quantity'] != 0 ? formatCurrency($department['total_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_quantity_value']) && $department['total_quantity_value'] != 0 ? formatCurrency($department['total_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_standard_sale']) && $department['total_standard_sale'] != 0 ? formatCurrency($department['total_standard_sale']) : '-') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Thực hiện</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_number_customer']) && $department['e_total_number_customer'] != 0 ? formatCurrency($department['e_total_number_customer']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_customer_following']) && $department['e_number_customer_following'] != 0 ? formatCurrency($department['e_number_customer_following']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_customer_common']) && $department['e_number_customer_common'] != 0 ? formatCurrency($department['e_number_customer_common']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_customer_new']) && $department['e_number_customer_new'] != 0 ? formatCurrency($department['e_number_customer_new']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_commission_sale_settlement']) && $department['e_commission_sale_settlement'] != 0 ? formatCurrency($department['e_commission_sale_settlement']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_contract']) && $department['e_number_contract'] != 0 ? formatCurrency($department['e_number_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_revenue_contract']) && $department['e_revenue_contract'] != 0 ? formatCurrency($department['e_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_commission_sale']) && $department['e_commission_sale'] != 0 ? formatCurrency($department['e_commission_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_wr_contract']) && $department['e_number_wr_contract'] != 0 ? formatCurrency($department['e_number_wr_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_wr_revenue_contract']) && $department['e_wr_revenue_contract'] != 0 ? formatCurrency($department['e_wr_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_wr_commission_sale']) && $department['e_wr_commission_sale'] != 0 ? formatCurrency($department['e_wr_commission_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_contract_quantity']) && $department['e_total_contract_quantity'] != 0 ? formatCurrency($department['e_total_contract_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_revenue_contract']) && $department['e_total_revenue_contract'] != 0 ? formatCurrency($department['e_total_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_commission_sale_value']) && $department['e_total_commission_sale_value'] != 0 ? formatCurrency($department['e_total_commission_sale_value']) : '-') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ hoàn thành</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_number_customer']) && $department['per_total_number_customer'] != 0 ? ($department['per_total_number_customer'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_number_customer_following']) && $department['per_number_customer_following'] != 0 ? ($department['per_number_customer_following'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_number_customer_common']) && $department['per_number_customer_common'] != 0 ? ($department['per_number_customer_common'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_number_customer_new']) && $department['per_number_customer_new'] != 0 ? ($department['per_number_customer_new'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_settlement_standard_value']) && $department['per_settlement_standard_value'] != 0 ? ($department['per_settlement_standard_value'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_order_quantity']) && $department['per_order_quantity'] != 0 ? ($department['per_order_quantity'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_order_quantity_value']) && $department['per_order_quantity_value'] != 0 ? ($department['per_order_quantity_value'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_standard_sale']) && $department['per_standard_sale'] != 0 ? ($department['per_standard_sale'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_quantity']) && $department['per_service_quantity'] != 0 ? ($department['per_service_quantity'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_quantity_value']) && $department['per_service_quantity_value'] != 0 ? ($department['per_service_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_standard_sale']) && $department['per_service_standard_sale'] != 0 ? ($department['per_service_standard_sale'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_quantity']) && $department['per_total_quantity'] != 0 ? ($department['per_total_quantity'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_quantity_value']) && $department['per_total_quantity_value'] != 0 ? ($department['per_total_quantity_value'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_standard_sale']) && $department['per_total_standard_sale'] != 0 ? ($department['per_total_standard_sale'] . '%') : '-') .'</b></td>';
                $rows .= '</tr>';
                    foreach ($department['employee'] as $employeeindex => $employee) {
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($departmentIndex + 1) .'.'. ($employeeindex + 1) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $employee['fullname']). '</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">Kế hoạch</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_number_customer']) && $employee['total_number_customer'] != 0 ? formatCurrency($employee['total_number_customer']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_following']) && $employee['number_customer_following'] != 0 ? formatCurrency($employee['number_customer_following']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_common']) && $employee['number_customer_common'] != 0 ? formatCurrency($employee['number_customer_common']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_new']) && $employee['number_customer_new'] != 0 ? formatCurrency($employee['number_customer_new']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['settlement_standard_value']) && $employee['settlement_standard_value'] != 0 ? formatCurrency($employee['settlement_standard_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['order_quantity']) && $employee['order_quantity'] != 0 ? formatCurrency($employee['order_quantity']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['order_quantity_value']) && $employee['order_quantity_value'] != 0 ? formatCurrency($employee['order_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['standard_sale']) && $employee['standard_sale'] != 0 ? formatCurrency($employee['standard_sale']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_quantity']) && $employee['service_quantity'] != 0 ? formatCurrency($employee['service_quantity']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_quantity_value']) && $employee['service_quantity_value'] != 0 ? formatCurrency($employee['service_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_standard_sale']) && $employee['service_standard_sale'] != 0 ? formatCurrency($employee['service_standard_sale']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity']) && $employee['total_quantity'] != 0 ? formatCurrency($employee['total_quantity']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity_value']) && $employee['total_quantity_value'] != 0 ? formatCurrency($employee['total_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_standard_sale']) && $employee['total_standard_sale'] != 0 ? formatCurrency($employee['total_standard_sale']) : '-') .'</td>';
                        $rows .= '</tr>';
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">Thực hiện</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_number_customer']) && $employee['e_total_number_customer'] != 0 ? formatCurrency($employee['e_total_number_customer']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_following']) && $employee['e_number_customer_following'] != 0 ? formatCurrency($employee['e_number_customer_following']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_common']) && $employee['e_number_customer_common'] != 0 ? formatCurrency($employee['e_number_customer_common']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_new']) && $employee['e_number_customer_new'] != 0 ? formatCurrency($employee['e_number_customer_new']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_commission_sale_settlement']) && $employee['e_commission_sale_settlement'] != 0 ? formatCurrency($employee['e_commission_sale_settlement']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_contract']) && $employee['e_number_contract'] != 0 ? formatCurrency($employee['e_number_contract']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_revenue_contract']) && $employee['e_revenue_contract'] != 0 ? formatCurrency($employee['e_revenue_contract']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_commission_sale']) && $employee['e_commission_sale'] != 0 ? formatCurrency($employee['e_commission_sale']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_wr_contract']) && $employee['e_number_wr_contract'] != 0 ? formatCurrency($employee['e_number_wr_contract']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_wr_revenue_contract']) && $employee['e_wr_revenue_contract'] != 0 ? formatCurrency($employee['e_wr_revenue_contract']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_wr_commission_sale']) && $employee['e_wr_commission_sale'] != 0 ? formatCurrency($employee['e_wr_commission_sale']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_contract_quantity']) && $employee['e_total_contract_quantity'] != 0 ? formatCurrency($employee['e_total_contract_quantity']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_revenue_contract']) && $employee['e_total_revenue_contract'] != 0 ? formatCurrency($employee['e_total_revenue_contract']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_commission_sale_value']) && $employee['e_total_commission_sale_value'] != 0 ? formatCurrency($employee['e_total_commission_sale_value']) : '-') .'</td>';
                        $rows .= '</tr>';
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ hoàn thành</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_number_customer']) && $employee['per_total_number_customer'] != 0 ? ($employee['per_total_number_customer'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_number_customer_following']) && $employee['per_number_customer_following'] != 0 ? ($employee['per_number_customer_following'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_number_customer_common']) && $employee['per_number_customer_common'] != 0 ? ($employee['per_number_customer_common'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_number_customer_new']) && $employee['per_number_customer_new'] != 0 ? ($employee['per_number_customer_new'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_settlement_standard_value']) && $employee['per_settlement_standard_value'] != 0 ? ($employee['per_settlement_standard_value'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_order_quantity']) && $employee['per_order_quantity'] != 0 ? ($employee['per_order_quantity'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_order_quantity_value']) && $employee['per_order_quantity_value'] != 0 ? ($employee['per_order_quantity_value'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_standard_sale']) && $employee['per_standard_sale'] != 0 ? ($employee['per_standard_sale'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_service_quantity']) && $employee['per_service_quantity'] != 0 ? ($employee['per_service_quantity'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_service_quantity_value']) && $employee['per_service_quantity_value'] != 0 ? ($employee['per_service_quantity_value'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_service_standard_sale']) && $employee['per_service_standard_sale'] != 0 ? ($employee['per_service_standard_sale'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_quantity']) && $employee['per_total_quantity'] != 0 ? ($employee['per_total_quantity'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_quantity_value']) && $employee['per_total_quantity_value'] != 0 ? ($employee['per_total_quantity_value'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_standard_sale']) && $employee['per_total_standard_sale'] != 0 ? ($employee['per_total_standard_sale'] . '%') : '-') .'</td>';
                        $rows .= '</tr>';
                    }
            }
        } else {
            foreach ($data['data'] as $employeeindex => $employee) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($employeeindex + 1) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $employee['fullname']). '</td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">Kế hoạch</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_number_customer']) && $employee['total_number_customer'] != 0 ? formatCurrency($employee['total_number_customer']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_following']) && $employee['number_customer_following'] != 0 ? formatCurrency($employee['number_customer_following']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_common']) && $employee['number_customer_common'] != 0 ? formatCurrency($employee['number_customer_common']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_new']) && $employee['number_customer_new'] != 0 ? formatCurrency($employee['number_customer_new']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['settlement_standard_value']) && $employee['settlement_standard_value'] != 0 ? formatCurrency($employee['settlement_standard_value']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['order_quantity']) && $employee['order_quantity'] != 0 ? formatCurrency($employee['order_quantity']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['order_quantity_value']) && $employee['order_quantity_value'] != 0 ? formatCurrency($employee['order_quantity_value']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['standard_sale']) && $employee['standard_sale'] != 0 ? formatCurrency($employee['standard_sale']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_quantity']) && $employee['service_quantity'] != 0 ? formatCurrency($employee['service_quantity']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_quantity_value']) && $employee['service_quantity_value'] != 0 ? formatCurrency($employee['service_quantity_value']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_standard_sale']) && $employee['service_standard_sale'] != 0 ? formatCurrency($employee['service_standard_sale']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity']) && $employee['total_quantity'] != 0 ? formatCurrency($employee['total_quantity']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity_value']) && $employee['total_quantity_value'] != 0 ? formatCurrency($employee['total_quantity_value']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_standard_sale']) && $employee['total_standard_sale'] != 0 ? formatCurrency($employee['total_standard_sale']) : '-') .'</td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">Thực hiện</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_number_customer']) && $employee['e_total_number_customer'] != 0 ? formatCurrency($employee['e_total_number_customer']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_following']) && $employee['e_number_customer_following'] != 0 ? formatCurrency($employee['e_number_customer_following']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_common']) && $employee['e_number_customer_common'] != 0 ? formatCurrency($employee['e_number_customer_common']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_new']) && $employee['e_number_customer_new'] != 0 ? formatCurrency($employee['e_number_customer_new']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_commission_sale_settlement']) && $employee['e_commission_sale_settlement'] != 0 ? formatCurrency($employee['e_commission_sale_settlement']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_contract']) && $employee['e_number_contract'] != 0 ? formatCurrency($employee['e_number_contract']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_revenue_contract']) && $employee['e_revenue_contract'] != 0 ? formatCurrency($employee['e_revenue_contract']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_commission_sale']) && $employee['e_commission_sale'] != 0 ? formatCurrency($employee['e_commission_sale']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_wr_contract']) && $employee['e_number_wr_contract'] != 0 ? formatCurrency($employee['e_number_wr_contract']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_wr_revenue_contract']) && $employee['e_wr_revenue_contract'] != 0 ? formatCurrency($employee['e_wr_revenue_contract']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_wr_commission_sale']) && $employee['e_wr_commission_sale'] != 0 ? formatCurrency($employee['e_wr_commission_sale']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_contract_quantity']) && $employee['e_total_contract_quantity'] != 0 ? formatCurrency($employee['e_total_contract_quantity']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_revenue_contract']) && $employee['e_total_revenue_contract'] != 0 ? formatCurrency($employee['e_total_revenue_contract']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_commission_sale_value']) && $employee['e_total_commission_sale_value'] != 0 ? formatCurrency($employee['e_total_commission_sale_value']) : '-') .'</td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ hoàn thành</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_number_customer']) && $employee['per_total_number_customer'] != 0 ? ($employee['per_total_number_customer'] . '%') : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_number_customer_following']) && $employee['per_number_customer_following'] != 0 ? ($employee['per_number_customer_following'] . '%') : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_number_customer_common']) && $employee['per_number_customer_common'] != 0 ? ($employee['per_number_customer_common'] . '%') : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_number_customer_new']) && $employee['per_number_customer_new'] != 0 ? ($employee['per_number_customer_new'] . '%') : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_settlement_standard_value']) && $employee['per_settlement_standard_value'] != 0 ? ($employee['per_settlement_standard_value'] . '%') : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_order_quantity']) && $employee['per_order_quantity'] != 0 ? ($employee['per_order_quantity'] . '%') : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_order_quantity_value']) && $employee['per_order_quantity_value'] != 0 ? ($employee['per_order_quantity_value'] . '%') : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_standard_sale']) && $employee['per_standard_sale'] != 0 ? ($employee['per_standard_sale'] . '%') : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_service_quantity']) && $employee['per_service_quantity'] != 0 ? ($employee['per_service_quantity'] . '%') : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_service_quantity_value']) && $employee['per_service_quantity_value'] != 0 ? ($employee['per_service_quantity_value'] . '%') : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_service_standard_sale']) && $employee['per_service_standard_sale'] != 0 ? ($employee['per_service_standard_sale'] . '%') : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_quantity']) && $employee['per_total_quantity'] != 0 ? ($employee['per_total_quantity'] . '%') : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_quantity_value']) && $employee['per_total_quantity_value'] != 0 ? ($employee['per_total_quantity_value'] . '%') : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_standard_sale']) && $employee['per_total_standard_sale'] != 0 ? ($employee['per_total_standard_sale'] . '%') : '-') .'</td>';
                $rows .= '</tr>';
            }
        }


        $result = '<table style="width: 100%; table-layout: auto; font-size: 14px;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 300px" rowspan="2"><b>Tỉnh/TP</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>Chỉ tiêu</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>SL khách hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>KH đang theo dõi</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>KH chung</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>KH mới khai thác</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>Doanh số tiêu chuẩn quyết toán</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 270px" colspan="3"><b>Hợp đồng hàng hóa</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 270px" colspan="3"><b>Hợp đồng dịch vụ</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 270px" colspan="3"><b>Tổng cộng</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>DS theo HĐ</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>DS tiêu chuẩn</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>DS theo HĐ</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>DS tiêu chuẩn</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>DS theo HĐ</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>DS tiêu chuẩn</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: center" colspan="2" rowspan="3"><b>TỔNG CỘNG</b></td>
                    <td style="border: 1px solid black; text-align: left"><b>Kế hoạch</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['total_number_customer']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['number_customer_following']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['number_customer_common']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['number_customer_new']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['settlement_standard_value']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['order_quantity']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['order_quantity_value']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['standard_sale']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['service_quantity']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['service_quantity_value']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['service_standard_sale']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['total_quantity']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['total_quantity_value']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['total_standard_sale']) .'</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: left"><b>Thực hiện</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['e_total_number_customer']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['e_number_customer_following']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['e_number_customer_common']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['e_number_customer_new']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['e_commission_sale_settlement']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['e_number_contract']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['e_revenue_contract']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['e_commission_sale']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['e_number_wr_contract']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['e_wr_revenue_contract']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['e_wr_commission_sale']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['e_total_contract_quantity']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['e_total_revenue_contract']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['e_total_commission_sale_value']) .'</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: left"><b>Tỷ lệ hoàn thành</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_total_number_customer'] . '%') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_number_customer_following'] . '%') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_number_customer_common'] . '%') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_number_customer_new'] . '%') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_settlement_standard_value'] . '%') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_order_quantity'] . '%') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_order_quantity_value'] . '%') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_standard_sale'] . '%') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_service_quantity'] . '%') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_service_quantity_value'] . '%') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_service_standard_sale'] . '%') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_total_quantity'] . '%') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_total_quantity_value'] . '%') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_total_standard_sale'] . '%') .'</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public static function exportDataTable($data, $permissions, $request)
    {
        $rows = '';
        if ($permissions['is_all_company']) {
            foreach ($data['data'] as $index => $province) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $province['province_name']). '</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Kế hoạch</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['total_number_customer']) && $province['total_number_customer'] != 0 ? ($province['total_number_customer']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['number_customer_following']) && $province['number_customer_following'] != 0 ? ($province['number_customer_following']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['number_customer_common'] ) && $province['number_customer_common'] != 0 ? ($province['number_customer_common']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['number_customer_new']) && $province['number_customer_new'] != 0 ? ($province['number_customer_new']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['settlement_standard_value']) && $province['settlement_standard_value'] != 0 ? ($province['settlement_standard_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['order_quantity']) && $province['order_quantity'] != 0 ? ($province['order_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['order_quantity_value']) && $province['order_quantity_value'] != 0 ? ($province['order_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['standard_sale']) && $province['standard_sale'] != 0 ? ($province['standard_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['service_quantity']) && $province['service_quantity'] != 0 ? ($province['service_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['service_quantity_value']) && $province['service_quantity_value'] != 0 ? ($province['service_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['service_standard_sale'] ) && $province['service_standard_sale'] != 0 ? ($province['service_standard_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['total_quantity']) && $province['total_quantity'] != 0 ? ($province['total_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['total_quantity_value']) && $province['total_quantity_value'] != 0 ? ($province['total_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['total_standard_sale']) && $province['total_standard_sale'] != 0 ? ($province['total_standard_sale']) : '-') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Thực hiện</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['e_total_number_customer']) && $province['e_total_number_customer'] != 0 ? ($province['e_total_number_customer']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['e_number_customer_following']) && $province['e_number_customer_following'] != 0 ? ($province['e_number_customer_following']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['e_number_customer_common']) && $province['e_number_customer_common'] != 0 ? ($province['e_number_customer_common']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['e_number_customer_new']) && $province['e_number_customer_new'] != 0 ? ($province['e_number_customer_new']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['e_commission_sale_settlement']) && $province['e_commission_sale_settlement'] != 0 ? ($province['e_commission_sale_settlement']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['e_number_contract']) && $province['e_number_contract'] != 0 ? ($province['e_number_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['e_revenue_contract']) && $province['e_revenue_contract'] != 0 ? ($province['e_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['e_commission_sale']) && $province['e_commission_sale'] != 0 ? ($province['e_commission_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['e_number_wr_contract']) && $province['e_number_wr_contract'] != 0 ? ($province['e_number_wr_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['e_wr_revenue_contract']) && $province['e_wr_revenue_contract'] != 0 ? ($province['e_wr_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['e_wr_commission_sale']) && $province['e_wr_commission_sale'] != 0 ? ($province['e_wr_commission_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['e_total_contract_quantity']) && $province['e_total_contract_quantity'] != 0 ? ($province['e_total_contract_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['e_total_revenue_contract']) && $province['e_total_revenue_contract'] != 0 ? ($province['e_total_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['e_total_commission_sale_value']) && $province['e_total_commission_sale_value'] != 0 ? ($province['e_total_commission_sale_value']) : '-') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ hoàn thành</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['per_total_number_customer']) && $province['per_total_number_customer'] != 0 ? ($province['per_total_number_customer'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['per_number_customer_following']) && $province['per_number_customer_following'] != 0 ? ($province['per_number_customer_following'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['per_number_customer_common']) && $province['per_number_customer_common'] != 0 ? ($province['per_number_customer_common'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['per_number_customer_new']) && $province['per_number_customer_new'] != 0 ? ($province['per_number_customer_new'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['per_settlement_standard_value']) && $province['per_settlement_standard_value'] != 0 ? ($province['per_settlement_standard_value'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['per_order_quantity'] ) && $province['per_order_quantity'] != 0 ? ($province['per_order_quantity'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['per_order_quantity_value']) && $province['per_order_quantity_value'] != 0 ? ($province['per_order_quantity_value'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['per_standard_sale']) && $province['per_standard_sale'] != 0 ? ($province['per_standard_sale'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['per_service_quantity']) && $province['per_service_quantity'] != 0 ? ($province['per_service_quantity'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['per_service_quantity_value']) && $province['per_service_quantity_value'] != 0 ? ($province['per_service_quantity_value'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset( $province['per_service_standard_sale']) && $province['per_service_standard_sale'] != 0 ? ($province['per_service_standard_sale'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['per_total_quantity']) && $province['per_total_quantity'] != 0 ? ($province['per_total_quantity'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['per_total_quantity_value']) && $province['per_total_quantity_value'] != 0 ? ($province['per_total_quantity_value'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($province['per_total_standard_sale']) && $province['per_total_standard_sale'] != 0 ? ($province['per_total_standard_sale'] . '%') : '-') .'</b></td>';
                $rows .= '</tr>';
                foreach ($province['company'] as $companyindex => $company) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. ($index + 1) .'.'. ($companyindex + 1) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $company['name']). '</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Kế hoạch</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['total_number_customer']) && $company['total_number_customer'] != 0 ? ($company['total_number_customer']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['number_customer_following']) && $company['number_customer_following'] != 0 ? ($company['number_customer_following']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['number_customer_common']) && $company['number_customer_common'] != 0 ? ($company['number_customer_common']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['number_customer_new']) && $company['number_customer_new'] != 0 ? ($company['number_customer_new']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['settlement_standard_value']) && $company['settlement_standard_value'] != 0 ? ($company['settlement_standard_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['order_quantity']) && $company['order_quantity'] != 0 ? ($company['order_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['order_quantity_value']) && $company['order_quantity_value'] != 0 ? ($company['order_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['standard_sale']) && $company['standard_sale'] != 0 ? ($company['standard_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['service_quantity']) && $company['service_quantity'] != 0 ? ($company['service_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['service_quantity_value']) && $company['service_quantity_value'] != 0 ? ($company['service_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['service_standard_sale']) && $company['service_standard_sale'] != 0 ? ($company['service_standard_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['total_quantity']) && $company['total_quantity'] != 0 ? ($company['total_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['total_quantity_value']) && $company['total_quantity_value'] != 0 ? ($company['total_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['total_standard_sale']) && $company['total_standard_sale'] != 0 ? ($company['total_standard_sale']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Thực hiện</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_total_number_customer']) && $company['e_total_number_customer'] != 0 ? ($company['e_total_number_customer']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_customer_following']) && $company['e_number_customer_following'] != 0 ? ($company['e_number_customer_following']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_customer_common']) && $company['e_number_customer_common'] != 0 ? ($company['e_number_customer_common']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_customer_new']) && $company['e_number_customer_new'] != 0 ? ($company['e_number_customer_new']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_commission_sale_settlement']) && $company['e_commission_sale_settlement'] != 0 ? ($company['e_commission_sale_settlement']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_contract']) && $company['e_number_contract'] != 0 ? ($company['e_number_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_revenue_contract']) && $company['e_revenue_contract'] != 0 ? ($company['e_revenue_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_commission_sale']) && $company['e_commission_sale'] != 0 ? ($company['e_commission_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_wr_contract']) && $company['e_number_wr_contract'] != 0 ? ($company['e_number_wr_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_wr_revenue_contract']) && $company['e_wr_revenue_contract'] != 0 ? ($company['e_wr_revenue_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_wr_commission_sale']) && $company['e_wr_commission_sale'] != 0 ? ($company['e_wr_commission_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_total_contract_quantity']) && $company['e_total_contract_quantity'] != 0 ? ($company['e_total_contract_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_total_revenue_contract'] ) && $company['e_total_revenue_contract'] != 0 ? ($company['e_total_revenue_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_total_commission_sale_value'] ) && $company['e_total_commission_sale_value'] != 0 ? ($company['e_total_commission_sale_value']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ hoàn thành</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_total_number_customer'] ) && $company['per_total_number_customer'] != 0 ? ($company['per_total_number_customer'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_number_customer_following']) && $company['per_number_customer_following'] != 0 ? ($company['per_number_customer_following'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_number_customer_common']) && $company['per_number_customer_common'] != 0 ? ($company['per_number_customer_common'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_number_customer_new']) && $company['per_number_customer_new'] != 0 ? ($company['per_number_customer_new'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_settlement_standard_value']) && $company['per_settlement_standard_value'] != 0 ? ($company['per_settlement_standard_value'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_order_quantity']) && $company['per_order_quantity'] != 0 ? ($company['per_order_quantity'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_order_quantity_value']) && $company['per_order_quantity_value'] != 0 ? ($company['per_order_quantity_value'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_standard_sale']) && $company['per_standard_sale'] != 0 ? ($company['per_standard_sale'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_service_quantity']) && $company['per_service_quantity'] != 0 ? ($company['per_service_quantity'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_service_quantity_value']) && $company['per_service_quantity_value'] != 0 ? ($company['per_service_quantity_value'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_service_standard_sale']) && $company['per_service_standard_sale'] != 0 ? ($company['per_service_standard_sale'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_total_quantity']) && $company['per_total_quantity'] != 0 ? ($company['per_total_quantity'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_total_quantity_value']) && $company['per_total_quantity_value'] != 0 ? ($company['per_total_quantity_value'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_total_standard_sale'] ) && $company['per_total_standard_sale'] != 0 ? ($company['per_total_standard_sale'] . '%') : '-') .'</b></td>';
                    $rows .= '</tr>';
                    foreach ($company['department'] as $departmentIndex => $department) {
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;" rowspan="3"><b>'. ($index + 1) .'.'. ($companyindex + 1) .'.'. ($departmentIndex + 1) .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;" rowspan="3"><b>Tháng '. str_replace('&', ' &amp; ', $department['name']). '</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Kế hoạch</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_number_customer']) && $department['total_number_customer'] != 0 ? ($department['total_number_customer']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['number_customer_following']) && $department['number_customer_following'] != 0 ? ($department['number_customer_following']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['number_customer_common']) && $department['number_customer_common'] != 0 ? ($department['number_customer_common']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['number_customer_new']) && $department['number_customer_new'] != 0 ? ($department['number_customer_new']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['settlement_standard_value']) && $department['settlement_standard_value'] != 0 ? ($department['settlement_standard_value']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['order_quantity']) && $department['order_quantity'] != 0 ? ($department['order_quantity']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['order_quantity_value']) && $department['order_quantity_value'] != 0 ? ($department['order_quantity_value']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['standard_sale']) && $department['standard_sale'] != 0 ? ($department['standard_sale']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['service_quantity']) && $department['service_quantity'] != 0 ? ($department['service_quantity']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['service_quantity_value']) && $department['service_quantity_value'] != 0 ? ($department['service_quantity_value']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['service_standard_sale']) && $department['service_standard_sale'] != 0 ? ($department['service_standard_sale']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_quantity']) && $department['total_quantity'] != 0 ? ($department['total_quantity']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_quantity_value']) && $department['total_quantity_value'] != 0 ? ($department['total_quantity_value']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_standard_sale']) && $department['total_standard_sale'] != 0 ? ($department['total_standard_sale']) : '-') .'</b></td>';
                        $rows .= '</tr>';
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Thực hiện</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_number_customer']) && $department['e_total_number_customer'] != 0 ? ($department['e_total_number_customer']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_customer_following']) && $department['e_number_customer_following'] != 0 ? ($department['e_number_customer_following']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_customer_common']) && $department['e_number_customer_common'] != 0 ? ($department['e_number_customer_common']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_customer_new']) && $department['e_number_customer_new'] != 0 ? ($department['e_number_customer_new']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_commission_sale_settlement']) && $department['e_commission_sale_settlement'] != 0 ? ($department['e_commission_sale_settlement']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_contract']) && $department['e_number_contract'] != 0 ? ($department['e_number_contract']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_revenue_contract']) && $department['e_revenue_contract'] != 0 ? ($department['e_revenue_contract']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_commission_sale']) && $department['e_commission_sale'] != 0 ? ($department['e_commission_sale']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_wr_contract']) && $department['e_number_wr_contract'] != 0 ? ($department['e_number_wr_contract']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_wr_revenue_contract']) && $department['e_wr_revenue_contract'] != 0 ? ($department['e_wr_revenue_contract']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_wr_commission_sale']) && $department['e_wr_commission_sale'] != 0 ? ($department['e_wr_commission_sale']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_contract_quantity']) && $department['e_total_contract_quantity'] != 0 ? ($department['e_total_contract_quantity']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_revenue_contract']) && $department['e_total_revenue_contract'] != 0 ? ($department['e_total_revenue_contract']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_commission_sale_value']) && $department['e_total_commission_sale_value'] != 0 ? ($department['e_total_commission_sale_value']) : '-') .'</b></td>';
                        $rows .= '</tr>';
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ hoàn thành</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_number_customer']) && $department['per_total_number_customer'] != 0 ? ($department['per_total_number_customer'] . '%') : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_number_customer_following']) && $department['per_number_customer_following'] != 0 ? ($department['per_number_customer_following'] . '%') : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_number_customer_common']) && $department['per_number_customer_common'] != 0 ? ($department['per_number_customer_common'] . '%') : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_number_customer_new']) && $department['per_number_customer_new'] != 0 ? ($department['per_number_customer_new'] . '%') : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_settlement_standard_value']) && $department['per_settlement_standard_value'] != 0 ? ($department['per_settlement_standard_value'] . '%') : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_order_quantity']) && $department['per_order_quantity'] != 0 ? ($department['per_order_quantity'] . '%') : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_order_quantity_value']) && $department['per_order_quantity_value'] != 0 ? ($department['per_order_quantity_value'] . '%') : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_standard_sale']) && $department['per_standard_sale'] != 0 ? ($department['per_standard_sale'] . '%') : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_quantity']) && $department['per_service_quantity'] != 0 ? ($department['per_service_quantity'] . '%') : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_quantity_value']) && $department['per_service_quantity_value'] != 0 ? ($department['per_service_quantity_value'] . '%') : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_standard_sale']) && $department['per_service_standard_sale'] != 0 ? ($department['per_service_standard_sale'] . '%') : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_quantity']) && $department['per_total_quantity'] != 0 ? ($department['per_total_quantity'] . '%') : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_quantity_value']) && $department['per_total_quantity_value'] != 0 ? ($department['per_total_quantity_value'] . '%') : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_standard_sale']) && $department['per_total_standard_sale'] != 0 ? ($department['per_total_standard_sale'] . '%') : '-') .'</b></td>';
                        $rows .= '</tr>';
                        foreach ($department['employee'] as $employeeindex => $employee) {
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($index + 1) .'.'. ($companyindex + 1) .'.'. ($departmentIndex + 1) .'.'. ($employeeindex + 1) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $employee['fullname']). '</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">Kế hoạch</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_number_customer']) && $employee['total_number_customer'] != 0 ? ($employee['total_number_customer']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_following']) && $employee['number_customer_following'] != 0 ? ($employee['number_customer_following']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_common']) && $employee['number_customer_common'] != 0 ? ($employee['number_customer_common']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_new']) && $employee['number_customer_new'] != 0 ? ($employee['number_customer_new']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['settlement_standard_value']) && $employee['settlement_standard_value'] != 0 ? ($employee['settlement_standard_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['order_quantity']) && $employee['order_quantity'] != 0 ? ($employee['order_quantity']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['order_quantity_value']) && $employee['order_quantity_value'] != 0 ? ($employee['order_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['standard_sale']) && $employee['standard_sale'] != 0 ? ($employee['standard_sale']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_quantity']) && $employee['service_quantity'] != 0 ? ($employee['service_quantity']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_quantity_value']) && $employee['service_quantity_value'] != 0 ? ($employee['service_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_standard_sale']) && $employee['service_standard_sale'] != 0 ? ($employee['service_standard_sale']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity']) && $employee['total_quantity'] != 0 ? ($employee['total_quantity']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity_value']) && $employee['total_quantity_value'] != 0 ? ($employee['total_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_standard_sale']) && $employee['total_standard_sale'] != 0 ? ($employee['total_standard_sale']) : '-') .'</td>';
                            $rows .= '</tr>';
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">Thực hiện</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_number_customer']) && $employee['e_total_number_customer'] != 0 ? ($employee['e_total_number_customer']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_following']) && $employee['e_number_customer_following'] != 0 ? ($employee['e_number_customer_following']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_common']) && $employee['e_number_customer_common'] != 0 ? ($employee['e_number_customer_common']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_new']) && $employee['e_number_customer_new'] != 0 ? ($employee['e_number_customer_new']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_commission_sale_settlement']) && $employee['e_commission_sale_settlement'] != 0 ? ($employee['e_commission_sale_settlement']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_contract']) && $employee['e_number_contract'] != 0 ? ($employee['e_number_contract']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_revenue_contract']) && $employee['e_revenue_contract'] != 0 ? ($employee['e_revenue_contract']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_commission_sale']) && $employee['e_commission_sale'] != 0 ? ($employee['e_commission_sale']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_wr_contract']) && $employee['e_number_wr_contract'] != 0 ? ($employee['e_number_wr_contract']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_wr_revenue_contract']) && $employee['e_wr_revenue_contract'] != 0 ? ($employee['e_wr_revenue_contract']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_wr_commission_sale']) && $employee['e_wr_commission_sale'] != 0 ? ($employee['e_wr_commission_sale']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_contract_quantity']) && $employee['e_total_contract_quantity'] != 0 ? ($employee['e_total_contract_quantity']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_revenue_contract']) && $employee['e_total_revenue_contract'] != 0 ? ($employee['e_total_revenue_contract']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_commission_sale_value']) && $employee['e_total_commission_sale_value'] != 0 ? ($employee['e_total_commission_sale_value']) : '-') .'</td>';
                            $rows .= '</tr>';
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ hoàn thành</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_number_customer']) && $employee['per_total_number_customer'] != 0 ? ($employee['per_total_number_customer']  . '%') : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_number_customer_following']) && $employee['per_number_customer_following'] != 0 ? ($employee['per_number_customer_following'] . '%') : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_number_customer_common']) && $employee['per_number_customer_common'] != 0 ? ($employee['per_number_customer_common'] . '%') : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_number_customer_new']) && $employee['per_number_customer_new'] != 0 ? ($employee['per_number_customer_new'] . '%') : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_settlement_standard_value']) && $employee['per_settlement_standard_value'] != 0 ? ($employee['per_settlement_standard_value'] . '%') : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_order_quantity']) && $employee['per_order_quantity'] != 0 ? ($employee['per_order_quantity'] . '%') : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_order_quantity_value']) && $employee['per_order_quantity_value'] != 0 ? ($employee['per_order_quantity_value'] . '%') : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_standard_sale']) && $employee['per_standard_sale'] != 0 ? ($employee['per_standard_sale'] . '%') : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_service_quantity']) && $employee['per_service_quantity'] != 0 ? ($employee['per_service_quantity'] . '%') : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_service_quantity_value']) && $employee['per_service_quantity_value'] != 0 ? ($employee['per_service_quantity_value'] . '%') : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_service_standard_sale']) && $employee['per_service_standard_sale'] != 0 ? ($employee['per_service_standard_sale'] . '%') : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_quantity']) && $employee['per_total_quantity'] != 0 ? ($employee['per_total_quantity'] . '%') : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_quantity_value']) && $employee['per_total_quantity_value'] != 0 ? ($employee['per_total_quantity_value'] . '%') : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_standard_sale']) && $employee['per_total_standard_sale'] != 0 ? ($employee['per_total_standard_sale'] . '%') : '-') .'</td>';
                            $rows .= '</tr>';
                        }
                    }
                }
            }
        } else if ($permissions['is_company']){
            foreach ($data['data'] as $companyindex => $company) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. ($companyindex + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $company['name']). '</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Kế hoạch</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['total_number_customer']) && $company['total_number_customer'] != 0 ? ($company['total_number_customer']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['number_customer_following']) && $company['number_customer_following'] != 0 ? ($company['number_customer_following']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['number_customer_common']) && $company['number_customer_common'] != 0 ? ($company['number_customer_common']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['number_customer_new']) && $company['number_customer_new'] != 0 ? ($company['number_customer_new']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['settlement_standard_value']) && $company['settlement_standard_value'] != 0 ? ($company['settlement_standard_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['order_quantity']) && $company['order_quantity'] != 0 ? ($company['order_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['order_quantity_value']) && $company['order_quantity_value'] != 0 ? ($company['order_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['standard_sale']) && $company['standard_sale'] != 0 ? ($company['standard_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['service_quantity']) && $company['service_quantity'] != 0 ? ($company['service_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['service_quantity_value']) && $company['service_quantity_value'] != 0 ? ($company['service_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['service_standard_sale']) && $company['service_standard_sale'] != 0 ? ($company['service_standard_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['total_quantity']) && $company['total_quantity'] != 0 ? ($company['total_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['total_quantity_value']) && $company['total_quantity_value'] != 0 ? ($company['total_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['total_standard_sale']) && $company['total_standard_sale'] != 0 ? ($company['total_standard_sale']) : '-') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Thực hiện</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_total_number_customer']) && $company['e_total_number_customer'] != 0 ? ($company['e_total_number_customer']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_customer_following']) && $company['e_number_customer_following'] != 0 ? ($company['e_number_customer_following']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_customer_common']) && $company['e_number_customer_common'] != 0 ? ($company['e_number_customer_common']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_customer_new']) && $company['e_number_customer_new'] != 0 ? ($company['e_number_customer_new']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_commission_sale_settlement']) && $company['e_commission_sale_settlement'] != 0 ? ($company['e_commission_sale_settlement']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_contract']) && $company['e_number_contract'] != 0 ? ($company['e_number_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_revenue_contract']) && $company['e_revenue_contract'] != 0 ? ($company['e_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_commission_sale']) && $company['e_commission_sale'] != 0 ? ($company['e_commission_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_wr_contract']) && $company['e_number_wr_contract'] != 0 ? ($company['e_number_wr_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_wr_revenue_contract']) && $company['e_wr_revenue_contract'] != 0 ? ($company['e_wr_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_wr_commission_sale']) && $company['e_wr_commission_sale'] != 0 ? ($company['e_wr_commission_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_total_contract_quantity']) && $company['e_total_contract_quantity'] != 0 ? ($company['e_total_contract_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_total_revenue_contract'] ) && $company['e_total_revenue_contract'] != 0 ? ($company['e_total_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_total_commission_sale_value'] ) && $company['e_total_commission_sale_value'] != 0 ? ($company['e_total_commission_sale_value']) : '-') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ hoàn thành</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_total_number_customer'] ) && $company['per_total_number_customer'] != 0 ? ($company['per_total_number_customer'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_number_customer_following']) && $company['per_number_customer_following'] != 0 ? ($company['per_number_customer_following'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_number_customer_common']) && $company['per_number_customer_common'] != 0 ? ($company['per_number_customer_common'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_number_customer_new']) && $company['per_number_customer_new'] != 0 ? ($company['per_number_customer_new'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_settlement_standard_value']) && $company['per_settlement_standard_value'] != 0 ? ($company['per_settlement_standard_value'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_order_quantity']) && $company['per_order_quantity'] != 0 ? ($company['per_order_quantity'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_order_quantity_value']) && $company['per_order_quantity_value'] != 0 ? ($company['per_order_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_standard_sale']) && $company['per_standard_sale'] != 0 ? ($company['per_standard_sale'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_service_quantity']) && $company['per_service_quantity'] != 0 ? ($company['per_service_quantity'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_service_quantity_value']) && $company['per_service_quantity_value'] != 0 ? ($company['per_service_quantity_value'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_service_standard_sale']) && $company['per_service_standard_sale'] != 0 ? ($company['per_service_standard_sale'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_total_quantity']) && $company['per_total_quantity'] != 0 ? ($company['per_total_quantity'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_total_quantity_value']) && $company['per_total_quantity_value'] != 0 ? ($company['per_total_quantity_value'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['per_total_standard_sale'] ) && $company['per_total_standard_sale'] != 0 ? ($company['per_total_standard_sale'] . '%') : '-') .'</b></td>';
                $rows .= '</tr>';
                foreach ($company['department'] as $departmentIndex => $department) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;" rowspan="3"><b>'. ($companyindex + 1) .'.'. ($departmentIndex + 1) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;" rowspan="3"><b>Tháng '. str_replace('&', ' &amp; ', $department['name']). '</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Kế hoạch</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_number_customer']) && $department['total_number_customer'] != 0 ? ($department['total_number_customer']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['number_customer_following']) && $department['number_customer_following'] != 0 ? ($department['number_customer_following']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['number_customer_common']) && $department['number_customer_common'] != 0 ? ($department['number_customer_common']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['number_customer_new']) && $department['number_customer_new'] != 0 ? ($department['number_customer_new']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['settlement_standard_value']) && $department['settlement_standard_value'] != 0 ? ($department['settlement_standard_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['order_quantity']) && $department['order_quantity'] != 0 ? ($department['order_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['order_quantity_value']) && $department['order_quantity_value'] != 0 ? ($department['order_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['standard_sale']) && $department['standard_sale'] != 0 ? ($department['standard_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['service_quantity']) && $department['service_quantity'] != 0 ? ($department['service_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['service_quantity_value']) && $department['service_quantity_value'] != 0 ? ($department['service_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['service_standard_sale']) && $department['service_standard_sale'] != 0 ? ($department['service_standard_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_quantity']) && $department['total_quantity'] != 0 ? ($department['total_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_quantity_value']) && $department['total_quantity_value'] != 0 ? ($department['total_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_standard_sale']) && $department['total_standard_sale'] != 0 ? ($department['total_standard_sale']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Thực hiện</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_number_customer']) && $department['e_total_number_customer'] != 0 ? ($department['e_total_number_customer']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_customer_following']) && $department['e_number_customer_following'] != 0 ? ($department['e_number_customer_following']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_customer_common']) && $department['e_number_customer_common'] != 0 ? ($department['e_number_customer_common']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_customer_new']) && $department['e_number_customer_new'] != 0 ? ($department['e_number_customer_new']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_commission_sale_settlement']) && $department['e_commission_sale_settlement'] != 0 ? ($department['e_commission_sale_settlement']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_contract']) && $department['e_number_contract'] != 0 ? ($department['e_number_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_revenue_contract']) && $department['e_revenue_contract'] != 0 ? ($department['e_revenue_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_commission_sale']) && $department['e_commission_sale'] != 0 ? ($department['e_commission_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_wr_contract']) && $department['e_number_wr_contract'] != 0 ? ($department['e_number_wr_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_wr_revenue_contract']) && $department['e_wr_revenue_contract'] != 0 ? ($department['e_wr_revenue_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_wr_commission_sale']) && $department['e_wr_commission_sale'] != 0 ? ($department['e_wr_commission_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_contract_quantity']) && $department['e_total_contract_quantity'] != 0 ? ($department['e_total_contract_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_revenue_contract']) && $department['e_total_revenue_contract'] != 0 ? ($department['e_total_revenue_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_commission_sale_value']) && $department['e_total_commission_sale_value'] != 0 ? ($department['e_total_commission_sale_value']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ hoàn thành</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_number_customer']) && $department['per_total_number_customer'] != 0 ? ($department['per_total_number_customer'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_number_customer_following']) && $department['per_number_customer_following'] != 0 ? ($department['per_number_customer_following'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_number_customer_common']) && $department['per_number_customer_common'] != 0 ? ($department['per_number_customer_common'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_number_customer_new']) && $department['per_number_customer_new'] != 0 ? ($department['per_number_customer_new'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_settlement_standard_value']) && $department['per_settlement_standard_value'] != 0 ? ($department['per_settlement_standard_value'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_order_quantity']) && $department['per_order_quantity'] != 0 ? ($department['per_order_quantity'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_order_quantity_value']) && $department['per_order_quantity_value'] != 0 ? ($department['per_order_quantity_value'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_standard_sale']) && $department['per_standard_sale'] != 0 ? ($department['per_standard_sale'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_quantity']) && $department['per_service_quantity'] != 0 ? ($department['per_service_quantity'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_quantity_value']) && $department['per_service_quantity_value'] != 0 ? ($department['per_service_quantity_value'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_standard_sale']) && $department['per_service_standard_sale'] != 0 ? ($department['per_service_standard_sale'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_quantity']) && $department['per_total_quantity'] != 0 ? ($department['per_total_quantity'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_quantity_value']) && $department['per_total_quantity_value'] != 0 ? ($department['per_total_quantity_value'] . '%') : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_standard_sale']) && $department['per_total_standard_sale'] != 0 ? ($department['per_total_standard_sale'] . '%') : '-') .'</b></td>';
                    $rows .= '</tr>';
                    foreach ($department['employee'] as $employeeindex => $employee) {
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($companyindex + 1) .'.'. ($departmentIndex + 1) .'.'. ($employeeindex + 1) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $employee['fullname']). '</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">Kế hoạch</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_number_customer']) && $employee['total_number_customer'] != 0 ? ($employee['total_number_customer']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_following']) && $employee['number_customer_following'] != 0 ? ($employee['number_customer_following']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_common']) && $employee['number_customer_common'] != 0 ? ($employee['number_customer_common']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_new']) && $employee['number_customer_new'] != 0 ? ($employee['number_customer_new']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['settlement_standard_value']) && $employee['settlement_standard_value'] != 0 ? ($employee['settlement_standard_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['order_quantity']) && $employee['order_quantity'] != 0 ? ($employee['order_quantity']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['order_quantity_value']) && $employee['order_quantity_value'] != 0 ? ($employee['order_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['standard_sale']) && $employee['standard_sale'] != 0 ? ($employee['standard_sale']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_quantity']) && $employee['service_quantity'] != 0 ? ($employee['service_quantity']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_quantity_value']) && $employee['service_quantity_value'] != 0 ? ($employee['service_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_standard_sale']) && $employee['service_standard_sale'] != 0 ? ($employee['service_standard_sale']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity']) && $employee['total_quantity'] != 0 ? ($employee['total_quantity']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity_value']) && $employee['total_quantity_value'] != 0 ? ($employee['total_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_standard_sale']) && $employee['total_standard_sale'] != 0 ? ($employee['total_standard_sale']) : '-') .'</td>';
                        $rows .= '</tr>';
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">Thực hiện</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_number_customer']) && $employee['e_total_number_customer'] != 0 ? ($employee['e_total_number_customer']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_following']) && $employee['e_number_customer_following'] != 0 ? ($employee['e_number_customer_following']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_common']) && $employee['e_number_customer_common'] != 0 ? ($employee['e_number_customer_common']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_new']) && $employee['e_number_customer_new'] != 0 ? ($employee['e_number_customer_new']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_commission_sale_settlement']) && $employee['e_commission_sale_settlement'] != 0 ? ($employee['e_commission_sale_settlement']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_contract']) && $employee['e_number_contract'] != 0 ? ($employee['e_number_contract']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_revenue_contract']) && $employee['e_revenue_contract'] != 0 ? ($employee['e_revenue_contract']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_commission_sale']) && $employee['e_commission_sale'] != 0 ? ($employee['e_commission_sale']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_wr_contract']) && $employee['e_number_wr_contract'] != 0 ? ($employee['e_number_wr_contract']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_wr_revenue_contract']) && $employee['e_wr_revenue_contract'] != 0 ? ($employee['e_wr_revenue_contract']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_wr_commission_sale']) && $employee['e_wr_commission_sale'] != 0 ? ($employee['e_wr_commission_sale']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_contract_quantity']) && $employee['e_total_contract_quantity'] != 0 ? ($employee['e_total_contract_quantity']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_revenue_contract']) && $employee['e_total_revenue_contract'] != 0 ? ($employee['e_total_revenue_contract']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_commission_sale_value']) && $employee['e_total_commission_sale_value'] != 0 ? ($employee['e_total_commission_sale_value']) : '-') .'</td>';
                        $rows .= '</tr>';
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ hoàn thành</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_number_customer']) && $employee['per_total_number_customer'] != 0 ? ($employee['per_total_number_customer'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_number_customer_following']) && $employee['per_number_customer_following'] != 0 ? ($employee['per_number_customer_following'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_number_customer_common']) && $employee['per_number_customer_common'] != 0 ? ($employee['per_number_customer_common'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_number_customer_new']) && $employee['per_number_customer_new'] != 0 ? ($employee['per_number_customer_new'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_settlement_standard_value']) && $employee['per_settlement_standard_value'] != 0 ? ($employee['per_settlement_standard_value'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_order_quantity']) && $employee['per_order_quantity'] != 0 ? ($employee['per_order_quantity'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_order_quantity_value']) && $employee['per_order_quantity_value'] != 0 ? ($employee['per_order_quantity_value'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_standard_sale']) && $employee['per_standard_sale'] != 0 ? ($employee['per_standard_sale'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_service_quantity']) && $employee['per_service_quantity'] != 0 ? ($employee['per_service_quantity'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_service_quantity_value']) && $employee['per_service_quantity_value'] != 0 ? ($employee['per_service_quantity_value'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_service_standard_sale']) && $employee['per_service_standard_sale'] != 0 ? ($employee['per_service_standard_sale'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_quantity']) && $employee['per_total_quantity'] != 0 ? ($employee['per_total_quantity'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_quantity_value']) && $employee['per_total_quantity_value'] != 0 ? ($employee['per_total_quantity_value'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_standard_sale']) && $employee['per_total_standard_sale'] != 0 ? ($employee['per_total_standard_sale'] . '%') : '-') .'</td>';
                        $rows .= '</tr>';
                    }
                }
            }
        } elseif ($permissions['is_department']) {
            foreach ($data['data'] as $departmentIndex => $department) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;" rowspan="3"><b>'. ($departmentIndex + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;" rowspan="3"><b>Tháng '. str_replace('&', ' &amp; ', $department['name']). '</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Kế hoạch</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_number_customer']) && $department['total_number_customer'] != 0 ? ($department['total_number_customer']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['number_customer_following']) && $department['number_customer_following'] != 0 ? ($department['number_customer_following']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['number_customer_common']) && $department['number_customer_common'] != 0 ? ($department['number_customer_common']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['number_customer_new']) && $department['number_customer_new'] != 0 ? ($department['number_customer_new']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['settlement_standard_value']) && $department['settlement_standard_value'] != 0 ? ($department['settlement_standard_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['order_quantity']) && $department['order_quantity'] != 0 ? ($department['order_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['order_quantity_value']) && $department['order_quantity_value'] != 0 ? ($department['order_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['standard_sale']) && $department['standard_sale'] != 0 ? ($department['standard_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['service_quantity']) && $department['service_quantity'] != 0 ? ($department['service_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['service_quantity_value']) && $department['service_quantity_value'] != 0 ? ($department['service_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['service_standard_sale']) && $department['service_standard_sale'] != 0 ? ($department['service_standard_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_quantity']) && $department['total_quantity'] != 0 ? ($department['total_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_quantity_value']) && $department['total_quantity_value'] != 0 ? ($department['total_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_standard_sale']) && $department['total_standard_sale'] != 0 ? ($department['total_standard_sale']) : '-') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Thực hiện</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_number_customer']) && $department['e_total_number_customer'] != 0 ? ($department['e_total_number_customer']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_customer_following']) && $department['e_number_customer_following'] != 0 ? ($department['e_number_customer_following']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_customer_common']) && $department['e_number_customer_common'] != 0 ? ($department['e_number_customer_common']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_customer_new']) && $department['e_number_customer_new'] != 0 ? ($department['e_number_customer_new']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_commission_sale_settlement']) && $department['e_commission_sale_settlement'] != 0 ? ($department['e_commission_sale_settlement']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_contract']) && $department['e_number_contract'] != 0 ? ($department['e_number_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_revenue_contract']) && $department['e_revenue_contract'] != 0 ? ($department['e_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_commission_sale']) && $department['e_commission_sale'] != 0 ? ($department['e_commission_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_wr_contract']) && $department['e_number_wr_contract'] != 0 ? ($department['e_number_wr_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_wr_revenue_contract']) && $department['e_wr_revenue_contract'] != 0 ? ($department['e_wr_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_wr_commission_sale']) && $department['e_wr_commission_sale'] != 0 ? ($department['e_wr_commission_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_contract_quantity']) && $department['e_total_contract_quantity'] != 0 ? ($department['e_total_contract_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_revenue_contract']) && $department['e_total_revenue_contract'] != 0 ? ($department['e_total_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_commission_sale_value']) && $department['e_total_commission_sale_value'] != 0 ? ($department['e_total_commission_sale_value']) : '-') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ hoàn thành</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_number_customer']) && $department['per_total_number_customer'] != 0 ? ($department['per_total_number_customer'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_number_customer_following']) && $department['per_number_customer_following'] != 0 ? ($department['per_number_customer_following'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_number_customer_common']) && $department['per_number_customer_common'] != 0 ? ($department['per_number_customer_common'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_number_customer_new']) && $department['per_number_customer_new'] != 0 ? ($department['per_number_customer_new'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_settlement_standard_value']) && $department['per_settlement_standard_value'] != 0 ? ($department['per_settlement_standard_value'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_order_quantity']) && $department['per_order_quantity'] != 0 ? ($department['per_order_quantity'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_order_quantity_value']) && $department['per_order_quantity_value'] != 0 ? ($department['per_order_quantity_value'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_standard_sale']) && $department['per_standard_sale'] != 0 ? ($department['per_standard_sale'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_quantity']) && $department['per_service_quantity'] != 0 ? ($department['per_service_quantity'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_quantity_value']) && $department['per_service_quantity_value'] != 0 ? ($department['per_service_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_standard_sale']) && $department['per_service_standard_sale'] != 0 ? ($department['per_service_standard_sale'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_quantity']) && $department['per_total_quantity'] != 0 ? ($department['per_total_quantity'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_quantity_value']) && $department['per_total_quantity_value'] != 0 ? ($department['per_total_quantity_value'] . '%') : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_standard_sale']) && $department['per_total_standard_sale'] != 0 ? ($department['per_total_standard_sale'] . '%') : '-') .'</b></td>';
                $rows .= '</tr>';
                    foreach ($department['employee'] as $employeeindex => $employee) {
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($departmentIndex + 1) .'.'. ($employeeindex + 1) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $employee['fullname']). '</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">Kế hoạch</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_number_customer']) && $employee['total_number_customer'] != 0 ? ($employee['total_number_customer']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_following']) && $employee['number_customer_following'] != 0 ? ($employee['number_customer_following']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_common']) && $employee['number_customer_common'] != 0 ? ($employee['number_customer_common']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_new']) && $employee['number_customer_new'] != 0 ? ($employee['number_customer_new']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['settlement_standard_value']) && $employee['settlement_standard_value'] != 0 ? ($employee['settlement_standard_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['order_quantity']) && $employee['order_quantity'] != 0 ? ($employee['order_quantity']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['order_quantity_value']) && $employee['order_quantity_value'] != 0 ? ($employee['order_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['standard_sale']) && $employee['standard_sale'] != 0 ? ($employee['standard_sale']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_quantity']) && $employee['service_quantity'] != 0 ? ($employee['service_quantity']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_quantity_value']) && $employee['service_quantity_value'] != 0 ? ($employee['service_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_standard_sale']) && $employee['service_standard_sale'] != 0 ? ($employee['service_standard_sale']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity']) && $employee['total_quantity'] != 0 ? ($employee['total_quantity']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity_value']) && $employee['total_quantity_value'] != 0 ? ($employee['total_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_standard_sale']) && $employee['total_standard_sale'] != 0 ? ($employee['total_standard_sale']) : '-') .'</td>';
                        $rows .= '</tr>';
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">Thực hiện</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_number_customer']) && $employee['e_total_number_customer'] != 0 ? ($employee['e_total_number_customer']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_following']) && $employee['e_number_customer_following'] != 0 ? ($employee['e_number_customer_following']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_common']) && $employee['e_number_customer_common'] != 0 ? ($employee['e_number_customer_common']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_new']) && $employee['e_number_customer_new'] != 0 ? ($employee['e_number_customer_new']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_commission_sale_settlement']) && $employee['e_commission_sale_settlement'] != 0 ? ($employee['e_commission_sale_settlement']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_contract']) && $employee['e_number_contract'] != 0 ? ($employee['e_number_contract']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_revenue_contract']) && $employee['e_revenue_contract'] != 0 ? ($employee['e_revenue_contract']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_commission_sale']) && $employee['e_commission_sale'] != 0 ? ($employee['e_commission_sale']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_wr_contract']) && $employee['e_number_wr_contract'] != 0 ? ($employee['e_number_wr_contract']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_wr_revenue_contract']) && $employee['e_wr_revenue_contract'] != 0 ? ($employee['e_wr_revenue_contract']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_wr_commission_sale']) && $employee['e_wr_commission_sale'] != 0 ? ($employee['e_wr_commission_sale']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_contract_quantity']) && $employee['e_total_contract_quantity'] != 0 ? ($employee['e_total_contract_quantity']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_revenue_contract']) && $employee['e_total_revenue_contract'] != 0 ? ($employee['e_total_revenue_contract']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_commission_sale_value']) && $employee['e_total_commission_sale_value'] != 0 ? ($employee['e_total_commission_sale_value']) : '-') .'</td>';
                        $rows .= '</tr>';
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ hoàn thành</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_number_customer']) && $employee['per_total_number_customer'] != 0 ? ($employee['per_total_number_customer'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_number_customer_following']) && $employee['per_number_customer_following'] != 0 ? ($employee['per_number_customer_following'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_number_customer_common']) && $employee['per_number_customer_common'] != 0 ? ($employee['per_number_customer_common'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_number_customer_new']) && $employee['per_number_customer_new'] != 0 ? ($employee['per_number_customer_new'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_settlement_standard_value']) && $employee['per_settlement_standard_value'] != 0 ? ($employee['per_settlement_standard_value'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_order_quantity']) && $employee['per_order_quantity'] != 0 ? ($employee['per_order_quantity'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_order_quantity_value']) && $employee['per_order_quantity_value'] != 0 ? ($employee['per_order_quantity_value'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_standard_sale']) && $employee['per_standard_sale'] != 0 ? ($employee['per_standard_sale'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_service_quantity']) && $employee['per_service_quantity'] != 0 ? ($employee['per_service_quantity'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_service_quantity_value']) && $employee['per_service_quantity_value'] != 0 ? ($employee['per_service_quantity_value'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_service_standard_sale']) && $employee['per_service_standard_sale'] != 0 ? ($employee['per_service_standard_sale'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_quantity']) && $employee['per_total_quantity'] != 0 ? ($employee['per_total_quantity'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_quantity_value']) && $employee['per_total_quantity_value'] != 0 ? ($employee['per_total_quantity_value'] . '%') : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_standard_sale']) && $employee['per_total_standard_sale'] != 0 ? ($employee['per_total_standard_sale'] . '%') : '-') .'</td>';
                        $rows .= '</tr>';
                    }
            }
        } else {
            foreach ($data['data'] as $employeeindex => $employee) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($employeeindex + 1) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $employee['fullname']). '</td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">Kế hoạch</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_number_customer']) && $employee['total_number_customer'] != 0 ? ($employee['total_number_customer']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_following']) && $employee['number_customer_following'] != 0 ? ($employee['number_customer_following']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_common']) && $employee['number_customer_common'] != 0 ? ($employee['number_customer_common']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_new']) && $employee['number_customer_new'] != 0 ? ($employee['number_customer_new']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['settlement_standard_value']) && $employee['settlement_standard_value'] != 0 ? ($employee['settlement_standard_value']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['order_quantity']) && $employee['order_quantity'] != 0 ? ($employee['order_quantity']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['order_quantity_value']) && $employee['order_quantity_value'] != 0 ? ($employee['order_quantity_value']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['standard_sale']) && $employee['standard_sale'] != 0 ? ($employee['standard_sale']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_quantity']) && $employee['service_quantity'] != 0 ? ($employee['service_quantity']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_quantity_value']) && $employee['service_quantity_value'] != 0 ? ($employee['service_quantity_value']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_standard_sale']) && $employee['service_standard_sale'] != 0 ? ($employee['service_standard_sale']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity']) && $employee['total_quantity'] != 0 ? ($employee['total_quantity']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity_value']) && $employee['total_quantity_value'] != 0 ? ($employee['total_quantity_value']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_standard_sale']) && $employee['total_standard_sale'] != 0 ? ($employee['total_standard_sale']) : '-') .'</td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">Thực hiện</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_number_customer']) && $employee['e_total_number_customer'] != 0 ? ($employee['e_total_number_customer']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_following']) && $employee['e_number_customer_following'] != 0 ? ($employee['e_number_customer_following']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_common']) && $employee['e_number_customer_common'] != 0 ? ($employee['e_number_customer_common']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_new']) && $employee['e_number_customer_new'] != 0 ? ($employee['e_number_customer_new']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_commission_sale_settlement']) && $employee['e_commission_sale_settlement'] != 0 ? ($employee['e_commission_sale_settlement']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_contract']) && $employee['e_number_contract'] != 0 ? ($employee['e_number_contract']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_revenue_contract']) && $employee['e_revenue_contract'] != 0 ? ($employee['e_revenue_contract']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_commission_sale']) && $employee['e_commission_sale'] != 0 ? ($employee['e_commission_sale']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_wr_contract']) && $employee['e_number_wr_contract'] != 0 ? ($employee['e_number_wr_contract']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_wr_revenue_contract']) && $employee['e_wr_revenue_contract'] != 0 ? ($employee['e_wr_revenue_contract']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_wr_commission_sale']) && $employee['e_wr_commission_sale'] != 0 ? ($employee['e_wr_commission_sale']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_contract_quantity']) && $employee['e_total_contract_quantity'] != 0 ? ($employee['e_total_contract_quantity']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_revenue_contract']) && $employee['e_total_revenue_contract'] != 0 ? ($employee['e_total_revenue_contract']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_commission_sale_value']) && $employee['e_total_commission_sale_value'] != 0 ? ($employee['e_total_commission_sale_value']) : '-') .'</td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ hoàn thành</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_number_customer']) && $employee['per_total_number_customer'] != 0 ? ($employee['per_total_number_customer'] . '%') : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_number_customer_following']) && $employee['per_number_customer_following'] != 0 ? ($employee['per_number_customer_following'] . '%') : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_number_customer_common']) && $employee['per_number_customer_common'] != 0 ? ($employee['per_number_customer_common'] . '%') : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_number_customer_new']) && $employee['per_number_customer_new'] != 0 ? ($employee['per_number_customer_new'] . '%') : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_settlement_standard_value']) && $employee['per_settlement_standard_value'] != 0 ? ($employee['per_settlement_standard_value'] . '%') : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_order_quantity']) && $employee['per_order_quantity'] != 0 ? ($employee['per_order_quantity'] . '%') : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_order_quantity_value']) && $employee['per_order_quantity_value'] != 0 ? ($employee['per_order_quantity_value'] . '%') : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_standard_sale']) && $employee['per_standard_sale'] != 0 ? ($employee['per_standard_sale'] . '%') : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_service_quantity']) && $employee['per_service_quantity'] != 0 ? ($employee['per_service_quantity'] . '%') : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_service_quantity_value']) && $employee['per_service_quantity_value'] != 0 ? ($employee['per_service_quantity_value'] . '%') : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_service_standard_sale']) && $employee['per_service_standard_sale'] != 0 ? ($employee['per_service_standard_sale'] . '%') : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_quantity']) && $employee['per_total_quantity'] != 0 ? ($employee['per_total_quantity'] . '%') : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_quantity_value']) && $employee['per_total_quantity_value'] != 0 ? ($employee['per_total_quantity_value'] . '%') : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['per_total_standard_sale']) && $employee['per_total_standard_sale'] != 0 ? ($employee['per_total_standard_sale'] . '%') : '-') .'</td>';
                $rows .= '</tr>';
            }
        }


        $result = '<table style="width: 100%; table-layout: auto; font-size: 14px;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 300px" rowspan="2"><b>Tỉnh/TP</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>Chỉ tiêu</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>SL khách hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>KH đang theo dõi</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>KH chung</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>KH mới khai thác</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>Doanh số tiêu chuẩn quyết toán</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 270px" colspan="3"><b>Hợp đồng hàng hóa</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 270px" colspan="3"><b>Hợp đồng dịch vụ</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 270px" colspan="3"><b>Tổng cộng</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>DS theo HĐ</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>DS tiêu chuẩn</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>DS theo HĐ</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>DS tiêu chuẩn</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>DS theo HĐ</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>DS tiêu chuẩn</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: center" colspan="2" rowspan="3"><b>TỔNG CỘNG</b></td>
                    <td style="border: 1px solid black; text-align: left"><b>Kế hoạch</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['total_number_customer']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['number_customer_following']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['number_customer_common']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['number_customer_new']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['settlement_standard_value']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['order_quantity']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['order_quantity_value']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['standard_sale']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['service_quantity']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['service_quantity_value']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['service_standard_sale']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['total_quantity']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['total_quantity_value']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['total_standard_sale']) .'</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: left"><b>Thực hiện</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_total_number_customer']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_number_customer_following']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_number_customer_common']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_number_customer_new']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_commission_sale_settlement']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_number_contract']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_revenue_contract']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_commission_sale']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_number_wr_contract']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_wr_revenue_contract']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_wr_commission_sale']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_total_contract_quantity']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_total_revenue_contract']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_total_commission_sale_value']) .'</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: left"><b>Tỷ lệ hoàn thành</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_total_number_customer'] . '%') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_number_customer_following'] . '%') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_number_customer_common'] . '%') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_number_customer_new'] . '%') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_settlement_standard_value'] . '%') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_order_quantity'] . '%') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_order_quantity_value'] . '%') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_standard_sale'] . '%') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_service_quantity'] . '%') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_service_quantity_value'] . '%') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_service_standard_sale'] . '%') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_total_quantity'] . '%') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_total_quantity_value'] . '%') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_total_standard_sale'] . '%') .'</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public static function searchFilter($query, $request, $permissions, $department_ids = null, $employee_ids = null, $customer_ids = null)
    {
        if ($permissions['is_all_company']) {
        } else if($permissions['is_company']) {
            $query->where('fc.company_id', '=', auth()->user()->info->company_id);
        } else if($permissions['is_department']) {
            $query->where('fc.department_id', '=', auth()->user()->info->department_id);
        } else if($permissions['is_part']) {
            $query->where('fc.part_id', '=', auth()->user()->info->part_id);
        } else {
            $query->where('fc.created_by', '=', auth()->user()->id);
        }

        if (isset($request->from_month)) {
            $query->whereMonth('fc.approved_time', '>=', $request->from_month);
        }
        if (isset($request->to_month)) {
            $query->whereMonth('fc.approved_time', '<=', $request->to_month);
        }

        if (isset($request->year)) {
            $query->whereYear('fc.approved_time', $request->year);
        }

        if($department_ids) {
            $query->whereIn('fc.department_id', $department_ids);
        }

        if($employee_ids) {
            $query->whereIn('fc.created_by', $employee_ids);
        }

        if($customer_ids) {
            $query->whereIn('c.created_by', $customer_ids);
        }

        if (!empty($request->company_id)) {
            $query->where('fc.company_id', $request->company_id);
        }

        if (!empty($request->department_id)) {
            $query->where('fc.department_id', $request->department_id);
        }

        if (!empty($request->part_id)) {
            $query->where('fc.part_id', $request->part_id);
        }

        if (!empty($request->employee_id)) {
            $query->where('fc.created_by', $request->employee_id);
        }

        if (!empty($request->province_ids)) {
            $query->whereIn('c.province_id', $request->province_ids);
        }

        if ($request->customer_group_id) {
            $query->whereIn('cus.customer_group_id', $request->customer_group_id);
        }

        return $query;
    }

    public static function getDataFollowGroup($data, $commissionSaleSettlementProvince, $commissionSaleSettlementCompany, $commissionSaleSettlementDepartment, $commissionSaleSettlementEmployee, $province = null, $company = null, $department = null) {
        $result = [
            'provinceData' => [],
            'companyData' => [],
            'departmentData' => []
        ];
        foreach ($data as $item) {
            $commissionSaleSettlement = $commissionSaleSettlementEmployee
                    ->where('province_id', $item['province_id'])
                    ->where('company_id', $item['company_id'])
                    ->where('department_id', $item['department_id'])
                    ->where('created_by', $item['created_by'])
                    ->first();

            if($commissionSaleSettlement) {
                $item['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary);
                $item['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
            } else {
                $item['e_settlement_contract_ary'] = [];
                $item['e_commission_sale_settlement'] = 0;
            }

            if ($department) {
                // Tạo key nhóm dựa trên province_id, company_id và department_id
                $groupKey = $item['province_id'] . '-' . $item['company_id'] . '-' . $item['department_id'];
                
                if (!array_key_exists($groupKey, $result['departmentData'])) {
                    $commissionSaleSettlement = $commissionSaleSettlementDepartment
                        ->where('province_id', $item['province_id'])
                        ->where('company_id', $item['company_id'])
                        ->where('department_id', $item['department_id'])
                        ->first();
                    // Nếu chưa tồn tại, thêm mới vào grouped
                    $result['departmentData'][$groupKey] = [
                        "province_id" => $item['province_id'],
                        "company_id" => $item['company_id'],
                        "created_by" => $item['created_by'],
                        "department_id" => $item['department_id'],
                        "name" => $item['name'],
                        "e_number_contract_ary" => array_filter($item['e_number_contract_ary'] ?? []),
                        "e_number_wr_contract_ary" => array_filter($item['e_number_wr_contract_ary'] ?? []),
                        "e_commission_sale" => (float)$item['e_commission_sale'],
                        "e_revenue_contract" => (float)$item['e_revenue_contract'],
                        "e_wr_commission_sale" => (float)($item['e_wr_commission_sale'] ?? 0),
                        "e_wr_revenue_contract" => (float)($item['e_wr_revenue_contract'] ?? 0),
                        "e_number_customer_following_ary" => array_filter($item['e_number_customer_following_ary']),
                        "e_number_customer_common_ary" => array_filter($item['e_number_customer_common_ary']),
                        "e_number_customer_new_ary" => array_filter($item['e_number_customer_new_ary']),
                    ];
                    if($commissionSaleSettlement) {
                        $result['departmentData'][$groupKey]['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary);
                        $result['departmentData'][$groupKey]['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
                    } else {
                        $result['departmentData'][$groupKey]['e_settlement_contract_ary'] = [];
                        $result['departmentData'][$groupKey]['e_commission_sale_settlement'] = 0;
                    }
                } else {
                    // Nếu đã tồn tại, gộp dữ liệu
                    $existing = $result['departmentData'][$groupKey];
    
                    $result['departmentData'][$groupKey] = [
                        "province_id" => $existing['province_id'],
                        "company_id" => $existing['company_id'],
                        "created_by" => $existing['created_by'],
                        "department_id" => $existing['department_id'],
                        "name" => $existing['name'],
                        "e_number_contract_ary" => array_unique(array_merge($existing['e_number_contract_ary'], array_filter($item['e_number_contract_ary']))),
                        "e_commission_sale" => $existing['e_commission_sale'] + (float)$item['e_commission_sale'],
                        "e_revenue_contract" => $existing['e_revenue_contract'] + (float)$item['e_revenue_contract'],
                        "e_number_wr_contract_ary" => array_unique(array_merge($existing['e_number_wr_contract_ary'], array_filter($item['e_number_wr_contract_ary'] ?? []))),
                        "e_wr_commission_sale" => $existing['e_wr_commission_sale'] + (float)($item['e_wr_commission_sale'] ?? 0),
                        "e_wr_revenue_contract" => $existing['e_wr_revenue_contract'] + (float)($item['e_wr_revenue_contract'] ?? 0),
                        "e_number_customer_following_ary" => array_unique(array_merge($existing['e_number_customer_following_ary'], array_filter($item['e_number_customer_following_ary']))),
                        "e_number_customer_common_ary" => array_unique(array_merge($existing['e_number_customer_common_ary'], array_filter($item['e_number_customer_common_ary']))),
                        "e_number_customer_new_ary" => array_unique(array_merge($existing['e_number_customer_new_ary'], array_filter($item['e_number_customer_new_ary']))),
                        "e_settlement_contract_ary" => $existing['e_settlement_contract_ary'],
                        "e_commission_sale_settlement" => $existing['e_commission_sale_settlement'],
                    ];
                }
            }
             
            if ($company) {
                // Tạo key nhóm dựa trên company_id
                $groupKey = $item['province_id'] . '-' . $item['company_id'];
                if (!array_key_exists($groupKey, $result['companyData'])) {
                    $commissionSaleSettlement = $commissionSaleSettlementCompany
                        ->where('province_id', $item['province_id'])
                        ->where('company_id', $item['company_id'])
                        ->first();
                    // Nếu chưa tồn tại, thêm mới vào grouped
                    $result['companyData'][$groupKey] = [
                        "province_id" => $item['province_id'],
                        "company_id" => $item['company_id'],
                        "name" => $item['company_name'],
                        "created_by" => $item['created_by'],
                        "department_id" => $item['department_id'],
                        "e_number_contract_ary" => array_filter($item['e_number_contract_ary'] ?? []),
                        "e_number_wr_contract_ary" => array_filter($item['e_number_wr_contract_ary'] ?? []),
                        "e_commission_sale" => (float)$item['e_commission_sale'],
                        "e_revenue_contract" => (float)$item['e_revenue_contract'],
                        "e_wr_commission_sale" => (float)($item['e_wr_commission_sale'] ?? 0),
                        "e_wr_revenue_contract" => (float)($item['e_wr_revenue_contract'] ?? 0),
                        "e_number_customer_following_ary" => array_filter($item['e_number_customer_following_ary']),
                        "e_number_customer_common_ary" => array_filter($item['e_number_customer_common_ary']),
                        "e_number_customer_new_ary" => array_filter($item['e_number_customer_new_ary']),
                    ];
                    if($commissionSaleSettlement) {
                        $result['companyData'][$groupKey]['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary);
                        $result['companyData'][$groupKey]['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
                    } else {
                        $result['companyData'][$groupKey]['e_settlement_contract_ary'] = [];
                        $result['companyData'][$groupKey]['e_commission_sale_settlement'] = 0;
                    }
                } else {
                    // Nếu đã tồn tại, gộp dữ liệu
                    $existing = $result['companyData'][$groupKey];
    
                    $result['companyData'][$groupKey] = [
                        "province_id" => $existing['province_id'],
                        "company_id" => $existing['company_id'],
                        "name" => $existing['name'],
                        "created_by" => $existing['created_by'],
                        "department_id" => $existing['department_id'],
                        "e_number_contract_ary" => array_unique(array_merge($existing['e_number_contract_ary'], array_filter($item['e_number_contract_ary']))),
                        "e_commission_sale" => $existing['e_commission_sale'] + (float)$item['e_commission_sale'],
                        "e_revenue_contract" => $existing['e_revenue_contract'] + (float)$item['e_revenue_contract'],
                        "e_number_wr_contract_ary" => array_unique(array_merge($existing['e_number_wr_contract_ary'], array_filter($item['e_number_wr_contract_ary'] ?? []))),
                        "e_wr_commission_sale" => $existing['e_wr_commission_sale'] + (float)($item['e_wr_commission_sale'] ?? 0),
                        "e_wr_revenue_contract" => $existing['e_wr_revenue_contract'] + (float)($item['e_wr_revenue_contract'] ?? 0),
                        "e_number_customer_following_ary" => array_unique(array_merge($existing['e_number_customer_following_ary'], array_filter($item['e_number_customer_following_ary']))),
                        "e_number_customer_common_ary" => array_unique(array_merge($existing['e_number_customer_common_ary'], array_filter($item['e_number_customer_common_ary']))),
                        "e_number_customer_new_ary" => array_unique(array_merge($existing['e_number_customer_new_ary'], array_filter($item['e_number_customer_new_ary']))),
                        "e_settlement_contract_ary" => $existing['e_settlement_contract_ary'],
                        "e_commission_sale_settlement" => $existing['e_commission_sale_settlement'],
                    ];
                }
            }

            if ($province) {
                // Tạo key nhóm dựa trên province_id
                $groupKey = $item['province_id'];
                if (!array_key_exists($groupKey, $result['provinceData'])) {
                    $commissionSaleSettlement = $commissionSaleSettlementProvince
                        ->where('province_id', $item['province_id'])
                        ->first();
                    // Nếu chưa tồn tại, thêm mới vào grouped
                    $result['provinceData'][$groupKey] = [
                        "province_name" => $item['province_name'],
                        "province_id" => $item['province_id'],
                        "company_id" => $item['company_id'],
                        "created_by" => $item['created_by'],
                        "department_id" => $item['department_id'],
                        "e_number_contract_ary" => array_filter($item['e_number_contract_ary'] ?? []),
                        "e_number_wr_contract_ary" => array_filter($item['e_number_wr_contract_ary'] ?? []),
                        "e_commission_sale" => (float)$item['e_commission_sale'],
                        "e_revenue_contract" => (float)$item['e_revenue_contract'],
                        "e_wr_commission_sale" => (float)($item['e_wr_commission_sale'] ?? 0),
                        "e_wr_revenue_contract" => (float)($item['e_wr_revenue_contract'] ?? 0),
                        "e_number_customer_following_ary" => array_filter($item['e_number_customer_following_ary']),
                        "e_number_customer_common_ary" => array_filter($item['e_number_customer_common_ary']),
                        "e_number_customer_new_ary" => array_filter($item['e_number_customer_new_ary']),
                    ];
                    if($commissionSaleSettlement) {
                        $result['provinceData'][$groupKey]['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary);
                        $result['provinceData'][$groupKey]['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
                    } else {
                        $result['provinceData'][$groupKey]['e_settlement_contract_ary'] = [];
                        $result['provinceData'][$groupKey]['e_commission_sale_settlement'] = 0;
                    }
                } else {
                    // Nếu đã tồn tại, gộp dữ liệu
                    $existing = $result['provinceData'][$groupKey];
    
                    $result['provinceData'][$groupKey] = [
                        "province_name" => $existing['province_name'],
                        "province_id" => $existing['province_id'],
                        "company_id" => $existing['company_id'],
                        "created_by" => $existing['created_by'],
                        "department_id" => $existing['department_id'],
                        "e_number_contract_ary" => array_unique(array_merge($existing['e_number_contract_ary'], array_filter($item['e_number_contract_ary']))),
                        "e_commission_sale" => $existing['e_commission_sale'] + (float)$item['e_commission_sale'],
                        "e_revenue_contract" => $existing['e_revenue_contract'] + (float)$item['e_revenue_contract'],
                        "e_number_wr_contract_ary" => array_unique(array_merge($existing['e_number_wr_contract_ary'], array_filter($item['e_number_wr_contract_ary'] ?? []))),
                        "e_wr_commission_sale" => $existing['e_wr_commission_sale'] + (float)($item['e_wr_commission_sale'] ?? 0),
                        "e_wr_revenue_contract" => $existing['e_wr_revenue_contract'] + (float)($item['e_wr_revenue_contract'] ?? 0),
                        "e_number_customer_following_ary" => array_unique(array_merge($existing['e_number_customer_following_ary'], array_filter($item['e_number_customer_following_ary']))),
                        "e_number_customer_common_ary" => array_unique(array_merge($existing['e_number_customer_common_ary'], array_filter($item['e_number_customer_common_ary']))),
                        "e_number_customer_new_ary" => array_unique(array_merge($existing['e_number_customer_new_ary'], array_filter($item['e_number_customer_new_ary']))),
                        "e_settlement_contract_ary" => $existing['e_settlement_contract_ary'],
                        "e_commission_sale_settlement" => $existing['e_commission_sale_settlement'],
                    ];
                }
            }
        }
        return $result;
    }

    public static function getProcessSales($plans, $elements, $condition) {
        $mergedCollection = [];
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
                // tính tỉnh thành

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
                // Lấy tỉnh thành
                // Lấy Hợp đồng
                $mergedItem['e_number_contract_ary'] = $mergedItem['e_number_contract_ary'] ?? [];
                $mergedItem['e_number_wr_contract_ary'] = $mergedItem['e_number_wr_contract_ary'] ?? [];
                $mergedItem['e_number_contract'] =  count($mergedItem['e_number_contract_ary']) ?? 0;
                $mergedItem['e_number_wr_contract'] = count($mergedItem['e_number_wr_contract_ary']) ?? 0;
                // Lấy doanh số
                $mergedItem['e_commission_sale'] = $mergedItem['e_commission_sale'] ?? 0;
                $mergedItem['e_number_customer'] = $mergedItem['e_number_customer'] ?? 0;
                $mergedItem['e_revenue_contract'] = $mergedItem['e_revenue_contract'] ?? 0;
                $mergedItem['e_wr_commission_sale'] = $mergedItem['e_wr_commission_sale'] ?? 0;
                $mergedItem['e_wr_number_customer'] = $mergedItem['e_wr_number_customer'] ?? 0;
                $mergedItem['e_wr_revenue_contract'] = $mergedItem['e_wr_revenue_contract'] ?? 0;
                // Tổng cộng
                $mergedItem['e_total_contract_quantity'] = ($mergedItem['e_number_contract'] ?? 0) + ($mergedItem['e_number_wr_contract'] ?? 0);
                $mergedItem['e_total_commission_sale_value'] = ($mergedItem['e_commission_sale'] ?? 0) + ($mergedItem['e_wr_commission_sale'] ?? 0);
                $mergedItem['e_total_revenue_contract'] = ($mergedItem['e_revenue_contract'] ?? 0) + ($mergedItem['e_wr_revenue_contract'] ?? 0);

                // SL Khách hàng
                $mergedItem['e_number_customer_following'] = count($mergedItem['e_number_customer_following_ary']) ?? 0;
                $mergedItem['e_number_customer_common'] =  count($mergedItem['e_number_customer_common_ary']) ?? 0;
                $mergedItem['e_number_customer_new'] =  count($mergedItem['e_number_customer_new_ary']) ?? 0;
                $mergedItem['e_total_number_customer'] = $mergedItem['e_number_customer_following'] + $mergedItem['e_number_customer_common']  + $mergedItem['e_number_customer_new'];

                // % tỉnh
    
                // % hd hãng
                $per_order_quantity = ((int)$mergedItem['order_quantity']) ? ($mergedItem['e_number_contract'] / $mergedItem['order_quantity']) * 100 : 0;
                $mergedItem['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

                $per_order_quantity_value = ((int)$mergedItem['order_quantity_value']) ? ($mergedItem['e_revenue_contract'] / $mergedItem['order_quantity_value']) * 100 : 0;
                $mergedItem['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

                $per_standard_sale = ((int)$mergedItem['standard_sale']) ? ($mergedItem['e_commission_sale'] / $mergedItem['standard_sale']) * 100 : 0;
                $mergedItem['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

                // % hd dich vu
                $per_service_quantity = ((int)$mergedItem['service_quantity']) ? ($mergedItem['e_number_wr_contract'] / $mergedItem['service_quantity']) * 100 : 0;
                $mergedItem['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

                $per_service_quantity_value = ((int)$mergedItem['service_quantity_value']) ? ($mergedItem['e_wr_revenue_contract'] / $mergedItem['service_quantity_value']) * 100 : 0;
                $mergedItem['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

                $per_service_standard_sale = ((int)$mergedItem['service_standard_sale']) ? ($mergedItem['e_wr_commission_sale'] / $mergedItem['service_standard_sale']) * 100 : 0;
                $mergedItem['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

                // % khách hàng
                $per_number_customer_following = ((int)$mergedItem['number_customer_following']) ? ($mergedItem['e_number_customer_following'] / $mergedItem['number_customer_following']) * 100 : 0;
                $mergedItem['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);

                $per_number_customer_common = ((int)$mergedItem['number_customer_common']) ? ($mergedItem['e_number_customer_common'] / $mergedItem['number_customer_common']) * 100 : 0;
                $mergedItem['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);

                $per_number_customer_new = ((int)$mergedItem['number_customer_new']) ? ($mergedItem['e_number_customer_new'] / $mergedItem['number_customer_new']) * 100 : 0;
                $mergedItem['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);

                $per_total_number_customer = ((int)$mergedItem['total_number_customer']) ? ($mergedItem['e_total_number_customer'] / $mergedItem['total_number_customer']) * 100 : 0;
                $mergedItem['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);

                // tổng cộng
                $per_total_quantity = ((int)$mergedItem['total_quantity']) ? ($mergedItem['e_total_contract_quantity'] / $mergedItem['total_quantity']) * 100 : 0;
                $mergedItem['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

                $per_total_quantity_value = ((int)$mergedItem['total_quantity_value']) ? ($mergedItem['e_total_revenue_contract'] / $mergedItem['total_quantity_value']) * 100 : 0;
                $mergedItem['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

                $per_total_standard_sale = ((int)$mergedItem['total_standard_sale']) ? ($mergedItem['e_total_commission_sale_value'] / $mergedItem['total_standard_sale']) * 100 : 0;
                $mergedItem['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);
                
                $per_settlement_standard_value = ((int)$mergedItem['settlement_standard_value']) ? ($mergedItem['e_commission_sale_settlement'] / $mergedItem['settlement_standard_value']) * 100 : 0;
                $mergedItem['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);
            } else {
                $item['e_number_customer_following_ary'] = [];
                $item['e_number_customer_common_ary'] = [];
                $item['e_number_customer_new_ary'] = [];
                $item['e_number_wr_contract_ary'] = [];
                $item['e_settlement_contract_ary'] =[];
                $item['e_firm_settlement_contract_ary'] = [];
                $item['e_commission_sale_settlement'] = 0;

                $item['e_number_contract'] = 0;
                $item['e_commission_sale'] = 0;
                $item['e_number_customer'] = 0;
                $item['e_revenue_contract'] = 0;
                $item['e_number_wr_contract'] = 0;
                $item['e_wr_commission_sale'] = 0;
                $item['e_wr_number_customer'] = 0;
                $item['e_wr_revenue_contract'] = 0;

                $item['e_total_contract_quantity'] = 0;
                $item['e_total_commission_sale_value'] = 0;
                $item['e_total_number_customer'] = 0;
                $item['e_total_revenue_contract'] = 0;

                $item['e_number_customer_following'] =  0;
                $item['e_number_customer_common'] =  0;
                $item['e_number_customer_new'] =  0;

                // % hd hãng
                $per_order_quantity = ((int)$item['order_quantity']) ? ($item['e_number_contract'] /$item['order_quantity']) * 100 : 0;
                $item['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

                $per_order_quantity_value = ((int)$item['order_quantity_value']) ? ($item['e_revenue_contract'] /$item['order_quantity_value']) * 100 : 0;
                $item['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

                $per_standard_sale = ((int)$item['standard_sale']) ? ($item['e_commission_sale'] /$item['standard_sale']) * 100 : 0;
                $item['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

                // % hd dich vu
                $per_service_quantity = ((int)$item['service_quantity']) ? ($item['e_number_wr_contract'] /$item['service_quantity']) * 100 : 0;
                $item['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

                $per_service_quantity_value = ((int)$item['service_quantity_value']) ? ($item['e_wr_revenue_contract'] /$item['service_quantity_value']) * 100 : 0;
                $item['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

                $per_service_standard_sale = ((int)$item['service_standard_sale']) ? ($item['e_wr_commission_sale'] /$item['service_standard_sale']) * 100 : 0;
                $item['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

                // % khách hàng
                $per_number_customer_following = ((int)$item['number_customer_following']) ? ($item['e_number_customer_following'] / $item['number_customer_following']) * 100 : 0;
                $item['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);

                $per_number_customer_common = ((int)$item['number_customer_common']) ? ($item['e_number_customer_common'] / $item['number_customer_common']) * 100 : 0;
                $item['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);

                $per_number_customer_new = ((int)$item['number_customer_new']) ? ($item['e_number_customer_new'] / $item['number_customer_new']) * 100 : 0;
                $item['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);

                $per_total_number_customer = ((int)$item['total_number_customer']) ? ($item['e_total_number_customer'] / $item['total_number_customer']) * 100 : 0;
                $item['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);
                // tổng cộng
                $per_total_quantity = ((int)$item['total_quantity']) ? ($item['e_total_contract_quantity'] /$item['total_quantity']) * 100 : 0;
                $item['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

                $per_total_quantity_value = ((int)$item['total_quantity_value']) ? ($item['e_total_revenue_contract'] /$item['total_quantity_value']) * 100 : 0;
                $item['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

                $per_total_standard_sale = ((int)$item['total_standard_sale']) ? ($item['e_total_commission_sale_value'] /$item['total_standard_sale']) * 100 : 0;
                $item['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);

                $per_settlement_standard_value = ((int)$item['settlement_standard_value']) ? ($item['e_commission_sale_settlement'] /$item['settlement_standard_value']) * 100 : 0;
                $item['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);

                $mergedItem = $item;
            }
            $mergedCollection[] = $mergedItem;
        }

        // $filteredCollection = $elements->filter(function ($item) use ($plans, $condition) {
        //     $departmentId = $item[$condition];
        //     return !$plans->contains($condition, $departmentId);
        // });
        if (is_object($plans)) {
            $plansAry = $plans->toArray();
        } else {
            $plansAry = $plans;
        }

        $filteredCollection = array_filter($elements, function ($item) use ($plansAry, $condition) {
            $departmentId = $item[$condition];
            $planIds = array_column($plansAry, $condition);
            return !in_array($departmentId, $planIds);
        });

        foreach ($filteredCollection as $item) {
            if ($item) {
                $item['number_customer_common'] = 0;
                $item['number_customer_new'] = 0;
                $item['number_customer_following'] = 0;
                $item['total_number_customer'] = 0;
                $item['number_customer_following_ary'] = [];
                $item['number_customer_common_ary'] = [];
                $item['number_customer_new_ary'] = [];
                $item['order_quantity'] = 0;
                $item['order_quantity_value'] = 0;
                $item['standard_sale'] = 0;
                $item['settlement_standard_value'] = 0;
                $item['service_standard_sale'] = 0;
                $item['service_quantity'] = 0;
                $item['service_quantity_value'] = 0;
                $item['total_quantity'] = 0;
                $item['total_quantity_value'] = 0;
                $item['total_standard_sale'] = 0;
                // Lấy tỉnh thành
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
                $item['e_number_contract_ary'] = $item['e_number_contract_ary'] ?? [];
                $item['e_number_wr_contract_ary'] = $item['e_number_wr_contract_ary'] ?? [];
                $item['e_number_contract'] = count($item['e_number_contract_ary']) ?? 0;
                $item['e_number_wr_contract'] = count($item['e_number_wr_contract_ary']) ?? 0;
                // Lấy doanh số
                $item['e_commission_sale'] = $item['e_commission_sale'] ?? 0;
                $item['e_number_customer'] = $item['e_number_customer'] ?? 0;
                $item['e_revenue_contract'] = $item['e_revenue_contract'] ?? 0;
                $item['e_wr_commission_sale'] = $item['e_wr_commission_sale'] ?? 0;
                $item['e_wr_number_customer'] = $item['e_wr_number_customer'] ?? 0;
                $item['e_wr_revenue_contract'] = $item['e_wr_revenue_contract'] ?? 0;
                // Tổng cộng
                $item['e_total_contract_quantity'] = ($item['e_number_contract'] ?? 0) + ($item['e_number_wr_contract'] ?? 0);
                $item['e_total_commission_sale_value'] = ($item['e_commission_sale'] ?? 0) + ($item['e_wr_commission_sale'] ?? 0);
                $item['e_total_revenue_contract'] = ($item['e_revenue_contract'] ?? 0) + ($item['e_wr_revenue_contract'] ?? 0);

                // SL khách hàng
                $item['e_number_customer_following'] = count($item['e_number_customer_following_ary']) ?? 0;
                $item['e_number_customer_common'] =  count($item['e_number_customer_common_ary']) ?? 0;
                $item['e_number_customer_new'] =  count($item['e_number_customer_new_ary']) ?? 0;
                $item['e_total_number_customer'] = $item['e_number_customer_following'] + $item['e_number_customer_common']  + $item['e_number_customer_new'];

                // % hd hãng
                $per_order_quantity = ((int)$item['order_quantity']) ? ($item['e_number_contract'] / $item['order_quantity']) * 100 : 0;
                $item['per_order_quantity'] = $per_order_quantity == (int) $per_order_quantity ? sprintf('%d', $per_order_quantity) : sprintf('%.2f', $per_order_quantity);

                $per_order_quantity_value = ((int)$item['order_quantity_value']) ? ($item['e_revenue_contract'] / $item['order_quantity_value']) * 100 : 0;
                $item['per_order_quantity_value'] = $per_order_quantity_value == (int) $per_order_quantity_value ? sprintf('%d', $per_order_quantity_value) : sprintf('%.2f', $per_order_quantity_value);

                $per_standard_sale = ((int)$item['standard_sale']) ? ($item['e_commission_sale'] / $item['standard_sale']) * 100 : 0;
                $item['per_standard_sale'] = $per_standard_sale == (int) $per_standard_sale ? sprintf('%d', $per_standard_sale) : sprintf('%.2f', $per_standard_sale);

                // % hd dich vu
                $per_service_quantity = ((int)$item['service_quantity']) ? ($item['e_number_wr_contract'] / $item['service_quantity']) * 100 : 0;
                $item['per_service_quantity'] = $per_service_quantity == (int) $per_service_quantity ? sprintf('%d', $per_service_quantity) : sprintf('%.2f', $per_service_quantity);

                $per_service_quantity_value = ((int)$item['service_quantity_value']) ? ($item['e_wr_revenue_contract'] / $item['service_quantity_value']) * 100 : 0;
                $item['per_service_quantity_value'] = $per_service_quantity_value == (int) $per_service_quantity_value ? sprintf('%d', $per_service_quantity_value) : sprintf('%.2f', $per_service_quantity_value);

                $per_service_standard_sale = ((int)$item['service_standard_sale']) ? ($item['e_wr_commission_sale'] / $item['service_standard_sale']) * 100 : 0;
                $item['per_service_standard_sale'] = $per_service_standard_sale == (int) $per_service_standard_sale ? sprintf('%d', $per_service_standard_sale) : sprintf('%.2f', $per_service_standard_sale);

                // % khách hàng
                $per_number_customer_following = ((int)$item['number_customer_following']) ? ($item['e_number_customer_following'] / $item['number_customer_following']) * 100 : 0;
                $item['per_number_customer_following'] = $per_number_customer_following == (int) $per_number_customer_following ? sprintf('%d', $per_number_customer_following) : sprintf('%.2f', $per_number_customer_following);

                $per_number_customer_common = ((int)$item['number_customer_common']) ? ($item['e_number_customer_common'] / $item['number_customer_common']) * 100 : 0;
                $item['per_number_customer_common'] = $per_number_customer_common == (int) $per_number_customer_common ? sprintf('%d', $per_number_customer_common) : sprintf('%.2f', $per_number_customer_common);

                $per_number_customer_new = ((int)$item['number_customer_new']) ? ($item['e_number_customer_new'] / $item['number_customer_new']) * 100 : 0;
                $item['per_number_customer_new'] = $per_number_customer_new == (int) $per_number_customer_new ? sprintf('%d', $per_number_customer_new) : sprintf('%.2f', $per_number_customer_new);

                $per_total_number_customer = ((int)$item['total_number_customer']) ? ($item['e_total_number_customer'] / $item['total_number_customer']) * 100 : 0;
                $item['per_total_number_customer'] = $per_total_number_customer == (int) $per_total_number_customer ? sprintf('%d', $per_total_number_customer) : sprintf('%.2f', $per_total_number_customer);

                // tổng cộng
                $per_total_quantity = ((int)$item['total_quantity']) ? ($item['e_total_contract_quantity'] / $item['total_quantity']) * 100 : 0;
                $item['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

                $per_total_quantity_value = ((int)$item['total_quantity_value']) ? ($item['e_total_revenue_contract'] / $item['total_quantity_value']) * 100 : 0;
                $item['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

                $per_total_standard_sale = ((int)$item['total_standard_sale']) ? ($item['e_total_commission_sale_value'] / $item['total_standard_sale']) * 100 : 0;
                $item['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);

                $per_settlement_standard_value = ((int)$item['settlement_standard_value']) ? ($item['e_commission_sale_settlement'] / $item['settlement_standard_value']) * 100 : 0;
                $item['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);

                $mergedItem = $item;
                // Add the merged item to the merged collection
                $mergedCollection[] = $mergedItem;
            }
        }
        return $mergedCollection;
    }
}
