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
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PlanImplementSaleReportByGroupCustomer {

    public static function getPlanDepartmentReportSearchData($request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo bộ phận'),
        ];

        // kế hoạch nhóm theo nhóm khách hàng
        $salesPlanGroupCustomer = self::getMarketPlanGroupCustomer($request, $permissions);

        // kế hoạch nhóm theo phòng ban
        $salesPlanDepartment = self::getMarketPlanDepartment($request, $permissions);

        // kế hoạch nhóm theo nhân viên
        $salesPlanEmpl = self::getMarketPlanEmployee($request, $permissions);

        // kế hoạch nhóm theo khách hàng
        $salesPlanCustomer = self::getMarketPlanCustomer($request, $permissions);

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

        //$queryRevenueContract = GetDataForPlanImplementSaleService_::getRevenueContract();
        $queryRevenueContract = GetDataForPlanImplementSaleService::getRevenueContract($accountDetailsWrContractV2);
        $customer = collect();
        self::getMarketEmplementCustomer($customer, $request, $permissions, $queryRevenueContract, $accountDetailsFirmContract, $accountDetailsWrContract);
        // lấy doanh số tiêu chuẩn quyết toán theo nhóm khách
        $commissionSaleSettlementGroupCustomer = GetDataForPlanImplementSaleService::getCommissionSaleSettlementGroupCustomer($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions);
        // lấy doanh số tiêu chuẩn quyết toán theo phòng ban và nhóm khách
        $commissionSaleSettlementDepartment = GetDataForPlanImplementSaleService::getCommissionSaleSettlementByDepartmentGroupCustomer($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions);
        // lấy doanh số tiêu chuẩn quyết toán theo nhân viên
        $commissionSaleSettlementEmployee = GetDataForPlanImplementSaleService::getCommissionSaleSettlementByEmployeeGroupCustomer($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions);
        // lấy doanh số tiêu chuẩn quyết toán theo khách hàng
        $commissionSaleSettlementCustomer = GetDataForPlanImplementSaleService::getCommissionSaleSettlementEmployeeGroupCustomer($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions);

        $result = self::getDataFollowGroup($customer, $commissionSaleSettlementGroupCustomer, $commissionSaleSettlementCustomer, $commissionSaleSettlementDepartment, $commissionSaleSettlementEmployee, true, true, true);
        $groupData = array_values($result['groupData']);
        $employeeData =  array_values($result['employeeData']);
        $departmentData =  array_values($result['departmentData']);
        $datas = static::getProcessSales($salesPlanGroupCustomer, $groupData, 'customer_group_id');
        $datas = array_map(function ($gr) use ($employeeData, $departmentData, $customer, $salesPlanCustomer, $salesPlanDepartment, $salesPlanEmpl) {
            $department_arys = $salesPlanDepartment->toArray();
            // Lọc theo customer_group_id và customer_id
            $el_plan = array_filter($department_arys, function ($item) use ($gr) {
                return $item['customer_group_id'] === $gr['customer_group_id'];
            });
            $el_plan = array_values($el_plan);
            $el_elmt = array_filter($departmentData, function ($item) use ($gr) {
                return $item['customer_group_id'] === $gr['customer_group_id'];
            });
            $el_elmt = array_values($el_elmt);
    
            $department_after_ary = static::getProcessSales($el_plan, $el_elmt, 'department_id');
            $gr['department'] = $department_after_ary;
            // Tiến hành xử lý với mảng 'employee'
            $gr['department'] = array_map(function ($emp) use ($salesPlanCustomer, $salesPlanEmpl, $employeeData, $customer) {
                $employee_arys = $salesPlanEmpl->toArray();
        
                // Lọc theo customer_group_id và emplpyee
                $el_plan = array_filter($employee_arys, function ($item) use ($emp) {
                    return $item['customer_group_id'] === $emp['customer_group_id'] && $item['department_id'] === $emp['department_id'];
                });
                $el_plan = array_values($el_plan);
                $el_elmt = array_filter($employeeData, function ($item) use ($emp) {
                    return $item['customer_group_id'] === $emp['customer_group_id'] && $item['department_id'] === $emp['department_id'];
                });
                $el_elmt = array_values($el_elmt);
        
                $employee_after_ary = static::getProcessSales($el_plan, $el_elmt, 'created_by');
                $emp['employee'] = $employee_after_ary;
        
                // Tiến hành xử lý với mảng 'department'
                $emp['employee'] = array_map(function ($cus) use ($salesPlanCustomer, $customer) {
                    $customer_arys = $salesPlanCustomer->toArray();
                    $customer = $customer->toArray();
        
                    // Lọc theo customer_group_id, customer_id và department_id
                    $el_plan = array_filter($customer_arys, function ($item) use ($cus) {
                        return $item['customer_group_id'] === $cus['customer_group_id'] &&
                            $item['created_by'] === $cus['created_by'] &&
                            $item['department_id'] === $cus['department_id'];
                    });
                    $el_plan = array_values($el_plan);
                    $el_elmt = array_filter($customer, function ($item) use ($cus) {
                        return $item['customer_group_id'] === $cus['customer_group_id'] &&
                            $item['created_by'] === $cus['created_by'] &&
                            $item['department_id'] === $cus['department_id'];
                    });
                    $el_elmt = array_values($el_elmt);
        
                    $cus_after_ary = static::getProcessSales($el_plan, $el_elmt, 'customer_id');
                    $cus['customer'] = $cus_after_ary;
        
                    return $cus;
                }, $emp['employee']);
        
                return $emp;
            }, $gr['department']);
        
            return $gr;
        }, $datas);
        return $datas;
    }

    public static function getPlanDepartmentEmployeeReportSearchData($request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo bộ phận'),
        ];

        // kế hoạch nhóm theo nhóm khách hàng
        $salesPlanGroupCustomer = self::getMarketPlanGroupCustomer($request, $permissions);

        // kế hoạch nhóm theo nhân viên
        $salesPlanEmpl = self::getMarketPlanEmployee($request, $permissions);

        // kế hoạch nhóm theo khách hàng
        $salesPlanCustomer = self::getMarketPlanCustomer($request, $permissions);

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

        //$queryRevenueContract = GetDataForPlanImplementSaleService_::getRevenueContract();
        $queryRevenueContract = GetDataForPlanImplementSaleService::getRevenueContract($accountDetailsWrContractV2);
        $customer = collect();
        self::getMarketEmplementCustomer($customer, $request, $permissions, $queryRevenueContract, $accountDetailsFirmContract, $accountDetailsWrContract);
        // lấy doanh số tiêu chuẩn quyết toán theo nhóm khách
        $commissionSaleSettlementGroupCustomer = GetDataForPlanImplementSaleService::getCommissionSaleSettlementGroupCustomer($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions);
        // lấy doanh số tiêu chuẩn quyết toán theo phòng ban và nhóm khách
        $commissionSaleSettlementDepartment = GetDataForPlanImplementSaleService::getCommissionSaleSettlementByDepartmentGroupCustomer($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions);
        // lấy doanh số tiêu chuẩn quyết toán theo nhân viên
        $commissionSaleSettlementEmployee = GetDataForPlanImplementSaleService::getCommissionSaleSettlementByEmployeeGroupCustomer($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions);
        // lấy doanh số tiêu chuẩn quyết toán theo khách hàng
        $commissionSaleSettlementCustomer = GetDataForPlanImplementSaleService::getCommissionSaleSettlementEmployeeGroupCustomer($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions);

        $result = self::getDataFollowGroup($customer, $commissionSaleSettlementGroupCustomer, $commissionSaleSettlementCustomer, $commissionSaleSettlementDepartment, $commissionSaleSettlementEmployee, true, '', true);
        $groupData = array_values($result['groupData']);
        $employeeData =  array_values($result['employeeData']);
        $datas = static::getProcessSales($salesPlanGroupCustomer, $groupData, 'customer_group_id');
        $datas = array_map(function ($gr) use ($employeeData, $customer, $salesPlanCustomer, $salesPlanEmpl) {
            $employee_arys = $salesPlanEmpl->toArray();
            // Lọc theo customer_group_id và emplpyee
            $el_plan = array_filter($employee_arys, function ($item) use ($gr) {
                return $item['customer_group_id'] === $gr['customer_group_id'];
            });
            $el_plan = array_values($el_plan);
            $el_elmt = array_filter($employeeData, function ($item) use ($gr) {
                return $item['customer_group_id'] === $gr['customer_group_id'];
            });
            $el_elmt = array_values($el_elmt);
    
            $employee_after_ary = static::getProcessSales($el_plan, $el_elmt, 'created_by');
            $gr['employee'] = $employee_after_ary;
            // Tiến hành xử lý với mảng 'employee'
            $gr['employee'] = array_map(function ($cus) use ($salesPlanCustomer, $customer) {
                $customer_arys = $salesPlanCustomer->toArray();
                $customer = $customer->toArray();
                // Lọc theo customer_group_id, customer_id và department_id
                $el_plan = array_filter($customer_arys, function ($item) use ($cus) {
                    return $item['customer_group_id'] === $cus['customer_group_id'] &&
                        $item['created_by'] === $cus['created_by'];
                });
                $el_plan = array_values($el_plan);
                $el_elmt = array_filter($customer, function ($item) use ($cus) {
                    return $item['customer_group_id'] === $cus['customer_group_id'] &&
                        $item['created_by'] === $cus['created_by'];
                });
                $el_elmt = array_values($el_elmt);
    
                $cus_after_ary = static::getProcessSales($el_plan, $el_elmt, 'customer_id');
                $cus['customer'] = $cus_after_ary;
    
                return $cus;
            }, $gr['employee']);   

            return $gr;
        }, $datas);
        return $datas;
    }

    public static function getPlanEmployeeReportSearchData($request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo bộ phận'),
        ];

        // kế hoạch nhóm theo nhóm khách hàng
        $salesPlanGroupCustomer = self::getMarketPlanGroupCustomer($request, $permissions);

        // kế hoạch nhóm theo khách hàng
        $salesPlanCustomer = self::getMarketPlanCustomer($request, $permissions);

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

        //$queryRevenueContract = GetDataForPlanImplementSaleService_::getRevenueContract();
        $queryRevenueContract = GetDataForPlanImplementSaleService::getRevenueContract($accountDetailsWrContractV2);
        $customer = collect();
        self::getMarketEmplementCustomer($customer, $request, $permissions, $queryRevenueContract, $accountDetailsFirmContract, $accountDetailsWrContract);
        // lấy doanh số tiêu chuẩn quyết toán theo nhóm khách
        $commissionSaleSettlementGroupCustomer = GetDataForPlanImplementSaleService::getCommissionSaleSettlementGroupCustomer($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions);
        // lấy doanh số tiêu chuẩn quyết toán theo phòng ban và nhóm khách
        $commissionSaleSettlementDepartment = GetDataForPlanImplementSaleService::getCommissionSaleSettlementByDepartmentGroupCustomer($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions);
        // lấy doanh số tiêu chuẩn quyết toán theo nhân viên
        $commissionSaleSettlementEmployee = GetDataForPlanImplementSaleService::getCommissionSaleSettlementByEmployeeGroupCustomer($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions);
        // lấy doanh số tiêu chuẩn quyết toán theo khách hàng
        $commissionSaleSettlementCustomer = GetDataForPlanImplementSaleService::getCommissionSaleSettlementEmployeeGroupCustomer($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions);

        $result = self::getDataFollowGroup($customer, $commissionSaleSettlementGroupCustomer, $commissionSaleSettlementCustomer, $commissionSaleSettlementDepartment, $commissionSaleSettlementEmployee, true, '', '');
        $groupData = array_values($result['groupData']);
        $datas = static::getProcessSales($salesPlanGroupCustomer, $groupData, 'customer_group_id');
        $datas = array_map(function ($gr) use ($customer, $salesPlanCustomer) {
            $customer_arys = $salesPlanCustomer->toArray();
            $customer = $customer->toArray();
            // Lọc theo customer_group_id, customer_id và department_id
            $el_plan = array_filter($customer_arys, function ($item) use ($gr) {
                return $item['customer_group_id'] === $gr['customer_group_id'];
            });
            $el_plan = array_values($el_plan);
            $el_elmt = array_filter($customer, function ($item) use ($gr) {
                return $item['customer_group_id'] === $gr['customer_group_id'];
            });
            $el_elmt = array_values($el_elmt);

            $cus_after_ary = static::getProcessSales($el_plan, $el_elmt, 'customer_id');
            $gr['customer'] = $cus_after_ary;
            return $gr;
        }, $datas);
        return $datas;
    }

    public static function mapEmplement($result, $company) {
        if ($company->count() > 0) {
            $co = $company->first();
            $result['e_number_contract_ary'] = $co['e_number_contract_ary'] ?? [];
            $result['e_number_wr_contract_ary'] = $co['e_number_wr_contract_ary'] ?? [];
//           $result['e_settlement_contract_ary'] = $co['e_settlement_contract_ary'] ?? [];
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
            $result['e_total_number_customer'] = ($co['e_number_customer'] ?? 0) + ($co['e_wr_number_customer'] ?? 0);
            $result['e_total_revenue_contract'] = ($co['e_revenue_contract'] ?? 0) + ($co['e_wr_revenue_contract'] ?? 0);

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

            // tổng cộng
            $per_total_quantity = ((int)$result['total_quantity']) ? ($result['e_total_contract_quantity'] / $result['total_quantity']) * 100 : 0;
            $result['per_total_quantity'] = $per_total_quantity == (int) $per_total_quantity ? sprintf('%d', $per_total_quantity) : sprintf('%.2f', $per_total_quantity);

            $per_total_quantity_value = ((int)$result['total_quantity_value']) ? ($result['e_total_revenue_contract'] / $result['total_quantity_value']) * 100 : 0;
            $result['per_total_quantity_value'] = $per_total_quantity_value == (int) $per_total_quantity_value ? sprintf('%d', $per_total_quantity_value) : sprintf('%.2f', $per_total_quantity_value);

            $per_total_standard_sale = ((int)$result['total_standard_sale']) ? ($result['e_total_commission_sale_value'] / $result['total_standard_sale']) * 100 : 0;
            $result['per_total_standard_sale'] = $per_total_standard_sale == (int) $per_total_standard_sale ? sprintf('%d', $per_total_standard_sale) : sprintf('%.2f', $per_total_standard_sale);

            $per_settlement_standard_value = ((int)$result['settlement_standard_value']) ? ($result['e_commission_sale_settlement'] / $result['settlement_standard_value']) * 100 : 0;
            $result['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);
        } else {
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

    public static function getMarketEmplementGroupCustomer(&$group, $request, $permissions, $queryRevenueContract, $accountDetailsFirmContract, $accountDetailsWrContract) {
        // hợp đồng hãng thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($addition_annex, $annex) = GetDataForPlanImplementSaleService_::getAnnexDataForFirmContract();
        $contractableIds = array_unique($accountDetailsFirmContract);
        $contractableIdsList = implode(',', $contractableIds);

        $firm_contracts = FirmContract::query()
            ->fromSub(function ($q) use ($request, $annex, $addition_annex, $contractableIdsList) {
                $q->select(['fc.id', 'fc.customer_id', 'fs.commission_sale','cus.customer_group_id', 'cus.name as customer_group_name',
                    DB::raw('fs.commission_sale as revenue_standard'),
                    DB::raw('(fctp.revenue_contract +  COALESCE(fcc.revenue_contract, 0) +
                    (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) -
                    fs.redundancy_cost + COALESCE(annex.revenue_contract, 0)
                     + COALESCE(addition_annex.revenue_contract, 0)) as revenue_contract'),
                ])
                    ->from('firm_contracts as fc')
                    ->join('firm_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
                    ->joinSub(function ($q) {
                        $q->select(['fctp.firm_contract_id',
                            DB::raw('SUM(fctp.root_quantity * fctp.price) as revenue_contract'),
                            DB::raw('SUM(fctp.root_quantity * fctp.standard_price) as revenue_standard'),                        ])
                            ->from('firm_contract_tab_products as fctp')
                            ->groupBy('fctp.firm_contract_id');
                    }, 'fctp', function ($join) {
                        $join->on('fc.id', '=', 'fctp.firm_contract_id');
                    })
                    ->joinSub(function ($q) {
                        $q->select('c.id', 'cg.name', 'cg.id as customer_group_id')
                            ->from('customers as c')
                            ->join('customer_has_groups as chg', 'c.id', 'chg.customer_id')
                            ->join('customer_groups as cg', 'chg.customer_group_id', '=', 'cg.id');
                    }, 'cus', 'cus.id', '=', 'fc.customer_id')
                    ->leftJoinSub(function ($q) {
                        $q->select(['fcc.firm_contract_id',
                            DB::raw('SUM(fcc.price) as revenue_contract'),
                            DB::raw('SUM(fcc.standard_price) as revenue_standard')
                        ])
                            ->from('firm_contract_costs as fcc')
                            ->where('fcc.revenue_calculation', 1)
                            ->groupBy('fcc.firm_contract_id');
                    }, 'fcc', function ($join) {
                        $join->on('fc.id', '=', 'fcc.firm_contract_id');
                    })
                    ->leftJoinSub($annex, 'annex', function ($join) {
                        $join->on('fc.id', '=', 'annex.parent_contract_id');
                    })
                    ->leftJoinSub($addition_annex, 'addition_annex', function ($join) {
                        $join->on('fc.id', '=', 'addition_annex.parent_contract_id');
                    })
                    ->where('fs.status', 2)
                    ->whereIn('fc.status', [FirmContract::CO_HIEU_LUC, FirmContract::DANG_QUYET_TOAN, FirmContract::DA_QUYET_TOAN]);
                    if (!empty($contractableIdsList)) {
                        $q->join('temp_firm_contract_ids as tci', 'fc.id', '=', 'tci.id');
                        //$q->whereRaw("fc.id IN ($contractableIdsList)");
                    } else {
                        $q->whereNull('fc.id');
                    }

                    if ($request->customer_group_id) {
                        $q->whereIn('cus.customer_group_id', $request->customer_group_id);
                    }

                    if ($request->employee_id) {
                        $q->where('fc.created_by', $request->employee_id);
                    }

            }, 'fc', function ($join) {
                $join->on('sub.contractable_id', '=', 'fc.id');
            })
            ->select([
                    'fc.customer_group_id',
                    'fc.customer_group_name',
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_contract_ary'),
                    DB::raw('COUNT(*) as e_number_contract'),
                    DB::raw('SUM(fc.revenue_standard) as e_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_revenue_contract'),
                ]
            )->groupBy('fc.customer_group_id')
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
            $item['e_number_contract'] = count($e_number_contract_ary);

            $item['e_number_wr_contract_ary'] = [];

            $group->push(collect($item));
        }
        // hợp đồng dich vu thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($annex, $addition_annex) = GetDataForPlanImplementSaleService_::getAnnexDataForWrContract($queryRevenueContract);
        $contractableIds = $accountDetailsWrContract;
        $contractableIdsList = implode(',', $contractableIds);

        $wr_contracts = WrServiceContract::query()
            ->fromSub(function ($q) use ($request, $annex, $addition_annex, $queryRevenueContract, $contractableIdsList)  {
                $q->select(['fc.id', 'fc.customer_id', 'fs.commission_sale', 'cus.customer_group_id', 'cus.name as customer_group_name',
                    DB::raw('( (d.revenue_standard + (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) - fs.contingency_expense) + COALESCE(addition_annex.revenue_standard, 0) - COALESCE(annex.revenue_standard, 0)) as revenue_standard'),
                    DB::raw('(d.revenue_contract  + (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) - fs.contingency_expense) + COALESCE(addition_annex.revenue_contract, 0) + COALESCE(addition_annex.revenue_contract, 0) as revenue_contract'),
                ])
                    ->from('wr_service_contracts as fc')
                    ->join('wr_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
                    ->joinSub(function ($q) {
                        $q->select('c.id', 'cg.name', 'cg.id as customer_group_id')
                            ->from('customers as c')
                            ->join('customer_has_groups as chg', 'c.id', 'chg.customer_id')
                            ->join('customer_groups as cg', 'chg.customer_group_id', '=', 'cg.id');
                    }, 'cus', 'cus.id', '=', 'fc.customer_id')
                    ->leftJoinSub($queryRevenueContract, 'd', function ($join) {
                        $join->on('fc.id', '=', 'd.wr_contract_id');
                    })
                    ->leftJoinSub($annex, 'annex', function ($join) {
                        $join->on('fc.id', '=', 'annex.parent_id');
                    })
                    ->leftJoinSub($addition_annex, 'addition_annex', function ($join) {
                        $join->on('fc.id', '=', 'addition_annex.parent_id');
                    })
                    ->where('fs.status', 2)
                    ->whereIn('fc.status', [WrServiceContract::CO_HIEU_LUC, WrServiceContract::DANG_QUYET_TOAN, WrServiceContract::DA_QUYET_TOAN]);

                    if (!empty($contractableIdsList)) {
                        $q->join('temp_wr_contract_ids as wtci', 'fc.id', '=', 'wtci.id');
                        //$q->whereRaw("fc.id IN ($contractableIdsList)");
                    } else {
                        $q->whereNull('fc.id');
                    }

                    if($request->employee_id) {
                        $q->where('fc.created_by', $request->employee_id);
                    }
                    if ($request->customer_group_id) {
                        $q->whereIn('cus.customer_group_id', $request->customer_group_id);
                    }

            }, 'fc', function ($join) {
                $join->on('sub.contractable_id', '=', 'fc.id');
            })
            ->select([
                    'fc.customer_group_id',
                    'fc.customer_group_name',
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_wr_contract_ary'),
                    DB::raw('COUNT(fc.id) as e_number_wr_contract'),
                    DB::raw('COUNT(DISTINCT fc.customer_id) AS e_wr_number_customer'),
                    DB::raw('SUM(fc.revenue_standard) as e_wr_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_wr_revenue_contract'),
                ]
            )->groupBy('fc.customer_group_id')
            ->get();

        foreach ($wr_contracts as $item) {
            self::pushDatasCompany($group, $item);
        }
    }

    public static function getMarketEmplementDepartment(&$department, $request, $permissions, $queryRevenueContract, $accountDetailsFirmContract, $accountDetailsWrContract) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        // hợp đồng hãng thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($addition_annex, $annex) = GetDataForPlanImplementSaleService_::getAnnexDataForFirmContract();
        $contractableIds = array_unique($accountDetailsFirmContract);
        $contractableIdsList = implode(',', $contractableIds);

        $firm_contracts = FirmContract::query()
            ->fromSub(function ($q) use ($request, $annex, $addition_annex, $contractableIdsList) {
                $q->select(['fc.id', 'fc.customer_id', 'fs.commission_sale','cus.customer_group_id', 'departments.name', 'fc.department_id',
                    DB::raw('fs.commission_sale as revenue_standard'),
                    DB::raw('(fctp.revenue_contract +  COALESCE(fcc.revenue_contract, 0) +
                    (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) -
                    fs.redundancy_cost + COALESCE(annex.revenue_contract, 0)
                     + COALESCE(addition_annex.revenue_contract, 0)) as revenue_contract'),
                ])
                    ->from('firm_contracts as fc')
                    ->join('departments', 'departments.id', '=', 'fc.department_id')
                    ->join('firm_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
                    ->joinSub(function ($q) {
                        $q->select('c.id', 'cg.name', 'cg.id as customer_group_id')
                            ->from('customers as c')
                            ->join('customer_has_groups as chg', 'c.id', 'chg.customer_id')
                            ->join('customer_groups as cg', 'chg.customer_group_id', '=', 'cg.id');
                    }, 'cus', 'cus.id', '=', 'fc.customer_id')
                    ->joinSub(function ($q) {
                        $q->select(['fctp.firm_contract_id',
                            DB::raw('SUM(fctp.root_quantity * fctp.price) as revenue_contract'),
                            DB::raw('SUM(fctp.root_quantity * fctp.standard_price) as revenue_standard'),
                        ])
                            ->from('firm_contract_tab_products as fctp')
                            ->groupBy('fctp.firm_contract_id');
                    }, 'fctp', function ($join) {
                        $join->on('fc.id', '=', 'fctp.firm_contract_id');
                    })
                    ->leftJoinSub(function ($q) {
                        $q->select(['fcc.firm_contract_id',
                            DB::raw('SUM(fcc.price) as revenue_contract'),
                            DB::raw('SUM(fcc.standard_price) as revenue_standard')
                        ])
                            ->from('firm_contract_costs as fcc')
                            ->where('fcc.revenue_calculation', 1)
                            ->groupBy('fcc.firm_contract_id');
                    }, 'fcc', function ($join) {
                        $join->on('fc.id', '=', 'fcc.firm_contract_id');
                    })
                    ->leftJoinSub($annex, 'annex', function ($join) {
                        $join->on('fc.id', '=', 'annex.parent_contract_id');
                    })
                    ->leftJoinSub($addition_annex, 'addition_annex', function ($join) {
                        $join->on('fc.id', '=', 'addition_annex.parent_contract_id');
                    })
                    ->where('fs.status', 2)
                    ->whereIn('fc.status', [FirmContract::CO_HIEU_LUC, FirmContract::DANG_QUYET_TOAN, FirmContract::DA_QUYET_TOAN]);

                if (!empty($contractableIdsList)) {
                    //$q->whereRaw("fc.id IN ($contractableIdsList)");
                    $q->join('temp_firm_contract_ids as tci', 'fc.id', '=', 'tci.id');
                } else {
                    $q->whereNull('fc.id');
                }

                if($request->employee_id) {
                    $q->where('fc.created_by', $request->employee_id);
                }
                if ($request->customer_group_id) {
                    $q->whereIn('cus.customer_group_id', $request->customer_group_id);
                }

            }, 'fc', function ($join) {
                $join->on('sub.contractable_id', '=', 'fc.id');
            })
            ->leftJoin('firm_settlement_contract_detail as fscd', function($join) {
                $join->on('fscd.contractable_id', '=', 'fc.id')
                    ->where('fscd.type', 2);
            })

            ->groupBy('fc.department_id', 'fc.customer_group_id')
            ->select([
                    'fc.department_id',
                    'fc.customer_group_id',
                    'fc.name',
//                    DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary'),
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_contract_ary'),
                    DB::raw('COUNT(fc.id) as e_number_contract'),
//                    DB::raw("SUM(COALESCE(fscd.commission_sale, 0)) as e_commission_sale_settlement"),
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
            $item['e_number_contract'] = count($item['e_number_contract_ary']);

            $item['e_number_wr_contract_ary'] = [];
            $department->push(collect($item));
        }


        // hợp đồng dich vu thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($annex, $addition_annex) = GetDataForPlanImplementSaleService_::getAnnexDataForWrContract($queryRevenueContract);
        $contractableIds = $accountDetailsWrContract;
        $contractableIdsList = implode(',', $contractableIds);

        $wr_contracts = WrServiceContract::query()
            ->fromSub(function ($q) use ($request, $annex, $addition_annex, $queryRevenueContract, $contractableIdsList) {
                $q->select(['fc.id', 'fc.customer_id', 'fs.commission_sale', 'fc.department_id', 'cus.customer_group_id', 'departments.name',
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
                    ->joinSub(function ($q) {
                        $q->select('c.id', 'cg.name', 'cg.id as customer_group_id')
                            ->from('customers as c')
                            ->join('customer_has_groups as chg', 'c.id', 'chg.customer_id')
                            ->join('customer_groups as cg', 'chg.customer_group_id', '=', 'cg.id');
                    }, 'cus', 'cus.id', '=', 'fc.customer_id')
                    ->where('fs.status', 2)
                    ->whereIn('fc.status', [WrServiceContract::CO_HIEU_LUC, WrServiceContract::DANG_QUYET_TOAN, WrServiceContract::DA_QUYET_TOAN]);

                    if (!empty($contractableIdsList)) {
                        $q->join('temp_wr_contract_ids as wtci', 'fc.id', '=', 'wtci.id');
                        //$q->whereRaw("fc.id IN ($contractableIdsList)");
                    } else {
                        $q->whereNull('fc.id');
                    }

                    if ($request->customer_group_id) {
                        $q->whereIn('cus.customer_group_id', $request->customer_group_id);
                    }

                    if($request->employee_id) {
                        $q->where('fc.created_by', $request->employee_id);
                    }

            }, 'fc', function ($join) {
                $join->on('sub.contractable_id', '=', 'fc.id');
            })
            ->groupBy('fc.department_id', 'fc.customer_group_id')
            ->select([
                    'fc.department_id',
                    'fc.name',
                    'fc.customer_group_id',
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
    }

    public static function getMarketEmplementEmployee(&$employee, $request, $permissions, $queryRevenueContract, $accountDetailsFirmContract, $accountDetailsWrContract) {
        // hợp đồng hãng thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($addition_annex, $annex) = GetDataForPlanImplementSaleService_::getAnnexDataForFirmContract();
        $contractableIds = array_unique($accountDetailsFirmContract);
        $contractableIdsList = implode(',', $contractableIds);

        $firm_contracts = FirmContract::query()
            ->fromSub(function ($q) use ($request, $annex, $addition_annex, $contractableIdsList) {
                $q->select(['fc.id', 'fc.customer_id', 'fs.commission_sale', 'fc.department_id', 'fc.created_by', 'ef.fullname', 'cus.customer_group_id',
                    DB::raw('fs.commission_sale as revenue_standard'),
                    DB::raw('(fctp.revenue_contract +  COALESCE(fcc.revenue_contract, 0) +
                    (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) -
                    fs.redundancy_cost + COALESCE(annex.revenue_contract, 0)
                     + COALESCE(addition_annex.revenue_contract, 0)) as revenue_contract'),
                ])
                    ->from('firm_contracts as fc')
                    ->leftJoin('employees as e', 'e.id', '=', 'fc.created_by')
                    ->leftJoin('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
                    ->join('firm_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
                    ->joinSub(function ($q) {
                        $q->select('c.id', 'cg.name', 'cg.id as customer_group_id')
                            ->from('customers as c')
                            ->join('customer_has_groups as chg', 'c.id', 'chg.customer_id')
                            ->join('customer_groups as cg', 'chg.customer_group_id', '=', 'cg.id');
                    }, 'cus', 'cus.id', '=', 'fc.customer_id')
                    ->joinSub(function ($q) {
                        $q->select(['fctp.firm_contract_id',
                            DB::raw('SUM(fctp.root_quantity * fctp.price) as revenue_contract'),
                            DB::raw('SUM(fctp.root_quantity * fctp.standard_price) as revenue_standard'),
                        ])
                            ->from('firm_contract_tab_products as fctp')
                            ->groupBy('fctp.firm_contract_id');
                    }, 'fctp', function ($join) {
                        $join->on('fc.id', '=', 'fctp.firm_contract_id');
                    })
                    ->leftJoinSub(function ($q) {
                        $q->select(['fcc.firm_contract_id',
                            DB::raw('SUM(fcc.price) as revenue_contract'),
                            DB::raw('SUM(fcc.standard_price) as revenue_standard')
                        ])
                            ->from('firm_contract_costs as fcc')
                            ->where('fcc.revenue_calculation', 1)
                            ->groupBy('fcc.firm_contract_id');
                    }, 'fcc', function ($join) {
                        $join->on('fc.id', '=', 'fcc.firm_contract_id');
                    })
                    ->leftJoinSub($annex, 'annex', function ($join) {
                        $join->on('fc.id', '=', 'annex.parent_contract_id');
                    })
                    ->leftJoinSub($addition_annex, 'addition_annex', function ($join) {
                        $join->on('fc.id', '=', 'addition_annex.parent_contract_id');
                    })
                    ->where('fs.status', 2)
                    ->whereIn('fc.status', [FirmContract::CO_HIEU_LUC, FirmContract::DANG_QUYET_TOAN, FirmContract::DA_QUYET_TOAN]);

                    if (!empty($contractableIdsList)) {
                        //$q->whereRaw("fc.id IN ($contractableIdsList)");
                        $q->join('temp_firm_contract_ids as tci', 'fc.id', '=', 'tci.id');
                    } else {
                        $q->whereNull('fc.id');
                    }

                    if ($request->customer_group_id) {
                        $q->whereIn('cus.customer_group_id', $request->customer_group_id);
                    }

                    if($request->employee_id) {
                        $q->where('fc.created_by', $request->employee_id);
                    }
            }, 'fc', function ($join) {
                $join->on('sub.contractable_id', '=', 'fc.id');
            })
            ->leftJoin('firm_settlement_contract_detail as fscd', function($join) {
                $join->on('fscd.contractable_id', '=', 'fc.id')
                    ->where('fscd.type', 2);
            })
            ->groupBy('fc.created_by', 'fc.department_id', 'fc.customer_group_id')
            ->select([
                    'fc.department_id',
                    'fc.created_by',
                    'fc.customer_group_id',
                    'fc.fullname',
//                    DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary'),
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_contract_ary'),
                    DB::raw('COUNT(fc.id) as e_number_contract'),
//                    DB::raw("SUM(COALESCE(fscd.commission_sale, 0)) as e_commission_sale_settlement"),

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
            $item['e_number_contract'] = count($item['e_number_contract_ary']);

            $item['e_number_wr_contract_ary'] = [];
            $employee->push(collect($item));
        }

        // hợp đồng dich vu thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($annex, $addition_annex) = GetDataForPlanImplementSaleService_::getAnnexDataForWrContract($queryRevenueContract);
        $contractableIds = $accountDetailsWrContract;
        $contractableIdsList = implode(',', $contractableIds);

        $wr_contracts = WrServiceContract::query()
            ->fromSub(function ($q) use ($request, $annex, $addition_annex, $queryRevenueContract) {
                $q->select(['fc.id', 'fc.customer_id', 'fs.commission_sale', 'fc.department_id', 'fc.created_by', 'cus.customer_group_id', 'ef.fullname',
                    DB::raw('( (d.revenue_standard + (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) - fs.contingency_expense) + COALESCE(addition_annex.revenue_standard, 0) - COALESCE(annex.revenue_standard, 0)) as revenue_standard'),
                    DB::raw('(d.revenue_contract  + (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) - fs.contingency_expense) + COALESCE(addition_annex.revenue_contract, 0) + COALESCE(addition_annex.revenue_contract, 0) as revenue_contract'),
                ])
                    ->from('wr_service_contracts as fc')
                    ->leftJoin('employees as e', 'e.id', '=', 'fc.created_by')
                    ->leftJoin('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
                    ->joinSub(function ($q) {
                        $q->select('c.id', 'cg.name', 'cg.id as customer_group_id')
                            ->from('customers as c')
                            ->join('customer_has_groups as chg', 'c.id', 'chg.customer_id')
                            ->join('customer_groups as cg', 'chg.customer_group_id', '=', 'cg.id');
                    }, 'cus', 'cus.id', '=', 'fc.customer_id')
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
                    ->where('fs.status', 2)
                    ->whereIn('fc.status', [WrServiceContract::CO_HIEU_LUC, WrServiceContract::DANG_QUYET_TOAN, WrServiceContract::DA_QUYET_TOAN]);
                    if (!empty($contractableIdsList)) {
                        $q->join('temp_wr_contract_ids as wtci', 'fc.id', '=', 'wtci.id');
                       // $q->whereRaw("fc.id IN ($contractableIdsList)");
                    } else {
                        $q->whereNull('fc.id');
                    }

                    if ($request->customer_group_id) {
                        $q->whereIn('cus.customer_group_id', $request->customer_group_id);
                    }

                    if($request->employee_id) {
                        $q->where('fc.created_by', $request->employee_id);
                    }
            }, 'fc', function ($join) {
                $join->on('sub.contractable_id', '=', 'fc.id');
            })
            ->groupBy('fc.created_by', 'fc.department_id', 'fc.customer_group_id')
            ->select([
                    'fc.department_id',
                    'fc.created_by',
                    'fc.customer_group_id',
                    'fc.fullname',
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_wr_contract_ary'),
                    DB::raw('COUNT(fc.id) as e_number_wr_contract'),
                    DB::raw('COUNT(DISTINCT fc.customer_id) AS e_wr_number_customer'),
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

    // kế hoạch nhóm theo nhóm khách
    public static function getMarketPlanGroupCustomer($request, $permissions) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        return SalesCompanyPlan::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'cg.id as customer_group_id',
                'cg.name as name',
                'c.created_at',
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
            ])
                ->from('sales_company_plans as c')
                ->join('sales_department_plans as d', 'd.sales_company_plan_id', '=', 'c.id')
                ->join('sales_employee_plans as e', 'e.sale_department_plan_id', '=', 'd.id')
                ->join('sales_employee_plan_months as m', 'm.sale_employee_plan_id', '=', 'e.id')
                ->join('sales_employee_plan_provinces as p', 'p.sale_employee_plan_month_id', '=', 'm.id')
                ->join('sales_employee_plan_customers as cu', 'cu.sale_employee_plan_province_id', '=', 'p.id')
                ->join('customers', 'cu.customer_id', 'customers.id')
                ->join('customer_has_groups as chg', 'customers.id', 'chg.customer_id')
                ->join('customer_groups as cg', 'chg.customer_group_id', 'cg.id')
                ->join('companies', 'companies.id', '=', 'c.company_id')
                ->where('c.status', MarketCompanyPlan::DA_DUYET);
            $query = self::filterSearch($request, $permissions, $query);
            $query->groupBy('cg.id');
        }, 'sub')
            ->select(['*'])
            ->orderBy($sortColumn, $order)
            ->get();
    }

    public static function getMarketPlanDepartment($request, $permissions) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        return SalesCompanyPlan::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'd.department_id',
                'cg.id as customer_group_id',
                'cg.name as customer_group_name',
                'departments.name',
                'c.created_at',
                'c.approved_time',
                DB::raw('SUM(cu.order_quantity) as order_quantity'),
                DB::raw('SUM(cu.order_quantity_value) as order_quantity_value'),
                DB::raw('SUM(cu.standard_sale) as standard_sale'),
                DB::raw('SUM(cu.settlement_standard_value) as settlement_standard_value'),
                DB::raw('SUM(cu.service_quantity) as service_quantity'),
                DB::raw('SUM(cu.service_quantity_value) as service_quantity_value'),
                DB::raw('SUM(cu.service_standard_sale) as service_standard_sale'),
                DB::raw('SUM(cu.total_quantity) as total_quantity'),
                DB::raw('SUM(cu.total_quantity_value) as total_quantity_value'),
                DB::raw('SUM(cu.total_standard_sale) as total_standard_sale')
            ])
                ->from('sales_company_plans as c')
                ->join('sales_department_plans as d', 'd.sales_company_plan_id', '=', 'c.id')
                ->join('sales_employee_plans as e', 'e.sale_department_plan_id', '=', 'd.id')
                ->join('sales_employee_plan_months as m', 'm.sale_employee_plan_id', '=', 'e.id')
                ->join('sales_employee_plan_provinces as p', 'p.sale_employee_plan_month_id', '=', 'm.id')
                ->join('sales_employee_plan_customers as cu', 'cu.sale_employee_plan_province_id', '=', 'p.id')
                ->join('customers', 'cu.customer_id', 'customers.id')
                ->join('customer_has_groups as chg', 'customers.id', 'chg.customer_id')
                ->join('customer_groups as cg', 'chg.customer_group_id', 'cg.id')
                ->join('companies', 'companies.id', '=', 'c.company_id')
                ->join('departments', 'departments.id', '=', 'd.department_id')
                ->where('c.status', MarketCompanyPlan::DA_DUYET);
            $query = self::filterSearch($request, $permissions, $query);
            $query->groupBy(['d.department_id', 'cg.id']);
        }, 'sub')
            ->select(['*'])
            ->orderBy($sortColumn, $order)
            ->get();
    }

    public static function getMarketPlanEmployee($request, $permissions) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        return SalesCompanyPlan::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'c.company_id',
                'e.created_by',
                'd.department_id',
                'ef.fullname',
                'c.created_at',
                'c.approved_time',

                'cg.id as customer_group_id',
                'cg.name as customer_group_name',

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
            ])
                ->from('sales_company_plans as c')
                ->join('sales_department_plans as d', 'd.sales_company_plan_id', '=', 'c.id')
                ->join('sales_employee_plans as e', 'e.sale_department_plan_id', '=', 'd.id')
                ->join('sales_employee_plan_months as m', 'm.sale_employee_plan_id', '=', 'e.id')
                ->join('sales_employee_plan_provinces as p', 'p.sale_employee_plan_month_id', '=', 'm.id')
                ->join('sales_employee_plan_customers as cu', 'cu.sale_employee_plan_province_id', '=', 'p.id')
                ->join('customers', 'cu.customer_id', 'customers.id')
                ->join('customer_has_groups as chg', 'customers.id', 'chg.customer_id')
                ->join('customer_groups as cg', 'chg.customer_group_id', 'cg.id')
                ->leftJoin('employees as ep', 'ep.id', '=', 'e.created_by')
                ->leftJoin('employee_infos as ef', 'ep.employee_info_id', '=', 'ef.id')
                ->where('c.status', MarketCompanyPlan::DA_DUYET);
            $query = self::filterSearch($request, $permissions, $query);
            $query->groupBy(
                [
                    'e.created_by',
                    'd.department_id',
                    'c.company_id',
                    'cg.id'
                ]);
        }, 'sub')
            ->select(['*'])
            ->orderBy($sortColumn, $order)
            ->get();
    }

    public static function getMarketPlanCustomer($request, $permissions) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        return SalesCompanyPlan::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'cu.customer_name',
                'cu.customer_code',

                'e.created_by',
                'd.department_id',
                'ef.fullname',
                'c.created_at',
                'c.approved_time',

                'cu.sale_employee_plan_month_id',
                'cu.sale_employee_plan_id',
                'cu.customer_id',

                'cg.id as customer_group_id',
                'cg.name as customer_group_name',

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
            ])
                ->from('sales_company_plans as c')
                ->join('sales_department_plans as d', 'd.sales_company_plan_id', '=', 'c.id')
                ->join('sales_employee_plans as e', 'e.sale_department_plan_id', '=', 'd.id')
                ->join('sales_employee_plan_months as m', 'm.sale_employee_plan_id', '=', 'e.id')
                ->join('sales_employee_plan_provinces as p', 'p.sale_employee_plan_month_id', '=', 'm.id')
                ->join('sales_employee_plan_customers as cu', 'cu.sale_employee_plan_province_id', '=', 'p.id')
                ->join('customers', 'cu.customer_id', 'customers.id')
                ->join('customer_has_groups as chg', 'customers.id', 'chg.customer_id')
                ->join('customer_groups as cg', 'chg.customer_group_id', 'cg.id')
                ->leftJoin('employees as ep', 'ep.id', '=', 'e.created_by')
                ->leftJoin('employee_infos as ef', 'ep.employee_info_id', '=', 'ef.id')
                ->where('c.status', MarketCompanyPlan::DA_DUYET);
            $query = self::filterSearch($request, $permissions, $query);
            $query->groupBy(
                [
                    'cu.customer_id',
                    'cu.sale_employee_plan_id',
                    'cg.id'
                ]);
        }, 'sub')
            ->select(['*'])
            ->orderBy($sortColumn, $order)
            ->get();
    }

    public static function getMarketEmplementCustomer(&$customer, $request, $permissions, $queryRevenueContract, $accountDetailsFirmContract, $accountDetailsWrContract) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';

        // hợp đồng hãng thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($addition_annex, $annex) = GetDataForPlanImplementSaleService_::getAnnexDataForFirmContract();
        $contractableIds = array_unique($accountDetailsFirmContract);
        $contractableIdsList = implode(',', $contractableIds);

        $firm_contracts = FirmContract::query()
            ->fromSub(function ($q) use ($request, $permissions, $annex, $addition_annex, $contractableIdsList)  {
                $q->select([
                'fc.id',
                'fc.customer_id',
                'c.code as customer_code',
                'c.fullname as customer_name',
                'cus.customer_group_id',
                'fc.department_id',
                'fc.created_by',
                'ef.fullname',
                'departments.name',
                'cus.name as customer_group_name',
                DB::raw('fs.commission_sale as revenue_standard'),
                DB::raw('(fctp.revenue_contract +  COALESCE(fcc.revenue_contract, 0) +
                (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) -
                fs.redundancy_cost + COALESCE(annex.revenue_contract, 0)
                    + COALESCE(addition_annex.revenue_contract, 0)) as revenue_contract'),
                ])
                    ->from('firm_contracts as fc')
                    ->join('firm_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
                    ->join('customers as c', 'fc.customer_id', '=', 'c.id')
                    ->join('departments', 'departments.id', '=', 'fc.department_id')
                    ->leftJoin('employees as e', 'e.id', '=', 'fc.created_by')
                    ->leftJoin('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
                    ->joinSub(function ($q) {
                        $q->select('c.id', 'cg.name', 'cg.id as customer_group_id')
                            ->from('customers as c')
                            ->join('customer_has_groups as chg', 'c.id', 'chg.customer_id')
                            ->join('customer_groups as cg', 'chg.customer_group_id', '=', 'cg.id');
                    }, 'cus', 'cus.id', '=', 'fc.customer_id')
                    ->joinSub(function ($q) {
                        $q->select(['fctp.firm_contract_id',
                            DB::raw('SUM(fctp.root_quantity * fctp.price) as revenue_contract'),
                            DB::raw('SUM(fctp.root_quantity * fctp.standard_price) as revenue_standard'),
                        ])
                            ->from('firm_contract_tab_products as fctp')
                            ->groupBy('fctp.firm_contract_id');
                    }, 'fctp', function ($join) {
                        $join->on('fc.id', '=', 'fctp.firm_contract_id');
                    })
                    ->leftJoinSub(function ($q) {
                        $q->select(['fcc.firm_contract_id',
                            DB::raw('SUM(fcc.price) as revenue_contract'),
                            DB::raw('SUM(fcc.standard_price) as revenue_standard')
                        ])
                            ->from('firm_contract_costs as fcc')
                            ->where('fcc.revenue_calculation', 1)
                            ->groupBy('fcc.firm_contract_id');
                    }, 'fcc', function ($join) {
                        $join->on('fc.id', '=', 'fcc.firm_contract_id');
                    })
                    ->leftJoinSub($annex, 'annex', function ($join) {
                        $join->on('fc.id', '=', 'annex.parent_contract_id');
                    })
                    ->leftJoinSub($addition_annex, 'addition_annex', function ($join) {
                        $join->on('fc.id', '=', 'addition_annex.parent_contract_id');
                    })
                    ->where('fs.status', 2)
                    ->whereIn('fc.status', [FirmContract::CO_HIEU_LUC, FirmContract::DANG_QUYET_TOAN, FirmContract::DA_QUYET_TOAN]);
                    if (!empty($contractableIdsList)) {
                        $q->join('temp_firm_contract_ids as tci', 'fc.id', '=', 'tci.id');
                    } else {
                        $q->whereNull('fc.id');
                    }
                    $q = self::searchFilter($q, $request, $permissions);
            }, 'fc', function ($join) {
                $join->on('sub.contractable_id', '=', 'fc.id');
            })
            ->leftJoin('firm_settlement_contract_detail as fscd', function($join) {
                $join->on('fscd.contractable_id', '=', 'fc.id')
                    ->where('fscd.type', 2);
            })

            ->groupBy('fc.customer_id', 'fc.created_by', 'fc.department_id', 'fc.customer_group_id')
            ->select([
                    'fc.department_id',
                    'fc.created_by',
                    'fc.customer_id',
                    'fc.customer_group_id',
                    'fc.customer_code',
                    'fc.customer_name',
                    'fc.fullname',
                    'fc.name',
                    'fc.customer_group_name',
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_contract_ary'),
                    DB::raw('COUNT(DISTINCT fc.customer_id) AS e_number_customer'),
                    DB::raw('SUM(fc.revenue_standard) as e_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_revenue_contract'),
                ]
            )
            ->get();

        foreach ($firm_contracts as $item) {
            $e_number_contract_ary = json_decode($item['e_number_contract_ary'], true) ?? [];

            $item['e_number_contract_ary'] = array_values(array_filter(array_unique($e_number_contract_ary),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_contract'] = count($item['e_number_contract_ary']);

            $item['e_number_wr_contract_ary'] = [];
            $item['e_wr_commission_sale'] = 0;
            $item['e_wr_revenue_contract'] = 0;
            $customer->push(collect($item));
        }

        // hợp đồng dich vu thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($annex, $addition_annex) = GetDataForPlanImplementSaleService_::getAnnexDataForWrContract($queryRevenueContract);
        $contractableIds = $accountDetailsWrContract;
        $contractableIdsList = implode(',', $contractableIds);

        $wr_contracts =  WrServiceContract::query()
            ->fromSub(function ($q) use ($request, $permissions, $annex, $addition_annex, $queryRevenueContract, $contractableIdsList) {
                $q->select([
                    'fc.id',
                    'fc.customer_id',
                    'c.code as customer_code',
                    'c.fullname as customer_name',
                    'cus.customer_group_id',
                    'fc.department_id',
                    'fc.created_by',
                    'ef.fullname',
                    'departments.name',
                    'cus.name as customer_group_name',
                    DB::raw('( (d.revenue_standard + (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) - fs.contingency_expense) + COALESCE(addition_annex.revenue_standard, 0) - COALESCE(annex.revenue_standard, 0)) as revenue_standard'),
                    DB::raw('(d.revenue_contract  + (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) - fs.contingency_expense) + COALESCE(addition_annex.revenue_contract, 0) + COALESCE(addition_annex.revenue_contract, 0) as revenue_contract'),
                ])
                    ->from('wr_service_contracts as fc')
                    ->join('wr_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
                    ->join('customers as c', 'fc.customer_id', '=', 'c.id')
                    ->join('departments', 'departments.id', '=', 'fc.department_id')
                    ->leftJoin('employees as e', 'e.id', '=', 'fc.created_by')
                    ->leftJoin('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
                    ->joinSub(function ($q) {
                        $q->select('c.id', 'cg.name', 'cg.id as customer_group_id')
                            ->from('customers as c')
                            ->join('customer_has_groups as chg', 'c.id', 'chg.customer_id')
                            ->join('customer_groups as cg', 'chg.customer_group_id', '=', 'cg.id');
                    }, 'cus', 'cus.id', '=', 'fc.customer_id')
                    ->leftJoinSub($queryRevenueContract, 'd', function ($join) {
                        $join->on('fc.id', '=', 'd.wr_contract_id');
                    })
                    ->leftJoinSub($annex, 'annex', function ($join) {
                        $join->on('fc.id', '=', 'annex.parent_id');
                    })
                    ->leftJoinSub($addition_annex, 'addition_annex', function ($join) {
                        $join->on('fc.id', '=', 'addition_annex.parent_id');
                    })
                    ->where('fs.status', 2)
                    ->whereIn('fc.status', [WrServiceContract::CO_HIEU_LUC, WrServiceContract::DANG_QUYET_TOAN, WrServiceContract::DA_QUYET_TOAN]);
                    if (!empty($contractableIdsList)) {
                        $q->join('temp_wr_contract_ids as wtci', 'fc.id', '=', 'wtci.id');
                        //$q->whereRaw("fc.id IN ($contractableIdsList)");
                    } else {
                        $q->whereNull('fc.id');
                    }
                    $q = self::searchFilter($q, $request, $permissions);
            }, 'fc', function ($join) {
                $join->on('sub.contractable_id', '=', 'fc.id');
            })
            ->groupBy('fc.customer_id', 'fc.created_by', 'fc.department_id', 'fc.customer_group_id')
            ->select([
                    'fc.department_id',
                    'fc.created_by',
                    'fc.customer_id',
                    'fc.customer_group_id',
                    'fc.customer_code',
                    'fc.customer_name',
                    'fc.fullname',
                    'fc.name',
                    'fc.customer_group_name',
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_wr_contract_ary'),
                    DB::raw('COUNT(fc.id) as e_number_wr_contract'),
                    DB::raw('COUNT(DISTINCT fc.customer_id) AS e_wr_number_customer'),
                    DB::raw('SUM(fc.revenue_standard) as e_wr_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_wr_revenue_contract'),
                ]
            )
            ->get();

        foreach ($wr_contracts as $item) {
            self::pushDatasCustomerGroupCustomer($customer, $item);
        }

        return;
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

    public static function pushDatasCustomerGroupCustomer(&$customer, $item)
    {
        $co = $customer->where('customer_group_id', $item['customer_group_id'])
            ->where('customer_id', $item['customer_id'])
            ->where('department_id', $item['department_id'])
            ->where('created_by', $item['created_by'])
            ->first();

        if ($co) {
            $e_number_wr_contract_ary = json_decode($item['e_number_wr_contract_ary'], true);
            $co['e_number_wr_contract_ary'] = array_values(array_filter(array_unique($e_number_wr_contract_ary),  function($item) {
                return $item !== null;
            })) ?? [];

            $co['e_wr_commission_sale'] = $item['e_wr_commission_sale'];
            $co['e_wr_revenue_contract'] = $item['e_wr_revenue_contract'];
        } else {
            $e_number_wr_contract_ary = json_decode($item['e_number_wr_contract_ary'], true);
            $item['e_number_wr_contract_ary'] = array_values(array_filter(array_unique($e_number_wr_contract_ary ?? []),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_contract_ary'] = [];
            $item['e_commission_sale'] = 0;
            $item['e_revenue_contract'] = 0;
            $customer->push(collect($item));
        }
    }


    public static function filterDate($request, $permissions, $query)
    {
        if (isset($request->year)) {
            $query->havingRaw("YEAR(MIN(invoiceable_date_accounting)) = $request->year");
        }

        if (isset($request->from_month)) {
            $query->havingRaw("MONTH(MIN(invoiceable_date_accounting)) >= $request->from_month");
        }

        if (isset($request->to_month)) {
            $query->havingRaw("MONTH(MIN(invoiceable_date_accounting)) <= $request->to_month");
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

//        if ($request->employee_id) {
//            $query->where('employee_id', $request->employee_id);
//        }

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

        if ($request->customer_group_id) {
            $query->whereIn('cg.id', $request->customer_group_id);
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
        $co = $company->where('customer_group_id', $item['customer_group_id'])->first();
        if ($co) {
            $e_number_wr_contract_ary = json_decode($item['e_number_wr_contract_ary'], true) ?? [];
            $co['e_number_wr_contract_ary'] = array_values(array_filter(array_unique($e_number_wr_contract_ary),  function($item) {
                return $item !== null;
            })) ?? [];
            $co['e_number_wr_contract'] = count($e_number_wr_contract_ary);

            $co['e_number_wr_contract'] = $item['e_number_wr_contract'];
            $co['e_wr_commission_sale'] = $item['e_wr_commission_sale'];
            $co['e_wr_number_customer'] = $item['e_wr_number_customer'];
            $co['e_wr_revenue_contract'] = $item['e_wr_revenue_contract'];
        } else {
            $company->push(collect($item));
        }
    }

    public static function pushDatasDepartment(&$department, $item) {

        $co = $department->where('customer_group_id', $item['customer_group_id'])
            ->where('department_id', $item['department_id'])
            ->first();
        if ($co) {
            $e_number_wr_contract_ary = json_decode($item['e_number_wr_contract_ary'], true) ?? [];
            $co['e_number_wr_contract_ary'] = array_values(array_filter(array_unique($e_number_wr_contract_ary),  function($item) {
                return $item !== null;
            })) ?? [];
            $co['e_number_wr_contract'] = count($e_number_wr_contract_ary);

            $co['e_number_wr_contract'] = $item['e_number_wr_contract'];
            $co['e_wr_commission_sale'] = $item['e_wr_commission_sale'];
            $co['e_wr_number_customer'] = $item['e_wr_number_customer'];
            $co['e_wr_revenue_contract'] = $item['e_wr_revenue_contract'];

        } else {
            $department->push(collect($item));
        }
    }

    public static function pushDatasEmployee(&$employee, $item) {
        $co = $employee->where('company_id', $item['company_id'])
            ->where('department_id', $item['department_id'])
            ->where('customer_group_id', $item['customer_group_id'])
            ->where('created_by', $item['created_by'])
            ->first();

        if ($co) {
            $e_number_wr_contract_ary = json_decode($item['e_number_wr_contract_ary'], true) ?? [];
            $co['e_number_wr_contract_ary'] = array_values(array_filter(array_unique($e_number_wr_contract_ary),  function($item) {
                return $item !== null;
            })) ?? [];
            $co['e_number_wr_contract'] = count($e_number_wr_contract_ary);

            $co['e_number_wr_contract'] = $item['e_number_wr_contract'];
            $co['e_wr_commission_sale'] = $item['e_wr_commission_sale'];
            $co['e_wr_number_customer'] = $item['e_wr_number_customer'];
            $co['e_wr_revenue_contract'] = $item['e_wr_revenue_contract'];

        } else {
            $employee->push(collect($item));
        }
    }

    public static function printDataTable($data, $permissions, $request)
    {
        $rows = '';
        if ($permissions['is_all_company'] || $permissions['is_company']) {
            foreach ($data['data'] as $index => $group) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $group['name']). '</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Kế hoạch</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['settlement_standard_value'] ) && $group['settlement_standard_value'] != 0 ? formatCurrency($group['settlement_standard_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['order_quantity']) && $group['order_quantity'] != 0 ? formatCurrency($group['order_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['order_quantity_value']) && $group['order_quantity_value'] != 0 ? formatCurrency($group['order_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['standard_sale']) && $group['standard_sale'] != 0 ? formatCurrency($group['standard_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['service_quantity']) && $group['service_quantity'] != 0 ? formatCurrency($group['service_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['service_quantity_value']) && $group['service_quantity_value'] != 0 ? formatCurrency($group['service_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['service_standard_sale']) && $group['service_standard_sale'] != 0 ? formatCurrency($group['service_standard_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['total_quantity']) && $group['total_quantity'] != 0 ? formatCurrency($group['total_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['total_quantity_value']) && $group['total_quantity_value'] != 0 ? formatCurrency($group['total_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['total_standard_sale']) && $group['total_standard_sale'] != 0 ? formatCurrency($group['total_standard_sale']) : '-') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Thực hiện</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['e_commission_sale_settlement']) && $group['e_commission_sale_settlement'] != 0 ? formatCurrency($group['e_commission_sale_settlement']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['e_number_contract']) && $group['e_number_contract'] != 0 ? formatCurrency($group['e_number_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['e_revenue_contract']) && $group['e_revenue_contract'] != 0 ? formatCurrency($group['e_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['e_commission_sale']) && $group['e_commission_sale'] != 0 ? formatCurrency($group['e_commission_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['e_number_wr_contract']) && $group['e_number_wr_contract'] != 0 ? formatCurrency($group['e_number_wr_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['e_wr_revenue_contract']) && $group['e_wr_revenue_contract'] != 0 ? formatCurrency($group['e_wr_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['e_wr_commission_sale']) && $group['e_wr_commission_sale'] != 0 ? formatCurrency($group['e_wr_commission_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['e_total_contract_quantity']) && $group['e_total_contract_quantity'] != 0 ? formatCurrency($group['e_total_contract_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['e_total_revenue_contract']) && $group['e_total_revenue_contract'] != 0 ? formatCurrency($group['e_total_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['e_total_commission_sale_value']) && $group['e_total_commission_sale_value'] != 0 ? formatCurrency($group['e_total_commission_sale_value']) : '-') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ hoàn thành</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['per_settlement_standard_value']) && $group['per_settlement_standard_value'] != 0 ? formatCurrency($group['per_settlement_standard_value'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['per_order_quantity']) && $group['per_order_quantity'] != 0 ? formatCurrency($group['per_order_quantity'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['per_order_quantity_value']) && $group['per_order_quantity_value'] != 0 ? formatCurrency($group['per_order_quantity_value'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['per_standard_sale']) && $group['per_standard_sale'] != 0 ? formatCurrency($group['per_standard_sale'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['per_service_quantity']) && $group['per_service_quantity'] != 0 ? formatCurrency($group['per_service_quantity'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['per_service_quantity_value']) && $group['per_service_quantity_value'] != 0 ? formatCurrency($group['per_service_quantity_value'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['per_service_standard_sale']) && $group['per_service_standard_sale'] != 0 ? formatCurrency($group['per_service_standard_sale'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['per_total_quantity']) && $group['per_total_quantity'] != 0 ? formatCurrency($group['per_total_quantity'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['per_total_quantity_value']) && $group['per_total_quantity_value'] != 0 ? formatCurrency($group['per_total_quantity_value'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['per_total_standard_sale']) && $group['per_total_standard_sale'] != 0 ? formatCurrency($group['per_total_standard_sale'], 2) : '-') .'</b></td>';
                $rows .= '</tr>';
                foreach ($group['department'] as $departmentindex => $department) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;" rowspan="3"><b>'. ($index + 1) .'.'. ($departmentindex + 1) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $department['name']).'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Kế hoạch</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['settlement_standard_value']) && $department['settlement_standard_value'] != 0 ? formatCurrency($department['settlement_standard_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['order_quantity']) && $department['order_quantity'] != 0 ? formatCurrency($department['order_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['order_quantity_value']) && $department['order_quantity_value'] != 0 ? formatCurrency($department['order_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['standard_sale']) && $department['standard_sale'] != 0 ? formatCurrency($department['standard_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['service_quantity']) && $department['service_quantity'] != 0 ? formatCurrency($department['service_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['service_quantity_value']) && $department['service_quantity_value'] != 0 ? formatCurrency($department['service_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['service_standard_sale']) && $department['service_standard_sale'] != 0 ? formatCurrency($department['service_standard_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_quantity'] ) && $department['total_quantity'] != 0 ? formatCurrency($department['total_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_quantity_value']) && $department['total_quantity_value'] != 0 ? formatCurrency($department['total_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_standard_sale']) && $department['total_standard_sale'] != 0 ? formatCurrency($department['total_standard_sale']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Thực hiện</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_commission_sale_settlement']) && $department['e_commission_sale_settlement'] != 0 ? formatCurrency($department['e_commission_sale_settlement']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_contract']) && $department['e_number_contract'] != 0 ? formatCurrency($department['e_number_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_revenue_contract']) && $department['e_revenue_contract'] != 0 ? formatCurrency($department['e_revenue_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_commission_sale']) && $department['e_commission_sale'] != 0 ? formatCurrency($department['e_commission_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_wr_contract']) && $department['e_number_wr_contract'] != 0 ? formatCurrency($department['e_number_wr_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_wr_revenue_contract'] ) && $department['e_wr_revenue_contract'] != 0 ? formatCurrency($department['e_wr_revenue_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_wr_commission_sale']) && $department['e_wr_commission_sale'] != 0 ? formatCurrency($department['e_wr_commission_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_contract_quantity']) && $department['e_total_contract_quantity'] != 0 ? formatCurrency($department['e_total_contract_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_revenue_contract']) && $department['e_total_revenue_contract'] != 0 ? formatCurrency($department['e_total_revenue_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_commission_sale_value']) && $department['e_total_commission_sale_value'] != 0 ? formatCurrency($department['e_total_commission_sale_value']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ hoàn thành</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_settlement_standard_value']) && $department['per_settlement_standard_value'] != 0 ? formatCurrency($department['per_settlement_standard_value'], 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_order_quantity']) && $department['per_order_quantity'] != 0 ? formatCurrency($department['per_order_quantity'], 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_order_quantity_value'] ) && $department['per_order_quantity_value'] != 0 ? formatCurrency($department['per_order_quantity_value'], 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_standard_sale']) && $department['per_standard_sale'] != 0 ? formatCurrency($department['per_standard_sale'], 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_quantity']) && $department['per_service_quantity'] != 0 ? formatCurrency($department['per_service_quantity'], 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_quantity_value']) && $department['per_service_quantity_value'] != 0 ? formatCurrency($department['per_service_quantity_value'], 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_standard_sale']) && $department['per_service_standard_sale'] != 0 ? formatCurrency($department['per_service_standard_sale'], 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_quantity']) && $department['per_total_quantity'] != 0 ? formatCurrency($department['per_total_quantity'], 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_quantity_value']) && $department['per_total_quantity_value'] != 0 ? formatCurrency($department['per_total_quantity_value'], 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_standard_sale'] ) && $department['per_total_standard_sale'] != 0 ? formatCurrency($department['per_total_standard_sale'], 2) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    if (isset($request->expand) && $request->expand) {
                        foreach ($department['employee'] as $employeeIndex => $employee) {
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. ($index + 1) .'.'. ($departmentindex + 1) .'.'. ($employeeIndex + 1) .'</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $employee['fullname']). '</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Kế hoạch</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['settlement_standard_value']) && $employee['settlement_standard_value'] != 0 ? formatCurrency($employee['settlement_standard_value']) : '-') .'</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['order_quantity']) && $employee['order_quantity'] != 0 ? formatCurrency($employee['order_quantity']) : '-') .'</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['order_quantity_value']) && $employee['order_quantity_value'] != 0 ? formatCurrency($employee['order_quantity_value']) : '-') .'</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['standard_sale']) && $employee['standard_sale'] != 0 ? formatCurrency($employee['standard_sale']) : '-') .'</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['service_quantity']) && $employee['service_quantity'] != 0 ? formatCurrency($employee['service_quantity']) : '-') .'</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['service_quantity_value']) && $employee['service_quantity_value'] != 0 ? formatCurrency($employee['service_quantity_value']) : '-') .'</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['service_standard_sale']) && $employee['service_standard_sale'] != 0 ? formatCurrency($employee['service_standard_sale']) : '-') .'</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['total_quantity']) && $employee['total_quantity'] != 0 ? formatCurrency($employee['total_quantity']) : '-') .'</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['total_quantity_value']) && $employee['total_quantity_value'] != 0 ? formatCurrency($employee['total_quantity_value']) : '-') .'</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['total_standard_sale']) && $employee['total_standard_sale'] != 0 ? formatCurrency($employee['total_standard_sale']) : '-') .'</b></td>';
                            $rows .= '</tr>';
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Thực hiện</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_commission_sale_settlement']) && $employee['e_commission_sale_settlement'] != 0 ? formatCurrency($employee['e_commission_sale_settlement']) : '-') .'</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_number_contract']) && $employee['e_number_contract'] != 0 ? formatCurrency($employee['e_number_contract']) : '-') .'</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_revenue_contract']) && $employee['e_revenue_contract'] != 0 ? formatCurrency($employee['e_revenue_contract']) : '-') .'</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_commission_sale']) && $employee['e_commission_sale'] != 0 ? formatCurrency($employee['e_commission_sale']) : '-') .'</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_number_wr_contract'] ) && $employee['e_number_wr_contract'] != 0 ? formatCurrency($employee['e_number_wr_contract']) : '-') .'</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_wr_revenue_contract']) && $employee['e_wr_revenue_contract'] != 0 ? formatCurrency($employee['e_wr_revenue_contract']) : '-') .'</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_wr_commission_sale']) && $employee['e_wr_commission_sale'] != 0 ? formatCurrency($employee['e_wr_commission_sale']) : '-') .'</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_total_contract_quantity']) && $employee['e_total_contract_quantity'] != 0 ? formatCurrency($employee['e_total_contract_quantity']) : '-') .'</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_total_revenue_contract']) && $employee['e_total_revenue_contract'] != 0 ? formatCurrency($employee['e_total_revenue_contract']) : '-') .'</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_total_commission_sale_value']) && $employee['e_total_commission_sale_value'] != 0 ? formatCurrency($employee['e_total_commission_sale_value']) : '-') .'</b></td>';
                            $rows .= '</tr>';
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ hoàn thành</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_settlement_standard_value']) && $employee['per_settlement_standard_value'] != 0 ? formatCurrency($employee['per_settlement_standard_value'], 2) : '-') .'</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_order_quantity']) && $employee['per_order_quantity'] != 0 ? formatCurrency($employee['per_order_quantity'], 2) : '-') .'</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_order_quantity_value']) && $employee['per_order_quantity_value'] != 0 ? formatCurrency($employee['per_order_quantity_value'], 2) : '-') .'</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_standard_sale']) && $employee['per_standard_sale'] != 0 ? formatCurrency($employee['per_standard_sale'], 2) : '-') .'</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_service_quantity']) && $employee['per_service_quantity'] != 0 ? formatCurrency($employee['per_service_quantity'], 2) : '-') .'</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_service_quantity_value']) && $employee['per_service_quantity_value'] != 0 ? formatCurrency($employee['per_service_quantity_value'], 2) : '-') .'</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_service_standard_sale']) && $employee['per_service_standard_sale'] != 0 ? formatCurrency($employee['per_service_standard_sale'], 2) : '-') .'</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_total_quantity']) && $employee['per_total_quantity'] != 0 ? formatCurrency($employee['per_total_quantity'], 2) : '-') .'</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_total_quantity_value']) && $employee['per_total_quantity_value'] != 0 ? formatCurrency($employee['per_total_quantity_value'], 2) : '-') .'</b></td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_total_standard_sale']) && $employee['per_total_standard_sale'] != 0 ? formatCurrency($employee['per_total_standard_sale'], 2) : '-') .'</b></td>';
                            $rows .= '</tr>';
                            foreach ($employee['customer'] as $customerindex => $customer) {
                                $rows .= '<tr>';
                                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($index + 1) .'.'. ($departmentindex + 1) .'.'. ($employeeIndex + 1) .'.'. ($customerindex + 1) .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $customer['customer_code']).'-' . str_replace('&', ' &amp; ', $customer['customer_name']).'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: left;">Kế hoạch</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['settlement_standard_value']) && $customer['settlement_standard_value'] != 0 ? formatCurrency($customer['settlement_standard_value']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['order_quantity'] ) && $customer['order_quantity'] != 0 ? formatCurrency($customer['order_quantity']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['order_quantity_value']) && $customer['order_quantity_value'] != 0 ? formatCurrency($customer['order_quantity_value']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['standard_sale']) && $customer['standard_sale'] != 0 ? formatCurrency($customer['standard_sale']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['service_quantity']) && $customer['service_quantity'] != 0 ? formatCurrency($customer['service_quantity']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['service_quantity_value']) && $customer['service_quantity_value'] != 0 ? formatCurrency($customer['service_quantity_value']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['service_standard_sale']) && $customer['service_standard_sale'] != 0 ? formatCurrency($customer['service_standard_sale']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['total_quantity']) && $customer['total_quantity'] != 0 ? formatCurrency($customer['total_quantity']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['total_quantity_value']) && $customer['total_quantity_value'] != 0 ? formatCurrency($customer['total_quantity_value']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['total_standard_sale']) && $customer['total_standard_sale'] != 0 ? formatCurrency($customer['total_standard_sale']) : '-') .'</td>';
                                $rows .= '</tr>';
                                $rows .= '<tr>';
                                $rows .= '<td style="border: 1px solid black; text-align: left;">Thực hiện</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_commission_sale_settlement']) && $customer['e_commission_sale_settlement'] != 0 ? formatCurrency($customer['e_commission_sale_settlement']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_number_contract']) && $customer['e_number_contract'] != 0 ? formatCurrency($customer['e_number_contract']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_revenue_contract']) && $customer['e_revenue_contract'] != 0 ? formatCurrency($customer['e_revenue_contract']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_commission_sale']) && $customer['e_commission_sale'] != 0 ? formatCurrency($customer['e_commission_sale']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_number_wr_contract']) && $customer['e_number_wr_contract'] != 0 ? formatCurrency($customer['e_number_wr_contract']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_wr_revenue_contract']) && $customer['e_wr_revenue_contract'] != 0 ? formatCurrency($customer['e_wr_revenue_contract']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_wr_commission_sale']) && $customer['e_wr_commission_sale'] != 0 ? formatCurrency($customer['e_wr_commission_sale']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_total_contract_quantity']) && $customer['e_total_contract_quantity'] != 0 ? formatCurrency($customer['e_total_contract_quantity']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_total_revenue_contract']) && $customer['e_total_revenue_contract'] != 0 ? formatCurrency($customer['e_total_revenue_contract']) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_total_commission_sale_value']) && $customer['e_total_commission_sale_value'] != 0 ? formatCurrency($customer['e_total_commission_sale_value']) : '-') .'</td>';
                                $rows .= '</tr>';
                                $rows .= '<tr>';
                                $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ hoàn thành</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_settlement_standard_value']) && $customer['per_settlement_standard_value'] != 0 ? formatCurrency($customer['per_settlement_standard_value'], 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_order_quantity']) && $customer['per_order_quantity'] != 0 ? formatCurrency($customer['per_order_quantity'], 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_order_quantity_value']) && $customer['per_order_quantity_value'] != 0 ? formatCurrency($customer['per_order_quantity_value'], 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_standard_sale']) && $customer['per_standard_sale'] != 0 ? formatCurrency($customer['per_standard_sale'], 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_service_quantity']) && $customer['per_service_quantity'] != 0 ? formatCurrency($customer['per_service_quantity'], 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_service_quantity_value']) && $customer['per_service_quantity_value'] != 0 ? formatCurrency($customer['per_service_quantity_value'], 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_service_standard_sale']) && $customer['per_service_standard_sale'] != 0 ? formatCurrency($customer['per_service_standard_sale'], 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_total_quantity']) && $customer['per_total_quantity'] != 0 ? formatCurrency($customer['per_total_quantity'], 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_total_quantity_value']) && $customer['per_total_quantity_value'] != 0 ? formatCurrency($customer['per_total_quantity_value'], 2) : '-') .'</td>';
                                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_total_standard_sale']) && $customer['per_total_standard_sale'] != 0 ? formatCurrency($customer['per_total_standard_sale'], 2) : '-') .'</td>';
                                $rows .= '</tr>';
                            }
                        }
                    }
                }
            }
        } else if ($permissions['is_department'] || $permissions['is_part']) {
            foreach ($data['data'] as $index => $department) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $department['name']). '</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Kế hoạch</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['settlement_standard_value'] ) && $department['settlement_standard_value'] != 0 ? formatCurrency($department['settlement_standard_value']) : '-') .'</b></td>';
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
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_settlement_standard_value']) && $department['per_settlement_standard_value'] != 0 ? formatCurrency($department['per_settlement_standard_value'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_order_quantity']) && $department['per_order_quantity'] != 0 ? formatCurrency($department['per_order_quantity'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_order_quantity_value']) && $department['per_order_quantity_value'] != 0 ? formatCurrency($department['per_order_quantity_value'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_standard_sale']) && $department['per_standard_sale'] != 0 ? formatCurrency($department['per_standard_sale'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_quantity']) && $department['per_service_quantity'] != 0 ? formatCurrency($department['per_service_quantity'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_quantity_value']) && $department['per_service_quantity_value'] != 0 ? formatCurrency($department['per_service_quantity_value'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_standard_sale']) && $department['per_service_standard_sale'] != 0 ? formatCurrency($department['per_service_standard_sale'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_quantity']) && $department['per_total_quantity'] != 0 ? formatCurrency($department['per_total_quantity'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_quantity_value']) && $department['per_total_quantity_value'] != 0 ? formatCurrency($department['per_total_quantity_value'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_standard_sale']) && $department['per_total_standard_sale'] != 0 ? formatCurrency($department['per_total_standard_sale'], 2) : '-') .'</b></td>';
                $rows .= '</tr>';
                foreach ($department['employee'] as $employeeIndex => $employee) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. ($employeeIndex + 1) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $employee['fullname']). '</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Kế hoạch</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['settlement_standard_value']) && $employee['settlement_standard_value'] != 0 ? formatCurrency($employee['settlement_standard_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['order_quantity']) && $employee['order_quantity'] != 0 ? formatCurrency($employee['order_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['order_quantity_value']) && $employee['order_quantity_value'] != 0 ? formatCurrency($employee['order_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['standard_sale']) && $employee['standard_sale'] != 0 ? formatCurrency($employee['standard_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['service_quantity']) && $employee['service_quantity'] != 0 ? formatCurrency($employee['service_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['service_quantity_value']) && $employee['service_quantity_value'] != 0 ? formatCurrency($employee['service_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['service_standard_sale']) && $employee['service_standard_sale'] != 0 ? formatCurrency($employee['service_standard_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['total_quantity']) && $employee['total_quantity'] != 0 ? formatCurrency($employee['total_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['total_quantity_value']) && $employee['total_quantity_value'] != 0 ? formatCurrency($employee['total_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['total_standard_sale']) && $employee['total_standard_sale'] != 0 ? formatCurrency($employee['total_standard_sale']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Thực hiện</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_commission_sale_settlement']) && $employee['e_commission_sale_settlement'] != 0 ? formatCurrency($employee['e_commission_sale_settlement']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_number_contract']) && $employee['e_number_contract'] != 0 ? formatCurrency($employee['e_number_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_revenue_contract']) && $employee['e_revenue_contract'] != 0 ? formatCurrency($employee['e_revenue_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_commission_sale']) && $employee['e_commission_sale'] != 0 ? formatCurrency($employee['e_commission_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_number_wr_contract'] ) && $employee['e_number_wr_contract'] != 0 ? formatCurrency($employee['e_number_wr_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_wr_revenue_contract']) && $employee['e_wr_revenue_contract'] != 0 ? formatCurrency($employee['e_wr_revenue_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_wr_commission_sale']) && $employee['e_wr_commission_sale'] != 0 ? formatCurrency($employee['e_wr_commission_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_total_contract_quantity']) && $employee['e_total_contract_quantity'] != 0 ? formatCurrency($employee['e_total_contract_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_total_revenue_contract']) && $employee['e_total_revenue_contract'] != 0 ? formatCurrency($employee['e_total_revenue_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_total_commission_sale_value']) && $employee['e_total_commission_sale_value'] != 0 ? formatCurrency($employee['e_total_commission_sale_value']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ hoàn thành</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_settlement_standard_value']) && $employee['per_settlement_standard_value'] != 0 ? formatCurrency($employee['per_settlement_standard_value'], 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_order_quantity']) && $employee['per_order_quantity'] != 0 ? formatCurrency($employee['per_order_quantity'], 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_order_quantity_value']) && $employee['per_order_quantity_value'] != 0 ? formatCurrency($employee['per_order_quantity_value'], 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_standard_sale']) && $employee['per_standard_sale'] != 0 ? formatCurrency($employee['per_standard_sale'], 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_service_quantity']) && $employee['per_service_quantity'] != 0 ? formatCurrency($employee['per_service_quantity'], 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_service_quantity_value']) && $employee['per_service_quantity_value'] != 0 ? formatCurrency($employee['per_service_quantity_value'], 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_service_standard_sale']) && $employee['per_service_standard_sale'] != 0 ? formatCurrency($employee['per_service_standard_sale'], 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_total_quantity']) && $employee['per_total_quantity'] != 0 ? formatCurrency($employee['per_total_quantity'], 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_total_quantity_value']) && $employee['per_total_quantity_value'] != 0 ? formatCurrency($employee['per_total_quantity_value'], 2) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_total_standard_sale']) && $employee['per_total_standard_sale'] != 0 ? formatCurrency($employee['per_total_standard_sale'], 2) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    foreach ($employee['customer'] as $customerindex => $customer) {
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($employeeIndex + 1) .'.'. ($customerindex + 1) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $customer['customer_code']).'-' . str_replace('&', ' &amp; ', $customer['customer_name']).'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">Kế hoạch</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['settlement_standard_value']) && $customer['settlement_standard_value'] != 0 ? formatCurrency($customer['settlement_standard_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['order_quantity'] ) && $customer['order_quantity'] != 0 ? formatCurrency($customer['order_quantity']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['order_quantity_value']) && $customer['order_quantity_value'] != 0 ? formatCurrency($customer['order_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['standard_sale']) && $customer['standard_sale'] != 0 ? formatCurrency($customer['standard_sale']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['service_quantity']) && $customer['service_quantity'] != 0 ? formatCurrency($customer['service_quantity']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['service_quantity_value']) && $customer['service_quantity_value'] != 0 ? formatCurrency($customer['service_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['service_standard_sale']) && $customer['service_standard_sale'] != 0 ? formatCurrency($customer['service_standard_sale']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['total_quantity']) && $customer['total_quantity'] != 0 ? formatCurrency($customer['total_quantity']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['total_quantity_value']) && $customer['total_quantity_value'] != 0 ? formatCurrency($customer['total_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['total_standard_sale']) && $customer['total_standard_sale'] != 0 ? formatCurrency($customer['total_standard_sale']) : '-') .'</td>';
                        $rows .= '</tr>';
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">Thực hiện</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_commission_sale_settlement']) && $customer['e_commission_sale_settlement'] != 0 ? formatCurrency($customer['e_commission_sale_settlement']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_number_contract']) && $customer['e_number_contract'] != 0 ? formatCurrency($customer['e_number_contract']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_revenue_contract']) && $customer['e_revenue_contract'] != 0 ? formatCurrency($customer['e_revenue_contract']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_commission_sale']) && $customer['e_commission_sale'] != 0 ? formatCurrency($customer['e_commission_sale']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_number_wr_contract']) && $customer['e_number_wr_contract'] != 0 ? formatCurrency($customer['e_number_wr_contract']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_wr_revenue_contract']) && $customer['e_wr_revenue_contract'] != 0 ? formatCurrency($customer['e_wr_revenue_contract']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_wr_commission_sale']) && $customer['e_wr_commission_sale'] != 0 ? formatCurrency($customer['e_wr_commission_sale']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_total_contract_quantity']) && $customer['e_total_contract_quantity'] != 0 ? formatCurrency($customer['e_total_contract_quantity']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_total_revenue_contract']) && $customer['e_total_revenue_contract'] != 0 ? formatCurrency($customer['e_total_revenue_contract']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_total_commission_sale_value']) && $customer['e_total_commission_sale_value'] != 0 ? formatCurrency($customer['e_total_commission_sale_value']) : '-') .'</td>';
                        $rows .= '</tr>';
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ hoàn thành</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_settlement_standard_value']) && $customer['per_settlement_standard_value'] != 0 ? formatCurrency($customer['per_settlement_standard_value'], 2) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_order_quantity']) && $customer['per_order_quantity'] != 0 ? formatCurrency($customer['per_order_quantity'], 2) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_order_quantity_value']) && $customer['per_order_quantity_value'] != 0 ? formatCurrency($customer['per_order_quantity_value'], 2) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_standard_sale']) && $customer['per_standard_sale'] != 0 ? formatCurrency($customer['per_standard_sale'], 2) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_service_quantity']) && $customer['per_service_quantity'] != 0 ? formatCurrency($customer['per_service_quantity'], 2) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_service_quantity_value']) && $customer['per_service_quantity_value'] != 0 ? formatCurrency($customer['per_service_quantity_value'], 2) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_service_standard_sale']) && $customer['per_service_standard_sale'] != 0 ? formatCurrency($customer['per_service_standard_sale'], 2) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_total_quantity']) && $customer['per_total_quantity'] != 0 ? formatCurrency($customer['per_total_quantity'], 2) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_total_quantity_value']) && $customer['per_total_quantity_value'] != 0 ? formatCurrency($customer['per_total_quantity_value'], 2) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_total_standard_sale']) && $customer['per_total_standard_sale'] != 0 ? formatCurrency($customer['per_total_standard_sale'], 2) : '-') .'</td>';
                        $rows .= '</tr>';
                    }
                }
            }
        } else {
            foreach ($data['data'] as $index => $employee) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $employee['name']). '</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Kế hoạch</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['settlement_standard_value'] ) && $employee['settlement_standard_value'] != 0 ? formatCurrency($employee['settlement_standard_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['order_quantity']) && $employee['order_quantity'] != 0 ? formatCurrency($employee['order_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['order_quantity_value']) && $employee['order_quantity_value'] != 0 ? formatCurrency($employee['order_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['standard_sale']) && $employee['standard_sale'] != 0 ? formatCurrency($employee['standard_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['service_quantity']) && $employee['service_quantity'] != 0 ? formatCurrency($employee['service_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['service_quantity_value']) && $employee['service_quantity_value'] != 0 ? formatCurrency($employee['service_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['service_standard_sale']) && $employee['service_standard_sale'] != 0 ? formatCurrency($employee['service_standard_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['total_quantity']) && $employee['total_quantity'] != 0 ? formatCurrency($employee['total_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['total_quantity_value']) && $employee['total_quantity_value'] != 0 ? formatCurrency($employee['total_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['total_standard_sale']) && $employee['total_standard_sale'] != 0 ? formatCurrency($employee['total_standard_sale']) : '-') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Thực hiện</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_commission_sale_settlement']) && $employee['e_commission_sale_settlement'] != 0 ? formatCurrency($employee['e_commission_sale_settlement']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_number_contract']) && $employee['e_number_contract'] != 0 ? formatCurrency($employee['e_number_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_revenue_contract']) && $employee['e_revenue_contract'] != 0 ? formatCurrency($employee['e_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_commission_sale']) && $employee['e_commission_sale'] != 0 ? formatCurrency($employee['e_commission_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_number_wr_contract']) && $employee['e_number_wr_contract'] != 0 ? formatCurrency($employee['e_number_wr_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_wr_revenue_contract']) && $employee['e_wr_revenue_contract'] != 0 ? formatCurrency($employee['e_wr_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_wr_commission_sale']) && $employee['e_wr_commission_sale'] != 0 ? formatCurrency($employee['e_wr_commission_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_total_contract_quantity']) && $employee['e_total_contract_quantity'] != 0 ? formatCurrency($employee['e_total_contract_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_total_revenue_contract']) && $employee['e_total_revenue_contract'] != 0 ? formatCurrency($employee['e_total_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_total_commission_sale_value']) && $employee['e_total_commission_sale_value'] != 0 ? formatCurrency($employee['e_total_commission_sale_value']) : '-') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ hoàn thành</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_settlement_standard_value']) && $employee['per_settlement_standard_value'] != 0 ? formatCurrency($employee['per_settlement_standard_value'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_order_quantity']) && $employee['per_order_quantity'] != 0 ? formatCurrency($employee['per_order_quantity'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_order_quantity_value']) && $employee['per_order_quantity_value'] != 0 ? formatCurrency($employee['per_order_quantity_value'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_standard_sale']) && $employee['per_standard_sale'] != 0 ? formatCurrency($employee['per_standard_sale'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_service_quantity']) && $employee['per_service_quantity'] != 0 ? formatCurrency($employee['per_service_quantity'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_service_quantity_value']) && $employee['per_service_quantity_value'] != 0 ? formatCurrency($employee['per_service_quantity_value'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_service_standard_sale']) && $employee['per_service_standard_sale'] != 0 ? formatCurrency($employee['per_service_standard_sale'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_total_quantity']) && $employee['per_total_quantity'] != 0 ? formatCurrency($employee['per_total_quantity'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_total_quantity_value']) && $employee['per_total_quantity_value'] != 0 ? formatCurrency($employee['per_total_quantity_value'], 2) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_total_standard_sale']) && $employee['per_total_standard_sale'] != 0 ? formatCurrency($employee['per_total_standard_sale'], 2) : '-') .'</b></td>';
                $rows .= '</tr>';
                foreach ($employee['customer'] as $customerindex => $customer) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($customerindex + 1) .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $customer['customer_code']).'-' . str_replace('&', ' &amp; ', $customer['customer_name']).'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;">Kế hoạch</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['settlement_standard_value']) && $customer['settlement_standard_value'] != 0 ? formatCurrency($customer['settlement_standard_value']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['order_quantity'] ) && $customer['order_quantity'] != 0 ? formatCurrency($customer['order_quantity']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['order_quantity_value']) && $customer['order_quantity_value'] != 0 ? formatCurrency($customer['order_quantity_value']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['standard_sale']) && $customer['standard_sale'] != 0 ? formatCurrency($customer['standard_sale']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['service_quantity']) && $customer['service_quantity'] != 0 ? formatCurrency($customer['service_quantity']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['service_quantity_value']) && $customer['service_quantity_value'] != 0 ? formatCurrency($customer['service_quantity_value']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['service_standard_sale']) && $customer['service_standard_sale'] != 0 ? formatCurrency($customer['service_standard_sale']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['total_quantity']) && $customer['total_quantity'] != 0 ? formatCurrency($customer['total_quantity']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['total_quantity_value']) && $customer['total_quantity_value'] != 0 ? formatCurrency($customer['total_quantity_value']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['total_standard_sale']) && $customer['total_standard_sale'] != 0 ? formatCurrency($customer['total_standard_sale']) : '-') .'</td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;">Thực hiện</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_commission_sale_settlement']) && $customer['e_commission_sale_settlement'] != 0 ? formatCurrency($customer['e_commission_sale_settlement']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_number_contract']) && $customer['e_number_contract'] != 0 ? formatCurrency($customer['e_number_contract']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_revenue_contract']) && $customer['e_revenue_contract'] != 0 ? formatCurrency($customer['e_revenue_contract']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_commission_sale']) && $customer['e_commission_sale'] != 0 ? formatCurrency($customer['e_commission_sale']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_number_wr_contract']) && $customer['e_number_wr_contract'] != 0 ? formatCurrency($customer['e_number_wr_contract']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_wr_revenue_contract']) && $customer['e_wr_revenue_contract'] != 0 ? formatCurrency($customer['e_wr_revenue_contract']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_wr_commission_sale']) && $customer['e_wr_commission_sale'] != 0 ? formatCurrency($customer['e_wr_commission_sale']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_total_contract_quantity']) && $customer['e_total_contract_quantity'] != 0 ? formatCurrency($customer['e_total_contract_quantity']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_total_revenue_contract']) && $customer['e_total_revenue_contract'] != 0 ? formatCurrency($customer['e_total_revenue_contract']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_total_commission_sale_value']) && $customer['e_total_commission_sale_value'] != 0 ? formatCurrency($customer['e_total_commission_sale_value']) : '-') .'</td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ hoàn thành</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_settlement_standard_value']) && $customer['per_settlement_standard_value'] != 0 ? formatCurrency($customer['per_settlement_standard_value'], 2) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_order_quantity']) && $customer['per_order_quantity'] != 0 ? formatCurrency($customer['per_order_quantity'], 2) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_order_quantity_value']) && $customer['per_order_quantity_value'] != 0 ? formatCurrency($customer['per_order_quantity_value'], 2) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_standard_sale']) && $customer['per_standard_sale'] != 0 ? formatCurrency($customer['per_standard_sale'], 2) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_service_quantity']) && $customer['per_service_quantity'] != 0 ? formatCurrency($customer['per_service_quantity'], 2) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_service_quantity_value']) && $customer['per_service_quantity_value'] != 0 ? formatCurrency($customer['per_service_quantity_value'], 2) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_service_standard_sale']) && $customer['per_service_standard_sale'] != 0 ? formatCurrency($customer['per_service_standard_sale'], 2) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_total_quantity']) && $customer['per_total_quantity'] != 0 ? formatCurrency($customer['per_total_quantity'], 2) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_total_quantity_value']) && $customer['per_total_quantity_value'] != 0 ? formatCurrency($customer['per_total_quantity_value'], 2) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_total_standard_sale']) && $customer['per_total_standard_sale'] != 0 ? formatCurrency($customer['per_total_standard_sale'], 2) : '-') .'</td>';
                    $rows .= '</tr>';
                }
            }
        }


        $result = '<table style="width: 100%; table-layout: auto; font-size: 14px;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 300px" rowspan="2"><b>Khách hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>Chỉ tiêu</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>Doanh số tiêu chuẩn</b></td>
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
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['per_settlement_standard_value']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['per_order_quantity']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['per_order_quantity_value']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['per_standard_sale']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['per_service_quantity']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['per_service_quantity_value']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['per_service_standard_sale']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['per_total_quantity']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['per_total_quantity_value']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['per_total_standard_sale']) .'</b></td>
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
        if ($permissions['is_all_company'] || $permissions['is_company']) {
            foreach ($data['data'] as $index => $group) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $group['name']). '</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Kế hoạch</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['settlement_standard_value'] ) && $group['settlement_standard_value'] != 0 ? ($group['settlement_standard_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['order_quantity']) && $group['order_quantity'] != 0 ? ($group['order_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['order_quantity_value']) && $group['order_quantity_value'] != 0 ? ($group['order_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['standard_sale']) && $group['standard_sale'] != 0 ? ($group['standard_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['service_quantity']) && $group['service_quantity'] != 0 ? ($group['service_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['service_quantity_value']) && $group['service_quantity_value'] != 0 ? ($group['service_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['service_standard_sale']) && $group['service_standard_sale'] != 0 ? ($group['service_standard_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['total_quantity']) && $group['total_quantity'] != 0 ? ($group['total_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['total_quantity_value']) && $group['total_quantity_value'] != 0 ? ($group['total_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['total_standard_sale']) && $group['total_standard_sale'] != 0 ? ($group['total_standard_sale']) : '-') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Thực hiện</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['e_commission_sale_settlement']) && $group['e_commission_sale_settlement'] != 0 ? ($group['e_commission_sale_settlement']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['e_number_contract']) && $group['e_number_contract'] != 0 ? ($group['e_number_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['e_revenue_contract']) && $group['e_revenue_contract'] != 0 ? ($group['e_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['e_commission_sale']) && $group['e_commission_sale'] != 0 ? ($group['e_commission_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['e_number_wr_contract']) && $group['e_number_wr_contract'] != 0 ? ($group['e_number_wr_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['e_wr_revenue_contract']) && $group['e_wr_revenue_contract'] != 0 ? ($group['e_wr_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['e_wr_commission_sale']) && $group['e_wr_commission_sale'] != 0 ? ($group['e_wr_commission_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['e_total_contract_quantity']) && $group['e_total_contract_quantity'] != 0 ? ($group['e_total_contract_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['e_total_revenue_contract']) && $group['e_total_revenue_contract'] != 0 ? ($group['e_total_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['e_total_commission_sale_value']) && $group['e_total_commission_sale_value'] != 0 ? ($group['e_total_commission_sale_value']) : '-') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ hoàn thành</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['per_settlement_standard_value']) && $group['per_settlement_standard_value'] != 0 ? ($group['per_settlement_standard_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['per_order_quantity']) && $group['per_order_quantity'] != 0 ? ($group['per_order_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['per_order_quantity_value']) && $group['per_order_quantity_value'] != 0 ? ($group['per_order_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['per_standard_sale']) && $group['per_standard_sale'] != 0 ? ($group['per_standard_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['per_service_quantity']) && $group['per_service_quantity'] != 0 ? ($group['per_service_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['per_service_quantity_value']) && $group['per_service_quantity_value'] != 0 ? ($group['per_service_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['per_service_standard_sale']) && $group['per_service_standard_sale'] != 0 ? ($group['per_service_standard_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['per_total_quantity']) && $group['per_total_quantity'] != 0 ? ($group['per_total_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['per_total_quantity_value']) && $group['per_total_quantity_value'] != 0 ? ($group['per_total_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($group['per_total_standard_sale']) && $group['per_total_standard_sale'] != 0 ? ($group['per_total_standard_sale']) : '-') .'</b></td>';
                $rows .= '</tr>';
                foreach ($group['department'] as $departmentindex => $department) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;" rowspan="3"><b>'. ($index + 1) .'.'. ($departmentindex + 1) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $department['name']).'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Kế hoạch</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['settlement_standard_value']) && $department['settlement_standard_value'] != 0 ? ($department['settlement_standard_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['order_quantity']) && $department['order_quantity'] != 0 ? ($department['order_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['order_quantity_value']) && $department['order_quantity_value'] != 0 ? ($department['order_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['standard_sale']) && $department['standard_sale'] != 0 ? ($department['standard_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['service_quantity']) && $department['service_quantity'] != 0 ? ($department['service_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['service_quantity_value']) && $department['service_quantity_value'] != 0 ? ($department['service_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['service_standard_sale']) && $department['service_standard_sale'] != 0 ? ($department['service_standard_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_quantity'] ) && $department['total_quantity'] != 0 ? ($department['total_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_quantity_value']) && $department['total_quantity_value'] != 0 ? ($department['total_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['total_standard_sale']) && $department['total_standard_sale'] != 0 ? ($department['total_standard_sale']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Thực hiện</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_commission_sale_settlement']) && $department['e_commission_sale_settlement'] != 0 ? ($department['e_commission_sale_settlement']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_contract']) && $department['e_number_contract'] != 0 ? ($department['e_number_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_revenue_contract']) && $department['e_revenue_contract'] != 0 ? ($department['e_revenue_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_commission_sale']) && $department['e_commission_sale'] != 0 ? ($department['e_commission_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_number_wr_contract']) && $department['e_number_wr_contract'] != 0 ? ($department['e_number_wr_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_wr_revenue_contract'] ) && $department['e_wr_revenue_contract'] != 0 ? ($department['e_wr_revenue_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_wr_commission_sale']) && $department['e_wr_commission_sale'] != 0 ? ($department['e_wr_commission_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_contract_quantity']) && $department['e_total_contract_quantity'] != 0 ? ($department['e_total_contract_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_revenue_contract']) && $department['e_total_revenue_contract'] != 0 ? ($department['e_total_revenue_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['e_total_commission_sale_value']) && $department['e_total_commission_sale_value'] != 0 ? ($department['e_total_commission_sale_value']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ hoàn thành</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_settlement_standard_value']) && $department['per_settlement_standard_value'] != 0 ? ($department['per_settlement_standard_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_order_quantity']) && $department['per_order_quantity'] != 0 ? ($department['per_order_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_order_quantity_value'] ) && $department['per_order_quantity_value'] != 0 ? ($department['per_order_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_standard_sale']) && $department['per_standard_sale'] != 0 ? ($department['per_standard_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_quantity']) && $department['per_service_quantity'] != 0 ? ($department['per_service_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_quantity_value']) && $department['per_service_quantity_value'] != 0 ? ($department['per_service_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_standard_sale']) && $department['per_service_standard_sale'] != 0 ? ($department['per_service_standard_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_quantity']) && $department['per_total_quantity'] != 0 ? ($department['per_total_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_quantity_value']) && $department['per_total_quantity_value'] != 0 ? ($department['per_total_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_standard_sale'] ) && $department['per_total_standard_sale'] != 0 ? ($department['per_total_standard_sale']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    foreach ($department['employee'] as $employeeIndex => $employee) {
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. ($index + 1) .'.'. ($departmentindex + 1) .'.'. ($employeeIndex + 1) .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $employee['fullname']). '</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Kế hoạch</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['settlement_standard_value']) && $employee['settlement_standard_value'] != 0 ? ($employee['settlement_standard_value']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['order_quantity']) && $employee['order_quantity'] != 0 ? ($employee['order_quantity']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['order_quantity_value']) && $employee['order_quantity_value'] != 0 ? ($employee['order_quantity_value']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['standard_sale']) && $employee['standard_sale'] != 0 ? ($employee['standard_sale']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['service_quantity']) && $employee['service_quantity'] != 0 ? ($employee['service_quantity']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['service_quantity_value']) && $employee['service_quantity_value'] != 0 ? ($employee['service_quantity_value']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['service_standard_sale']) && $employee['service_standard_sale'] != 0 ? ($employee['service_standard_sale']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['total_quantity']) && $employee['total_quantity'] != 0 ? ($employee['total_quantity']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['total_quantity_value']) && $employee['total_quantity_value'] != 0 ? ($employee['total_quantity_value']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['total_standard_sale']) && $employee['total_standard_sale'] != 0 ? ($employee['total_standard_sale']) : '-') .'</b></td>';
                        $rows .= '</tr>';
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Thực hiện</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_commission_sale_settlement']) && $employee['e_commission_sale_settlement'] != 0 ? ($employee['e_commission_sale_settlement']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_number_contract']) && $employee['e_number_contract'] != 0 ? ($employee['e_number_contract']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_revenue_contract']) && $employee['e_revenue_contract'] != 0 ? ($employee['e_revenue_contract']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_commission_sale']) && $employee['e_commission_sale'] != 0 ? ($employee['e_commission_sale']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_number_wr_contract'] ) && $employee['e_number_wr_contract'] != 0 ? ($employee['e_number_wr_contract']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_wr_revenue_contract']) && $employee['e_wr_revenue_contract'] != 0 ? ($employee['e_wr_revenue_contract']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_wr_commission_sale']) && $employee['e_wr_commission_sale'] != 0 ? ($employee['e_wr_commission_sale']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_total_contract_quantity']) && $employee['e_total_contract_quantity'] != 0 ? ($employee['e_total_contract_quantity']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_total_revenue_contract']) && $employee['e_total_revenue_contract'] != 0 ? ($employee['e_total_revenue_contract']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_total_commission_sale_value']) && $employee['e_total_commission_sale_value'] != 0 ? ($employee['e_total_commission_sale_value']) : '-') .'</b></td>';
                        $rows .= '</tr>';
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ hoàn thành</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_settlement_standard_value']) && $employee['per_settlement_standard_value'] != 0 ? ($employee['per_settlement_standard_value']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_order_quantity']) && $employee['per_order_quantity'] != 0 ? ($employee['per_order_quantity']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_order_quantity_value']) && $employee['per_order_quantity_value'] != 0 ? ($employee['per_order_quantity_value']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_standard_sale']) && $employee['per_standard_sale'] != 0 ? ($employee['per_standard_sale']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_service_quantity']) && $employee['per_service_quantity'] != 0 ? ($employee['per_service_quantity']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_service_quantity_value']) && $employee['per_service_quantity_value'] != 0 ? ($employee['per_service_quantity_value']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_service_standard_sale']) && $employee['per_service_standard_sale'] != 0 ? ($employee['per_service_standard_sale']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_total_quantity']) && $employee['per_total_quantity'] != 0 ? ($employee['per_total_quantity']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_total_quantity_value']) && $employee['per_total_quantity_value'] != 0 ? ($employee['per_total_quantity_value']) : '-') .'</b></td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_total_standard_sale']) && $employee['per_total_standard_sale'] != 0 ? ($employee['per_total_standard_sale']) : '-') .'</b></td>';
                        $rows .= '</tr>';
                        foreach ($employee['customer'] as $customerindex => $customer) {
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($index + 1) .'.'. ($departmentindex + 1) .'.'. ($employeeIndex + 1) .'.'. ($customerindex + 1) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $customer['customer_code']).'-' . str_replace('&', ' &amp; ', $customer['customer_name']).'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">Kế hoạch</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['settlement_standard_value']) && $customer['settlement_standard_value'] != 0 ? ($customer['settlement_standard_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['order_quantity'] ) && $customer['order_quantity'] != 0 ? ($customer['order_quantity']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['order_quantity_value']) && $customer['order_quantity_value'] != 0 ? ($customer['order_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['standard_sale']) && $customer['standard_sale'] != 0 ? ($customer['standard_sale']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['service_quantity']) && $customer['service_quantity'] != 0 ? ($customer['service_quantity']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['service_quantity_value']) && $customer['service_quantity_value'] != 0 ? ($customer['service_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['service_standard_sale']) && $customer['service_standard_sale'] != 0 ? ($customer['service_standard_sale']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['total_quantity']) && $customer['total_quantity'] != 0 ? ($customer['total_quantity']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['total_quantity_value']) && $customer['total_quantity_value'] != 0 ? ($customer['total_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['total_standard_sale']) && $customer['total_standard_sale'] != 0 ? ($customer['total_standard_sale']) : '-') .'</td>';
                            $rows .= '</tr>';
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">Thực hiện</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_commission_sale_settlement']) && $customer['e_commission_sale_settlement'] != 0 ? ($customer['e_commission_sale_settlement']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_number_contract']) && $customer['e_number_contract'] != 0 ? ($customer['e_number_contract']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_revenue_contract']) && $customer['e_revenue_contract'] != 0 ? ($customer['e_revenue_contract']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_commission_sale']) && $customer['e_commission_sale'] != 0 ? ($customer['e_commission_sale']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_number_wr_contract']) && $customer['e_number_wr_contract'] != 0 ? ($customer['e_number_wr_contract']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_wr_revenue_contract']) && $customer['e_wr_revenue_contract'] != 0 ? ($customer['e_wr_revenue_contract']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_wr_commission_sale']) && $customer['e_wr_commission_sale'] != 0 ? ($customer['e_wr_commission_sale']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_total_contract_quantity']) && $customer['e_total_contract_quantity'] != 0 ? ($customer['e_total_contract_quantity']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_total_revenue_contract']) && $customer['e_total_revenue_contract'] != 0 ? ($customer['e_total_revenue_contract']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_total_commission_sale_value']) && $customer['e_total_commission_sale_value'] != 0 ? ($customer['e_total_commission_sale_value']) : '-') .'</td>';
                            $rows .= '</tr>';
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ hoàn thành</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_settlement_standard_value']) && $customer['per_settlement_standard_value'] != 0 ? ($customer['per_settlement_standard_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_order_quantity']) && $customer['per_order_quantity'] != 0 ? ($customer['per_order_quantity']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_order_quantity_value']) && $customer['per_order_quantity_value'] != 0 ? ($customer['per_order_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_standard_sale']) && $customer['per_standard_sale'] != 0 ? ($customer['per_standard_sale']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_service_quantity']) && $customer['per_service_quantity'] != 0 ? ($customer['per_service_quantity']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_service_quantity_value']) && $customer['per_service_quantity_value'] != 0 ? ($customer['per_service_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_service_standard_sale']) && $customer['per_service_standard_sale'] != 0 ? ($customer['per_service_standard_sale']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_total_quantity']) && $customer['per_total_quantity'] != 0 ? ($customer['per_total_quantity']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_total_quantity_value']) && $customer['per_total_quantity_value'] != 0 ? ($customer['per_total_quantity_value']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_total_standard_sale']) && $customer['per_total_standard_sale'] != 0 ? ($customer['per_total_standard_sale']) : '-') .'</td>';
                            $rows .= '</tr>';
                        }
                    }
                }
            }
        } else if ($permissions['is_department'] || $permissions['is_part']) {
            foreach ($data['data'] as $index => $department) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $department['name']). '</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Kế hoạch</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['settlement_standard_value'] ) && $department['settlement_standard_value'] != 0 ? ($department['settlement_standard_value']) : '-') .'</b></td>';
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
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_settlement_standard_value']) && $department['per_settlement_standard_value'] != 0 ? ($department['per_settlement_standard_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_order_quantity']) && $department['per_order_quantity'] != 0 ? ($department['per_order_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_order_quantity_value']) && $department['per_order_quantity_value'] != 0 ? ($department['per_order_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_standard_sale']) && $department['per_standard_sale'] != 0 ? ($department['per_standard_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_quantity']) && $department['per_service_quantity'] != 0 ? ($department['per_service_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_quantity_value']) && $department['per_service_quantity_value'] != 0 ? ($department['per_service_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_service_standard_sale']) && $department['per_service_standard_sale'] != 0 ? ($department['per_service_standard_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_quantity']) && $department['per_total_quantity'] != 0 ? ($department['per_total_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_quantity_value']) && $department['per_total_quantity_value'] != 0 ? ($department['per_total_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($department['per_total_standard_sale']) && $department['per_total_standard_sale'] != 0 ? ($department['per_total_standard_sale']) : '-') .'</b></td>';
                $rows .= '</tr>';
                foreach ($department['employee'] as $employeeIndex => $employee) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. ($employeeIndex + 1) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $employee['fullname']). '</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Kế hoạch</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['settlement_standard_value']) && $employee['settlement_standard_value'] != 0 ? ($employee['settlement_standard_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['order_quantity']) && $employee['order_quantity'] != 0 ? ($employee['order_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['order_quantity_value']) && $employee['order_quantity_value'] != 0 ? ($employee['order_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['standard_sale']) && $employee['standard_sale'] != 0 ? ($employee['standard_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['service_quantity']) && $employee['service_quantity'] != 0 ? ($employee['service_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['service_quantity_value']) && $employee['service_quantity_value'] != 0 ? ($employee['service_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['service_standard_sale']) && $employee['service_standard_sale'] != 0 ? ($employee['service_standard_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['total_quantity']) && $employee['total_quantity'] != 0 ? ($employee['total_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['total_quantity_value']) && $employee['total_quantity_value'] != 0 ? ($employee['total_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['total_standard_sale']) && $employee['total_standard_sale'] != 0 ? ($employee['total_standard_sale']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Thực hiện</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_commission_sale_settlement']) && $employee['e_commission_sale_settlement'] != 0 ? ($employee['e_commission_sale_settlement']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_number_contract']) && $employee['e_number_contract'] != 0 ? ($employee['e_number_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_revenue_contract']) && $employee['e_revenue_contract'] != 0 ? ($employee['e_revenue_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_commission_sale']) && $employee['e_commission_sale'] != 0 ? ($employee['e_commission_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_number_wr_contract'] ) && $employee['e_number_wr_contract'] != 0 ? ($employee['e_number_wr_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_wr_revenue_contract']) && $employee['e_wr_revenue_contract'] != 0 ? ($employee['e_wr_revenue_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_wr_commission_sale']) && $employee['e_wr_commission_sale'] != 0 ? ($employee['e_wr_commission_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_total_contract_quantity']) && $employee['e_total_contract_quantity'] != 0 ? ($employee['e_total_contract_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_total_revenue_contract']) && $employee['e_total_revenue_contract'] != 0 ? ($employee['e_total_revenue_contract']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_total_commission_sale_value']) && $employee['e_total_commission_sale_value'] != 0 ? ($employee['e_total_commission_sale_value']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ hoàn thành</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_settlement_standard_value']) && $employee['per_settlement_standard_value'] != 0 ? ($employee['per_settlement_standard_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_order_quantity']) && $employee['per_order_quantity'] != 0 ? ($employee['per_order_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_order_quantity_value']) && $employee['per_order_quantity_value'] != 0 ? ($employee['per_order_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_standard_sale']) && $employee['per_standard_sale'] != 0 ? ($employee['per_standard_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_service_quantity']) && $employee['per_service_quantity'] != 0 ? ($employee['per_service_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_service_quantity_value']) && $employee['per_service_quantity_value'] != 0 ? ($employee['per_service_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_service_standard_sale']) && $employee['per_service_standard_sale'] != 0 ? ($employee['per_service_standard_sale']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_total_quantity']) && $employee['per_total_quantity'] != 0 ? ($employee['per_total_quantity']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_total_quantity_value']) && $employee['per_total_quantity_value'] != 0 ? ($employee['per_total_quantity_value']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_total_standard_sale']) && $employee['per_total_standard_sale'] != 0 ? ($employee['per_total_standard_sale']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    foreach ($employee['customer'] as $customerindex => $customer) {
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($employeeIndex + 1) .'.'. ($customerindex + 1) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $customer['customer_code']).'-' . str_replace('&', ' &amp; ', $customer['customer_name']).'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">Kế hoạch</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['settlement_standard_value']) && $customer['settlement_standard_value'] != 0 ? ($customer['settlement_standard_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['order_quantity'] ) && $customer['order_quantity'] != 0 ? ($customer['order_quantity']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['order_quantity_value']) && $customer['order_quantity_value'] != 0 ? ($customer['order_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['standard_sale']) && $customer['standard_sale'] != 0 ? ($customer['standard_sale']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['service_quantity']) && $customer['service_quantity'] != 0 ? ($customer['service_quantity']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['service_quantity_value']) && $customer['service_quantity_value'] != 0 ? ($customer['service_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['service_standard_sale']) && $customer['service_standard_sale'] != 0 ? ($customer['service_standard_sale']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['total_quantity']) && $customer['total_quantity'] != 0 ? ($customer['total_quantity']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['total_quantity_value']) && $customer['total_quantity_value'] != 0 ? ($customer['total_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['total_standard_sale']) && $customer['total_standard_sale'] != 0 ? ($customer['total_standard_sale']) : '-') .'</td>';
                        $rows .= '</tr>';
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">Thực hiện</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_commission_sale_settlement']) && $customer['e_commission_sale_settlement'] != 0 ? ($customer['e_commission_sale_settlement']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_number_contract']) && $customer['e_number_contract'] != 0 ? ($customer['e_number_contract']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_revenue_contract']) && $customer['e_revenue_contract'] != 0 ? ($customer['e_revenue_contract']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_commission_sale']) && $customer['e_commission_sale'] != 0 ? ($customer['e_commission_sale']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_number_wr_contract']) && $customer['e_number_wr_contract'] != 0 ? ($customer['e_number_wr_contract']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_wr_revenue_contract']) && $customer['e_wr_revenue_contract'] != 0 ? ($customer['e_wr_revenue_contract']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_wr_commission_sale']) && $customer['e_wr_commission_sale'] != 0 ? ($customer['e_wr_commission_sale']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_total_contract_quantity']) && $customer['e_total_contract_quantity'] != 0 ? ($customer['e_total_contract_quantity']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_total_revenue_contract']) && $customer['e_total_revenue_contract'] != 0 ? ($customer['e_total_revenue_contract']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_total_commission_sale_value']) && $customer['e_total_commission_sale_value'] != 0 ? ($customer['e_total_commission_sale_value']) : '-') .'</td>';
                        $rows .= '</tr>';
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ hoàn thành</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_settlement_standard_value']) && $customer['per_settlement_standard_value'] != 0 ? ($customer['per_settlement_standard_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_order_quantity']) && $customer['per_order_quantity'] != 0 ? ($customer['per_order_quantity']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_order_quantity_value']) && $customer['per_order_quantity_value'] != 0 ? ($customer['per_order_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_standard_sale']) && $customer['per_standard_sale'] != 0 ? ($customer['per_standard_sale']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_service_quantity']) && $customer['per_service_quantity'] != 0 ? ($customer['per_service_quantity']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_service_quantity_value']) && $customer['per_service_quantity_value'] != 0 ? ($customer['per_service_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_service_standard_sale']) && $customer['per_service_standard_sale'] != 0 ? ($customer['per_service_standard_sale']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_total_quantity']) && $customer['per_total_quantity'] != 0 ? ($customer['per_total_quantity']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_total_quantity_value']) && $customer['per_total_quantity_value'] != 0 ? ($customer['per_total_quantity_value']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_total_standard_sale']) && $customer['per_total_standard_sale'] != 0 ? ($customer['per_total_standard_sale']) : '-') .'</td>';
                        $rows .= '</tr>';
                    }
                }
            }
        } else {
            foreach ($data['data'] as $index => $employee) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $employee['name']). '</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Kế hoạch</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['settlement_standard_value'] ) && $employee['settlement_standard_value'] != 0 ? ($employee['settlement_standard_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['order_quantity']) && $employee['order_quantity'] != 0 ? ($employee['order_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['order_quantity_value']) && $employee['order_quantity_value'] != 0 ? ($employee['order_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['standard_sale']) && $employee['standard_sale'] != 0 ? ($employee['standard_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['service_quantity']) && $employee['service_quantity'] != 0 ? ($employee['service_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['service_quantity_value']) && $employee['service_quantity_value'] != 0 ? ($employee['service_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['service_standard_sale']) && $employee['service_standard_sale'] != 0 ? ($employee['service_standard_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['total_quantity']) && $employee['total_quantity'] != 0 ? ($employee['total_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['total_quantity_value']) && $employee['total_quantity_value'] != 0 ? ($employee['total_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['total_standard_sale']) && $employee['total_standard_sale'] != 0 ? ($employee['total_standard_sale']) : '-') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Thực hiện</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_commission_sale_settlement']) && $employee['e_commission_sale_settlement'] != 0 ? ($employee['e_commission_sale_settlement']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_number_contract']) && $employee['e_number_contract'] != 0 ? ($employee['e_number_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_revenue_contract']) && $employee['e_revenue_contract'] != 0 ? ($employee['e_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_commission_sale']) && $employee['e_commission_sale'] != 0 ? ($employee['e_commission_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_number_wr_contract']) && $employee['e_number_wr_contract'] != 0 ? ($employee['e_number_wr_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_wr_revenue_contract']) && $employee['e_wr_revenue_contract'] != 0 ? ($employee['e_wr_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_wr_commission_sale']) && $employee['e_wr_commission_sale'] != 0 ? ($employee['e_wr_commission_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_total_contract_quantity']) && $employee['e_total_contract_quantity'] != 0 ? ($employee['e_total_contract_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_total_revenue_contract']) && $employee['e_total_revenue_contract'] != 0 ? ($employee['e_total_revenue_contract']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['e_total_commission_sale_value']) && $employee['e_total_commission_sale_value'] != 0 ? ($employee['e_total_commission_sale_value']) : '-') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ hoàn thành</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_settlement_standard_value']) && $employee['per_settlement_standard_value'] != 0 ? ($employee['per_settlement_standard_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_order_quantity']) && $employee['per_order_quantity'] != 0 ? ($employee['per_order_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_order_quantity_value']) && $employee['per_order_quantity_value'] != 0 ? ($employee['per_order_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_standard_sale']) && $employee['per_standard_sale'] != 0 ? ($employee['per_standard_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_service_quantity']) && $employee['per_service_quantity'] != 0 ? ($employee['per_service_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_service_quantity_value']) && $employee['per_service_quantity_value'] != 0 ? ($employee['per_service_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_service_standard_sale']) && $employee['per_service_standard_sale'] != 0 ? ($employee['per_service_standard_sale']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_total_quantity']) && $employee['per_total_quantity'] != 0 ? ($employee['per_total_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_total_quantity_value']) && $employee['per_total_quantity_value'] != 0 ? ($employee['per_total_quantity_value']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($employee['per_total_standard_sale']) && $employee['per_total_standard_sale'] != 0 ? ($employee['per_total_standard_sale']) : '-') .'</b></td>';
                $rows .= '</tr>';
                foreach ($employee['customer'] as $customerindex => $customer) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($customerindex + 1) .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $customer['customer_code']).'-' . str_replace('&', ' &amp; ', $customer['customer_name']).'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;">Kế hoạch</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['settlement_standard_value']) && $customer['settlement_standard_value'] != 0 ? ($customer['settlement_standard_value']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['order_quantity'] ) && $customer['order_quantity'] != 0 ? ($customer['order_quantity']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['order_quantity_value']) && $customer['order_quantity_value'] != 0 ? ($customer['order_quantity_value']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['standard_sale']) && $customer['standard_sale'] != 0 ? ($customer['standard_sale']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['service_quantity']) && $customer['service_quantity'] != 0 ? ($customer['service_quantity']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['service_quantity_value']) && $customer['service_quantity_value'] != 0 ? ($customer['service_quantity_value']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['service_standard_sale']) && $customer['service_standard_sale'] != 0 ? ($customer['service_standard_sale']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['total_quantity']) && $customer['total_quantity'] != 0 ? ($customer['total_quantity']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['total_quantity_value']) && $customer['total_quantity_value'] != 0 ? ($customer['total_quantity_value']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['total_standard_sale']) && $customer['total_standard_sale'] != 0 ? ($customer['total_standard_sale']) : '-') .'</td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;">Thực hiện</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_commission_sale_settlement']) && $customer['e_commission_sale_settlement'] != 0 ? ($customer['e_commission_sale_settlement']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_number_contract']) && $customer['e_number_contract'] != 0 ? ($customer['e_number_contract']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_revenue_contract']) && $customer['e_revenue_contract'] != 0 ? ($customer['e_revenue_contract']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_commission_sale']) && $customer['e_commission_sale'] != 0 ? ($customer['e_commission_sale']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_number_wr_contract']) && $customer['e_number_wr_contract'] != 0 ? ($customer['e_number_wr_contract']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_wr_revenue_contract']) && $customer['e_wr_revenue_contract'] != 0 ? ($customer['e_wr_revenue_contract']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_wr_commission_sale']) && $customer['e_wr_commission_sale'] != 0 ? ($customer['e_wr_commission_sale']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_total_contract_quantity']) && $customer['e_total_contract_quantity'] != 0 ? ($customer['e_total_contract_quantity']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_total_revenue_contract']) && $customer['e_total_revenue_contract'] != 0 ? ($customer['e_total_revenue_contract']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['e_total_commission_sale_value']) && $customer['e_total_commission_sale_value'] != 0 ? ($customer['e_total_commission_sale_value']) : '-') .'</td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ hoàn thành</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_settlement_standard_value']) && $customer['per_settlement_standard_value'] != 0 ? ($customer['per_settlement_standard_value']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_order_quantity']) && $customer['per_order_quantity'] != 0 ? ($customer['per_order_quantity']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_order_quantity_value']) && $customer['per_order_quantity_value'] != 0 ? ($customer['per_order_quantity_value']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_standard_sale']) && $customer['per_standard_sale'] != 0 ? ($customer['per_standard_sale']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_service_quantity']) && $customer['per_service_quantity'] != 0 ? ($customer['per_service_quantity']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_service_quantity_value']) && $customer['per_service_quantity_value'] != 0 ? ($customer['per_service_quantity_value']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_service_standard_sale']) && $customer['per_service_standard_sale'] != 0 ? ($customer['per_service_standard_sale']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_total_quantity']) && $customer['per_total_quantity'] != 0 ? ($customer['per_total_quantity']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_total_quantity_value']) && $customer['per_total_quantity_value'] != 0 ? ($customer['per_total_quantity_value']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($customer['per_total_standard_sale']) && $customer['per_total_standard_sale'] != 0 ? ($customer['per_total_standard_sale']) : '-') .'</td>';
                    $rows .= '</tr>';
                }
            }
        }


        $result = '<table style="width: 100%; table-layout: auto; font-size: 14px;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 300px" rowspan="2"><b>Khách hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>Chỉ tiêu</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>Doanh số tiêu chuẩn</b></td>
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
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_settlement_standard_value']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_order_quantity']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_order_quantity_value']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_standard_sale']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_service_quantity']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_service_quantity_value']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_service_standard_sale']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_total_quantity']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_total_quantity_value']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['per_total_standard_sale']) .'</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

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
                // Lấy SL khách hàng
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
                $item['e_number_contract_ary'] = [];
                $item['e_number_wr_contract_ary'] = [];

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
                $item['e_commission_sale_settlement'] =  0;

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

                // Lấy SL khách hàng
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

    public static function getDataFollowGroup($data, $commissionSaleSettlementGroupCustomer, $commissionSaleSettlementCustomer, $commissionSaleSettlementDepartment, $commissionSaleSettlementEmployee, $group = null, $department = null, $employee = null) {
        $result = [
            'groupData' => [],
            'employeeData' => [],
            'departmentData' => []
        ];
        foreach ($data as $item) {
            $commissionSaleSettlement = $commissionSaleSettlementCustomer
                    ->where('customer_group_id', $item['customer_group_id'])
                    ->where('customer_id', $item['customer_id'])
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
                // Tạo key nhóm dựa trên customer_group_id, department_id
                $groupKey = $item['customer_group_id'] .  '-' . $item['department_id'];
                
                if (!array_key_exists($groupKey, $result['departmentData'])) {
                    $commissionSaleSettlement = $commissionSaleSettlementDepartment
                        ->where('customer_group_id', $item['customer_group_id'])
                        ->where('department_id', $item['department_id'])
                        ->first();
                    // Nếu chưa tồn tại, thêm mới vào grouped
                    $result['departmentData'][$groupKey] = [
                        "customer_group_name" => $item['customer_group_name'],
                        "customer_group_id" => $item['customer_group_id'],
                        "department_id" => $item['department_id'],
                        "name" => $item['name'],
                        "e_number_contract_ary" => array_filter($item['e_number_contract_ary'] ?? []),
                        "e_number_wr_contract_ary" => array_filter($item['e_number_wr_contract_ary'] ?? []),
                        "e_commission_sale" => (float)$item['e_commission_sale'],
                        "e_revenue_contract" => (float)$item['e_revenue_contract'],
                        "e_wr_commission_sale" => (float)($item['e_wr_commission_sale'] ?? 0),
                        "e_wr_revenue_contract" => (float)($item['e_wr_revenue_contract'] ?? 0),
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
                        "customer_group_id" => $existing['customer_group_id'],
                        "customer_group_name" => $existing['customer_group_name'],
                        "department_id" => $existing['department_id'],
                        "name" => $existing['name'],
                        "e_number_contract_ary" => array_unique(array_merge($existing['e_number_contract_ary'], array_filter($item['e_number_contract_ary']))),
                        "e_commission_sale" => $existing['e_commission_sale'] + (float)$item['e_commission_sale'],
                        "e_revenue_contract" => $existing['e_revenue_contract'] + (float)$item['e_revenue_contract'],
                        "e_number_wr_contract_ary" => array_unique(array_merge($existing['e_number_wr_contract_ary'], array_filter($item['e_number_wr_contract_ary'] ?? []))),
                        "e_wr_commission_sale" => $existing['e_wr_commission_sale'] + (float)($item['e_wr_commission_sale'] ?? 0),
                        "e_wr_revenue_contract" => $existing['e_wr_revenue_contract'] + (float)($item['e_wr_revenue_contract'] ?? 0),
                        "e_settlement_contract_ary" => $existing['e_settlement_contract_ary'],
                        "e_commission_sale_settlement" => $existing['e_commission_sale_settlement'],
                    ];
                }
            }

            if ($employee) {
                // Tạo key nhóm dựa trên customer_group_id, customer_id
                $groupKey = $item['customer_group_id'] .  '-' . $item['department_id'] . '-' . $item['created_by'];
                if (!array_key_exists($groupKey, $result['employeeData'])) {
                    $commissionSaleSettlement = $commissionSaleSettlementEmployee
                        ->where('customer_group_id', $item['customer_group_id'])
                        ->where('department_id', $item['department_id'])
                        ->where('created_by', $item['created_by'])
                        ->first();
                    // Nếu chưa tồn tại, thêm mới vào grouped
                    $result['employeeData'][$groupKey] = [
                        "customer_group_name" => $item['customer_group_name'],
                        "customer_group_id" => $item['customer_group_id'],
                        "department_id" => $item['department_id'],
                        "name" => $item['name'],
                        "created_by" => $item['created_by'],
                        "fullname" => $item['fullname'],
                        "e_number_contract_ary" => array_filter($item['e_number_contract_ary'] ?? []),
                        "e_number_wr_contract_ary" => array_filter($item['e_number_wr_contract_ary'] ?? []),
                        "e_commission_sale" => (float)$item['e_commission_sale'],
                        "e_revenue_contract" => (float)$item['e_revenue_contract'],
                        "e_wr_commission_sale" => (float)($item['e_wr_commission_sale'] ?? 0),
                        "e_wr_revenue_contract" => (float)($item['e_wr_revenue_contract'] ?? 0),
                    ];
                    if($commissionSaleSettlement) {
                        $result['employeeData'][$groupKey]['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary);
                        $result['employeeData'][$groupKey]['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
                    } else {
                        $result['employeeData'][$groupKey]['e_settlement_contract_ary'] = [];
                        $result['employeeData'][$groupKey]['e_commission_sale_settlement'] = 0;
                    }
                } else {
                    // Nếu đã tồn tại, gộp dữ liệu
                    $existing = $result['employeeData'][$groupKey];
    
                    $result['employeeData'][$groupKey] = [
                        "customer_group_id" => $existing['customer_group_id'],
                        "customer_group_name" => $existing['customer_group_name'],
                        "department_id" => $existing['department_id'],
                        "name" => $existing['name'],
                        "created_by" => $existing['created_by'],
                        "fullname" => $existing['fullname'],
                        "e_number_contract_ary" => array_unique(array_merge($existing['e_number_contract_ary'], array_filter($item['e_number_contract_ary']))),
                        "e_commission_sale" => $existing['e_commission_sale'] + (float)$item['e_commission_sale'],
                        "e_revenue_contract" => $existing['e_revenue_contract'] + (float)$item['e_revenue_contract'],
                        "e_number_wr_contract_ary" => array_unique(array_merge($existing['e_number_wr_contract_ary'], array_filter($item['e_number_wr_contract_ary'] ?? []))),
                        "e_wr_commission_sale" => $existing['e_wr_commission_sale'] + (float)($item['e_wr_commission_sale'] ?? 0),
                        "e_wr_revenue_contract" => $existing['e_wr_revenue_contract'] + (float)($item['e_wr_revenue_contract'] ?? 0),
                        "e_settlement_contract_ary" => $existing['e_settlement_contract_ary'],
                        "e_commission_sale_settlement" => $existing['e_commission_sale_settlement'],
                    ];
                }
            } 
             
            if ($group) {
                // Tạo key nhóm dựa trên customer_group_id
                $groupKey = $item['customer_group_id'];
                if (!array_key_exists($groupKey, $result['groupData'])) {
                    $commissionSaleSettlement = $commissionSaleSettlementGroupCustomer
                        ->where('customer_group_id', $item['customer_group_id'])
                        ->first();
                    // Nếu chưa tồn tại, thêm mới vào grouped
                    $result['groupData'][$groupKey] = [
                        "customer_group_name" => $item['customer_group_name'],
                        "customer_group_id" => $item['customer_group_id'],
                        "e_number_contract_ary" => array_filter($item['e_number_contract_ary'] ?? []),
                        "e_number_wr_contract_ary" => array_filter($item['e_number_wr_contract_ary'] ?? []),
                        "e_commission_sale" => (float)$item['e_commission_sale'],
                        "e_revenue_contract" => (float)$item['e_revenue_contract'],
                        "e_wr_commission_sale" => (float)($item['e_wr_commission_sale'] ?? 0),
                        "e_wr_revenue_contract" => (float)($item['e_wr_revenue_contract'] ?? 0),
                    ];
                    if($commissionSaleSettlement) {
                        $result['groupData'][$groupKey]['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary);
                        $result['groupData'][$groupKey]['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
                    } else {
                        $result['groupData'][$groupKey]['e_settlement_contract_ary'] = [];
                        $result['groupData'][$groupKey]['e_commission_sale_settlement'] = 0;
                    }
                } else {
                    // Nếu đã tồn tại, gộp dữ liệu
                    $existing = $result['groupData'][$groupKey];
    
                    $result['groupData'][$groupKey] = [
                        "customer_group_id" => $existing['customer_group_id'],
                        "customer_group_name" => $existing['customer_group_name'],
                        "e_number_contract_ary" => array_unique(array_merge($existing['e_number_contract_ary'], array_filter($item['e_number_contract_ary']))),
                        "e_commission_sale" => $existing['e_commission_sale'] + (float)$item['e_commission_sale'],
                        "e_revenue_contract" => $existing['e_revenue_contract'] + (float)$item['e_revenue_contract'],
                        "e_number_wr_contract_ary" => array_unique(array_merge($existing['e_number_wr_contract_ary'], array_filter($item['e_number_wr_contract_ary'] ?? []))),
                        "e_wr_commission_sale" => $existing['e_wr_commission_sale'] + (float)($item['e_wr_commission_sale'] ?? 0),
                        "e_wr_revenue_contract" => $existing['e_wr_revenue_contract'] + (float)($item['e_wr_revenue_contract'] ?? 0),
                        "e_settlement_contract_ary" => $existing['e_settlement_contract_ary'],
                        "e_commission_sale_settlement" => $existing['e_commission_sale_settlement'],
                    ];
                }
            }
        }
        return $result;
    }

}
