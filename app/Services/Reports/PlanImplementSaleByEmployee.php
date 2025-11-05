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
use App\Services\Reports\SaleReport\SaleDepartmentByGroupCustomer\GetDataSaleImplementService;
use App\Services\Reports\SaleReport\SearchQueryPlanSaleService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Calculation\Statistical\Distributions\F;

class PlanImplementSaleByEmployee {


    public static function getPlanDepartmentReportSearchData($request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên bộ phận'),
        ];
        // kế hoạch nhóm theo cty
        $salesPlanCompany = self::getMarketPlanCompany($request, $permissions);

        // kế hoạch nhóm theo phòng ban
        $salesPlanDepartment = self::getMarketPlanDepartment($request, $permissions);

        // kế hoạch nhóm theo nhân viên
        $salesPlanEmpl = self::getMarketPlanEmployee($request, $permissions);
        $datas = new Collection();

        // thực hiện nhóm theo nhân viên
        $emplementSaleEmployeeCollect = new Collection();

        $accountDetailData =  SearchQueryPlanSaleService::filterAccountDetailTableV2Combined($request, $permissions);
        $firm_contract_ids = [];
        $wr_contract_ids = [];
        $accountDetailsFirmContractV2 = [];
        $accountDetailsWrContractV2 = [];
        foreach ($accountDetailData as $data) {
            if ($data->identify_number == '1311') {
                if ($data->type == "firm") {
                    $firm_contract_ids[] = $data->contractable_id;
                    $accountDetailsFirmContractV2[] = $data->contractable_id;
                } else {
                    $wr_contract_ids[] = $data->contractable_id;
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

        $firm_contract_ids = array_unique($firm_contract_ids);
        $wr_contract_ids = array_unique($wr_contract_ids);
        $accountDetailsFirmContractV2 = array_unique($accountDetailsFirmContractV2);
        $accountDetailsWrContractV2 =  array_unique($accountDetailsWrContractV2);

        $accountDetailsFirmContractV2 = array_filter($accountDetailsFirmContractV2, function ($value) {
            return !is_null($value);
        });
        $accountDetailsWrContractV2 = array_filter($accountDetailsWrContractV2, function ($value) {
            return !is_null($value);
        });
        $firm_contract_ids = array_filter($firm_contract_ids, function ($value) {
            return !is_null($value);
        });
        $wr_contract_ids = array_filter($wr_contract_ids, function ($value) {
            return !is_null($value);
        });


        DB::statement("CREATE TEMPORARY TABLE temp_contract_ids (id INT PRIMARY KEY)");
        if ($accountDetailsFirmContractV2) {
            $values = implode(',', array_map(fn($id) => "($id)", $accountDetailsFirmContractV2));
            DB::statement("INSERT INTO temp_contract_ids (id) VALUES $values");
        }
        // DB::statement("DROP TEMPORARY TABLE IF EXISTS temp_contract_ids");

        //DB::statement("DROP TEMPORARY TABLE IF EXISTS temp_firm_contract_ids");
        DB::statement("CREATE TEMPORARY TABLE temp_firm_contract_ids (id INT PRIMARY KEY)");
        if ($firm_contract_ids) {
            $values = implode(',', array_map(fn($id) => "($id)", $firm_contract_ids));
            DB::statement("INSERT INTO temp_firm_contract_ids (id) VALUES $values");
        }
        // DB::statement("DROP TEMPORARY TABLE IF EXISTS temp_contract_ids");

        DB::statement("CREATE TEMPORARY TABLE temp_wr_contract2_ids (id INT PRIMARY KEY)");
        if ($accountDetailsWrContractV2) {
            $values = implode(',', array_map(fn($id) => "($id)", $accountDetailsWrContractV2));
            DB::statement("INSERT INTO temp_wr_contract2_ids (id) VALUES $values");
        }
    
        DB::statement("CREATE TEMPORARY TABLE temp_wr_contract_ids (id INT PRIMARY KEY)");
        if ($wr_contract_ids) {
            $values = implode(',', array_map(fn($id) => "($id)", $wr_contract_ids));
            DB::statement("INSERT INTO temp_wr_contract_ids (id) VALUES $values");
        }

        // $firm_contract_ids = SearchQueryPlanSaleService::filterAccountDetailTable($request, $permissions, 'firm_contract');
        // $wr_contract_ids = SearchQueryPlanSaleService::filterAccountDetailTable($request, $permissions, 'wr_contract');

        // $accountDetailsFirmContractV2 = SearchQueryPlanSaleService::filterAccountDetailTableV2($request, $permissions, 'firm_contract');
        // $accountDetailsWrContractV2 = SearchQueryPlanSaleService::filterAccountDetailTableV2($request, $permissions, 'wr_contract');

        $queryRevenueContract = GetDataForPlanImplementSaleService::getRevenueContract($wr_contract_ids);

        self::getMarketEmplementEmployee($emplementSaleEmployeeCollect, $request, $permissions, $salesPlanCompany[0], $queryRevenueContract, $firm_contract_ids, $wr_contract_ids);

        // lấy doanh số tiêu chuẩn quyết toán theo nhân viên, phòng ban, khách hàng va nhóm khách
        $commissionSaleSettlementCompany = GetDataForPlanImplementSaleService::getCommissionSaleSettlementCompany($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions);
        $commissionSaleSettlementDepartment = GetDataForPlanImplementSaleService::getCommissionSaleSettlementDepartment($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions);
        $commissionSaleSettlementEmployee = GetDataForPlanImplementSaleService::getCommissionSaleSettlementEmployee($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions);

        $result = self::getDataFollowGroup($emplementSaleEmployeeCollect, $commissionSaleSettlementCompany, $commissionSaleSettlementDepartment, $commissionSaleSettlementEmployee, true, true);
        $departmentData =  array_values($result['departmentData']);
        $companyData =  array_values($result['companyData']);
        $datas = static::getProcessSales($salesPlanCompany, $companyData, 'company_id');

        $datas = array_map(function ($company) use ($salesPlanDepartment, $salesPlanEmpl, $departmentData, $emplementSaleEmployeeCollect) {
            // Chuyển mảng salesPlanCustomerGroupCustomer thành mảng thuần
            $department_ary = $salesPlanDepartment->toArray();
            // Lọc theo company_id
            $el_plan = array_filter($department_ary, function ($item) use ($company) {
                return $item['company_id'] === $company['company_id'];
            });
            $el_plan = array_values($el_plan);
            $el_elmt = array_filter($departmentData, function ($item) use ($company) {
                return $item['company_id'] === $company['company_id'];
            });
            $el_elmt = array_values($el_elmt);
            $department_after_ary = static::getProcessSales($el_plan, $el_elmt, 'department_id');
            $company['department'] = $department_after_ary;
            // Tiến hành xử lý với mảng 'nhân viên'
            $company['department'] = array_map(function ($de) use ($salesPlanEmpl, $emplementSaleEmployeeCollect) {
                $employee_arys = $salesPlanEmpl->toArray();
                $employee = $emplementSaleEmployeeCollect->toArray();
    
                // Lọc theo company_id và department_id
                $el_plan = array_filter($employee_arys, function ($item) use ($de) {
                    return $item['company_id'] === $de['company_id'] &&
                        $item['department_id'] === $de['department_id'];
                });
                $el_plan = array_values($el_plan);
                $el_elmt = array_filter($employee, function ($item) use ($de) {
                    return $item['company_id'] === $de['company_id'] &&
                        $item['department_id'] === $de['department_id'];
                });
                $el_elmt = array_values($el_elmt);
    
                $eml_after_ary = static::getProcessSales($el_plan, $el_elmt, 'created_by');
                $de['employee'] = $eml_after_ary;
    
                return $de;
        
            }, $company['department']);
        
            return $company;
        }, $datas);
        return $datas;
    }
    public static function getPlanDepartmentReportSearchDataByDepartment($request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên bộ phận'),
        ];

        // kế hoạch nhóm theo phòng ban
        $salesPlanDepartment = self::getMarketPlanDepartment($request, $permissions);

        // kế hoạch nhóm theo nhân viên
        $salesPlanEmpl = self::getMarketPlanEmployee($request, $permissions);
        $datas = new Collection();

        // thực hiện nhóm theo nhân viên
        $emplementSaleEmployeeCollect = new Collection();

        $accountDetailData =  SearchQueryPlanSaleService::filterAccountDetailTableV2Combined($request, $permissions);
        $firm_contract_ids = [];
        $wr_contract_ids = [];
        $accountDetailsFirmContractV2 = [];
        $accountDetailsWrContractV2 = [];
        foreach ($accountDetailData as $data) {
            if ($data->identify_number == '1311') {
                if ($data->type == "firm") {
                    $firm_contract_ids[] = $data->contractable_id;
                    $accountDetailsFirmContractV2[] = $data->contractable_id;
                } else {
                    $wr_contract_ids[] = $data->contractable_id;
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

        $firm_contract_ids = array_unique($firm_contract_ids);
        $wr_contract_ids = array_unique($wr_contract_ids);
        $accountDetailsFirmContractV2 = array_unique($accountDetailsFirmContractV2);
        $accountDetailsWrContractV2 =  array_unique($accountDetailsWrContractV2);

        $accountDetailsFirmContractV2 = array_filter($accountDetailsFirmContractV2, function ($value) {
            return !is_null($value);
        });
        $accountDetailsWrContractV2 = array_filter($accountDetailsWrContractV2, function ($value) {
            return !is_null($value);
        });
        $firm_contract_ids = array_filter($firm_contract_ids, function ($value) {
            return !is_null($value);
        });
        $wr_contract_ids = array_filter($wr_contract_ids, function ($value) {
            return !is_null($value);
        });


        DB::statement("CREATE TEMPORARY TABLE temp_contract_ids (id INT PRIMARY KEY)");
        if ($accountDetailsFirmContractV2) {
            $values = implode(',', array_map(fn($id) => "($id)", $accountDetailsFirmContractV2));
            DB::statement("INSERT INTO temp_contract_ids (id) VALUES $values");
        }
        // DB::statement("DROP TEMPORARY TABLE IF EXISTS temp_contract_ids");

        //DB::statement("DROP TEMPORARY TABLE IF EXISTS temp_firm_contract_ids");
        DB::statement("CREATE TEMPORARY TABLE temp_firm_contract_ids (id INT PRIMARY KEY)");
        if ($firm_contract_ids) {
            $values = implode(',', array_map(fn($id) => "($id)", $firm_contract_ids));
            DB::statement("INSERT INTO temp_firm_contract_ids (id) VALUES $values");
        }
        // DB::statement("DROP TEMPORARY TABLE IF EXISTS temp_contract_ids");

        DB::statement("CREATE TEMPORARY TABLE temp_wr_contract2_ids (id INT PRIMARY KEY)");
        if ($accountDetailsWrContractV2) {
            $values = implode(',', array_map(fn($id) => "($id)", $accountDetailsWrContractV2));
            DB::statement("INSERT INTO temp_wr_contract2_ids (id) VALUES $values");
        }
    
        DB::statement("CREATE TEMPORARY TABLE temp_wr_contract_ids (id INT PRIMARY KEY)");
        if ($wr_contract_ids) {
            $values = implode(',', array_map(fn($id) => "($id)", $wr_contract_ids));
            DB::statement("INSERT INTO temp_wr_contract_ids (id) VALUES $values");
        }

        $queryRevenueContract = GetDataForPlanImplementSaleService::getRevenueContract($wr_contract_ids);

        self::getMarketEmplementEmployee($emplementSaleEmployeeCollect, $request, $permissions, $salesPlanDepartment[0], $queryRevenueContract, $firm_contract_ids, $wr_contract_ids);

        // lấy doanh số tiêu chuẩn quyết toán theo nhân viên, phòng ban, khách hàng va nhóm khách
        $commissionSaleSettlementDepartment = GetDataForPlanImplementSaleService::getCommissionSaleSettlementDepartment($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions);
        $commissionSaleSettlementEmployee = GetDataForPlanImplementSaleService::getCommissionSaleSettlementEmployee($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions);

        $result = self::getDataFollowGroup($emplementSaleEmployeeCollect, [], $commissionSaleSettlementDepartment, $commissionSaleSettlementEmployee, '', true);
        $departmentData =  array_values($result['departmentData']);
        $datas = static::getProcessSales($salesPlanDepartment, $departmentData, 'department_id');

        $datas = array_map(function ($de) use ($salesPlanEmpl, $emplementSaleEmployeeCollect) {
            $employee_arys = $salesPlanEmpl->toArray();
            $employee = $emplementSaleEmployeeCollect->toArray();

            // Lọc theo company_id và department_id
            $el_plan = array_filter($employee_arys, function ($item) use ($de) {
                return $item['department_id'] === $de['department_id'];
            });
            $el_plan = array_values($el_plan);
            $el_elmt = array_filter($employee, function ($item) use ($de) {
                return $item['department_id'] === $de['department_id'];
            });
            $el_elmt = array_values($el_elmt);

            $eml_after_ary = static::getProcessSales($el_plan, $el_elmt, 'created_by');
            $de['employee'] = $eml_after_ary;

            return $de;
        }, $datas);
        return $datas;
    }

    public static function getPlanDepartmentReportSearchDataByEmployee($request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên bộ phận'),
        ];

        // kế hoạch nhóm theo nhân viên
        $salesPlanEmpl = self::getMarketPlanEmployee($request, $permissions);
        $datas = new Collection();

        // thực hiện nhóm theo nhân viên
        $emplementSaleEmployeeCollect = new Collection();

        $accountDetailData =  SearchQueryPlanSaleService::filterAccountDetailTableV2Combined($request, $permissions);
        $firm_contract_ids = [];
        $wr_contract_ids = [];
        $accountDetailsFirmContractV2 = [];
        $accountDetailsWrContractV2 = [];
        foreach ($accountDetailData as $data) {
            if ($data->identify_number == '1311') {
                if ($data->type == "firm") {
                    $firm_contract_ids[] = $data->contractable_id;
                    $accountDetailsFirmContractV2[] = $data->contractable_id;
                } else {
                    $wr_contract_ids[] = $data->contractable_id;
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

        $firm_contract_ids = array_unique($firm_contract_ids);
        $wr_contract_ids = array_unique($wr_contract_ids);
        $accountDetailsFirmContractV2 = array_unique($accountDetailsFirmContractV2);
        $accountDetailsWrContractV2 =  array_unique($accountDetailsWrContractV2);

        $accountDetailsFirmContractV2 = array_filter($accountDetailsFirmContractV2, function ($value) {
            return !is_null($value);
        });
        $accountDetailsWrContractV2 = array_filter($accountDetailsWrContractV2, function ($value) {
            return !is_null($value);
        });
        $firm_contract_ids = array_filter($firm_contract_ids, function ($value) {
            return !is_null($value);
        });
        $wr_contract_ids = array_filter($wr_contract_ids, function ($value) {
            return !is_null($value);
        });


        DB::statement("CREATE TEMPORARY TABLE temp_contract_ids (id INT PRIMARY KEY)");
        if ($accountDetailsFirmContractV2) {
            $values = implode(',', array_map(fn($id) => "($id)", $accountDetailsFirmContractV2));
            DB::statement("INSERT INTO temp_contract_ids (id) VALUES $values");
        }
        // DB::statement("DROP TEMPORARY TABLE IF EXISTS temp_contract_ids");

        //DB::statement("DROP TEMPORARY TABLE IF EXISTS temp_firm_contract_ids");
        DB::statement("CREATE TEMPORARY TABLE temp_firm_contract_ids (id INT PRIMARY KEY)");
        if ($firm_contract_ids) {
            $values = implode(',', array_map(fn($id) => "($id)", $firm_contract_ids));
            DB::statement("INSERT INTO temp_firm_contract_ids (id) VALUES $values");
        }
        // DB::statement("DROP TEMPORARY TABLE IF EXISTS temp_contract_ids");

        DB::statement("CREATE TEMPORARY TABLE temp_wr_contract2_ids (id INT PRIMARY KEY)");
        if ($accountDetailsWrContractV2) {
            $values = implode(',', array_map(fn($id) => "($id)", $accountDetailsWrContractV2));
            DB::statement("INSERT INTO temp_wr_contract2_ids (id) VALUES $values");
        }
    
        DB::statement("CREATE TEMPORARY TABLE temp_wr_contract_ids (id INT PRIMARY KEY)");
        if ($wr_contract_ids) {
            $values = implode(',', array_map(fn($id) => "($id)", $wr_contract_ids));
            DB::statement("INSERT INTO temp_wr_contract_ids (id) VALUES $values");
        }

        $queryRevenueContract = GetDataForPlanImplementSaleService::getRevenueContract($wr_contract_ids);

        self::getMarketEmplementEmployee($emplementSaleEmployeeCollect, $request, $permissions, $salesPlanEmpl[0], $queryRevenueContract, $firm_contract_ids, $wr_contract_ids);

        // lấy doanh số tiêu chuẩn quyết toán theo nhân viên, phòng ban, khách hàng va nhóm khách
        $commissionSaleSettlementEmployee = GetDataForPlanImplementSaleService::getCommissionSaleSettlementEmployee($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions);

        $result = self::getDataFollowGroup($emplementSaleEmployeeCollect, [], [], $commissionSaleSettlementEmployee, '', '');
        $datas = static::getProcessSales($salesPlanEmpl, $emplementSaleEmployeeCollect, 'created_by');
        return $datas;
    }

    public static function mapEmplement($result, $emplementSaleEmployee) {
        if ($emplementSaleEmployee->count() > 0) {
            $co = $emplementSaleEmployee->first();
            $number_customer_following_ary = json_decode($result['number_customer_following_ary'], true);
            $number_customer_common_ary = json_decode($result['number_customer_common_ary'], true);
            $number_customer_new_ary = json_decode($result['number_customer_new_ary'], true);
            $number_province_ary = json_decode($result['number_province_ary'], true);

            $result['number_customer_following_ary'] = array_values(array_filter(array_unique($number_customer_following_ary),  function($item) {
                return $item !== null;
            })) ?? [];
            $result['number_customer_common_ary'] = array_values(array_filter(array_unique($number_customer_common_ary),  function($item) {
                return $item !== null;
            })) ?? [];
            $result['number_customer_new_ary'] = array_values(array_filter(array_unique($number_customer_new_ary),  function($item) {
                return $item !== null;
            })) ?? [];

            $result['number_province_ary'] = array_values(array_filter(array_unique($number_province_ary),  function($item) {
                return $item !== null;
            })) ?? [];

            $result['e_firm_settlement_contract_ary'] = $co['e_settlement_contract_ary'][0] ?? [];
            $result['e_wr_settlement_contract_ary'] = $co['e_settlement_contract_ary'][1] ?? [];

            $result['number_province'] = count($result['number_province_ary']) ?? 0;

            $result['e_number_province_ary'] = $co['e_number_province_ary'] ?? [];

            $result['e_number_province'] = count($co['e_number_province_ary']) ?? 0;
            $result['e_number_customer_following_ary'] = $co['e_number_customer_following_ary'] ?? [];
            $result['e_number_customer_common_ary'] = $co['e_number_customer_common_ary'] ?? [];
            $result['e_number_customer_new_ary'] = $co['e_number_customer_new_ary'] ?? [];
            $result['e_number_wr_contract_ary'] = $co['e_number_wr_contract_ary'] ?? [];
            $result['e_number_contract_ary'] = $co['e_number_contract_ary'] ?? [];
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
            $result['e_number_customer_common'] = count(array_diff($arr_e_number_customer_common, $arr_e_number_customer_following));
            $result['e_number_customer_new'] = count($arr_e_number_customer_new);
            $result['e_total_number_customer'] = $result['e_number_customer_following'] + $result['e_number_customer_common']  + $result['e_number_customer_new'];

            // % tỉnh
            $per_number_province = ((int)$result['number_province']) ? ($result['e_number_province'] / $result['number_province']) * 100 : 0;
            $result['per_number_province'] = $per_number_province == (int) $per_number_province ? sprintf('%d', $per_number_province) : sprintf('%.2f', $per_number_province);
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

            $per_settlement_standard_value = ((int)$result['settlement_standard_value']) ? ($result['e_commission_sale_settlement'] / $result['settlement_standard_value']) * 100 : 0;
            $result['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);
        } else {
            $result['number_province'] = 0;
            $result['e_number_province_ary'] = [];
            $result['e_number_province'] = 0;
            $result['e_number_customer_following_ary'] = [];
            $result['e_number_customer_common_ary'] = [];
            $result['e_number_customer_new_ary'] = [];
            $result['e_number_wr_contract_ary'] = [];
            $result['e_settlement_contract_ary'] =[];
            $result['e_firm_settlement_contract_ary'] = [];
//            $result['e_wr_settlement_contract_ary'] = [];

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

            $per_settlement_standard_value = ((int)$result['settlement_standard_value']) ? ($result['e_commission_sale_settlement'] / $result['settlement_standard_value']) * 100 : 0;
            $result['per_settlement_standard_value'] = $per_settlement_standard_value == (int) $per_settlement_standard_value ? sprintf('%d', $per_settlement_standard_value) : sprintf('%.2f', $per_settlement_standard_value);
        }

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
                $mergedItem = collect($item)->merge($correspondingItem);
                $mergedItem = $mergedItem->toArray();
                $number_customer_following_ary = json_decode($mergedItem['number_customer_following_ary'], true);
                $number_customer_common_ary = json_decode($mergedItem['number_customer_common_ary'], true);
                $number_customer_new_ary = json_decode($mergedItem['number_customer_new_ary'], true);
                $number_province_ary = json_decode($mergedItem['number_province_ary'], true);

                $mergedItem['number_customer_following_ary'] = array_values(array_filter(array_unique($number_customer_following_ary),  function($item) {
                    return $item !== null;
                })) ?? [];
                $mergedItem['number_customer_common_ary'] = array_values(array_filter(array_unique($number_customer_common_ary),  function($item) {
                    return $item !== null;
                })) ?? [];
                $mergedItem['number_customer_new_ary'] = array_values(array_filter(array_unique($number_customer_new_ary),  function($item) {
                    return $item !== null;
                })) ?? [];

                $mergedItem['number_province_ary'] = array_values(array_filter(array_unique($number_province_ary),  function($item) {
                    return $item !== null;
                })) ?? [];

                $mergedItem['e_firm_settlement_contract_ary'] = $mergedItem['e_settlement_contract_ary'][0] ?? [];
                $mergedItem['e_wr_settlement_contract_ary'] = $mergedItem['e_settlement_contract_ary'][1] ?? [];

                $mergedItem['number_province'] = count($mergedItem['number_province_ary']) ?? 0;

                $mergedItem['e_number_province_ary'] = $mergedItem['e_number_province_ary'] ?? [];

                $mergedItem['e_number_province'] = count($mergedItem['e_number_province_ary']) ?? 0;
                $mergedItem['e_number_customer_following_ary'] = $mergedItem['e_number_customer_following_ary'] ?? [];
                $mergedItem['e_number_customer_common_ary'] = $mergedItem['e_number_customer_common_ary'] ?? [];
                $mergedItem['e_number_customer_new_ary'] = $mergedItem['e_number_customer_new_ary'] ?? [];
                $mergedItem['e_number_wr_contract_ary'] = $mergedItem['e_number_wr_contract_ary'] ?? [];
                $mergedItem['e_number_contract_ary'] = $mergedItem['e_number_contract_ary'] ?? [];

                $mergedItem['e_number_contract'] = $mergedItem['e_number_contract'] ?? 0;
                $mergedItem['e_commission_sale'] = $mergedItem['e_commission_sale'] ?? 0;
                $mergedItem['e_number_customer'] = $mergedItem['e_number_customer'] ?? 0;
                $mergedItem['e_revenue_contract'] = $mergedItem['e_revenue_contract'] ?? 0;
                $mergedItem['e_number_wr_contract'] = $mergedItem['e_number_wr_contract'] ?? 0;
                $mergedItem['e_wr_commission_sale'] = $mergedItem['e_wr_commission_sale'] ?? 0;
                $mergedItem['e_wr_number_customer'] = $mergedItem['e_wr_number_customer'] ?? 0;
                $mergedItem['e_wr_revenue_contract'] = $mergedItem['e_wr_revenue_contract'] ?? 0;

                $mergedItem['e_total_contract_quantity'] = ($mergedItem['e_number_contract'] ?? 0) + ($mergedItem['e_number_wr_contract'] ?? 0);
                $mergedItem['e_total_commission_sale_value'] = ($mergedItem['e_commission_sale'] ?? 0) + ($mergedItem['e_wr_commission_sale'] ?? 0);
                $mergedItem['e_total_revenue_contract'] = ($mergedItem['e_revenue_contract'] ?? 0) + ($mergedItem['e_wr_revenue_contract'] ?? 0);

                $arr_e_number_customer_following = array_unique(array_merge( array_filter(explode(',', $mergedItem['e_number_customer_following'] ?? '')),  array_filter(explode(',', $mergedItem['e_wr_number_customer_following'] ?? ''))));
                $arr_e_number_customer_common = array_unique(array_merge( array_filter(explode(',', $mergedItem['e_number_customer_common'] ?? '')),  array_filter(explode(',', $mergedItem['e_wr_number_customer_common'] ?? '')) ));
                $arr_e_number_customer_new = array_unique(array_merge( array_filter(explode(',', $mergedItem['e_number_customer_new'] ?? '')), array_filter(explode(',', $mergedItem['e_wr_number_customer_new'] ?? ''))));

                $mergedItem['e_number_customer_following'] = count($arr_e_number_customer_following);
                $mergedItem['e_number_customer_common'] = count(array_diff($arr_e_number_customer_common, $arr_e_number_customer_following));
                $mergedItem['e_number_customer_new'] = count($arr_e_number_customer_new);
                $mergedItem['e_total_number_customer'] = $mergedItem['e_number_customer_following'] + $mergedItem['e_number_customer_common']  + $mergedItem['e_number_customer_new'];

                // % tỉnh
                $per_number_province = ((int)$mergedItem['number_province']) ? ($mergedItem['e_number_province'] / $mergedItem['number_province']) * 100 : 0;
                $mergedItem['per_number_province'] = $per_number_province == (int) $per_number_province ? sprintf('%d', $per_number_province) : sprintf('%.2f', $per_number_province);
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
                $item['number_province'] = 0;
                $item['e_number_province_ary'] = [];
                $item['e_number_province'] = 0;
                $item['e_number_customer_following_ary'] = [];
                $item['e_number_customer_common_ary'] = [];
                $item['e_number_customer_new_ary'] = [];
                $item['e_number_wr_contract_ary'] = [];
                $item['e_settlement_contract_ary'] =[];
                $item['e_firm_settlement_contract_ary'] = [];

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
                $item['order_quantity'] = 0;
                $item['order_quantity_value'] = 0;
                $item['standard_sale'] = 0;
                $item['settlement_standard_value'] = 0;
                $item['service_quantity'] = 0;
                $item['service_quantity_value'] = 0;
                $item['service_standard_sale'] = 0;
                $item['total_quantity'] = 0;
                $item['total_quantity_value'] = 0;
                $item['total_standard_sale'] = 0;
                $item['number_customer_common'] = 0;
                $item['number_customer_new'] = 0;
                $item['number_customer_following'] = 0;
                $item['total_number_customer'] = 0;
                $item['total_number_employee'] = 0;
                $item['number_employee_new'] = 0;

                $item['e_total_contract_quantity'] = ($item['e_number_contract'] ?? 0) + ($item['e_number_wr_contract'] ?? 0);
                $item['e_total_commission_sale_value'] = ($item['e_commission_sale'] ?? 0) + ($item['e_wr_commission_sale'] ?? 0);
                $item['e_total_revenue_contract'] = ($item['e_revenue_contract'] ?? 0) + ($item['e_wr_revenue_contract'] ?? 0);
                // Merge the items, keeping the keys from both collections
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


                $arr_e_number_customer_following = array_unique(array_merge( array_filter(explode(',', $item['e_number_customer_following'] ?? '')),  array_filter(explode(',', $item['e_wr_number_customer_following'] ?? ''))));
                $arr_e_number_customer_common = array_unique(array_merge( array_filter(explode(',', $item['e_number_customer_common'] ?? '')),  array_filter(explode(',', $item['e_wr_number_customer_common'] ?? '')) ));
                $arr_e_number_customer_new = array_unique(array_merge( array_filter(explode(',', $item['e_number_customer_new'] ?? '')), array_filter(explode(',', $item['e_wr_number_customer_new'] ?? ''))));

                $item['e_number_customer_following'] = count($arr_e_number_customer_following);
                $item['e_number_customer_common'] = count($arr_e_number_customer_common);
                $item['e_number_customer_new'] = count($arr_e_number_customer_new);
                $item['e_total_number_customer'] = $item['e_number_customer_following'] + $item['e_number_customer_common']  + $item['e_number_customer_new'];


                $mergedItem = $item;
                // Add the merged item to the merged collection


                $mergedCollection->push($mergedItem);
            }
        }

         return $mergedCollection;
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
                $number_province_ary = json_decode($mergedItem['number_province_ary'], true);

                $mergedItem['number_customer_following_ary'] = array_values(array_filter(array_unique($number_customer_following_ary),  function($item) {
                    return $item !== null;
                })) ?? [];
                $mergedItem['number_customer_common_ary'] = array_values(array_filter(array_unique($number_customer_common_ary),  function($item) {
                    return $item !== null;
                })) ?? [];
                $mergedItem['number_customer_new_ary'] = array_values(array_filter(array_unique($number_customer_new_ary),  function($item) {
                    return $item !== null;
                })) ?? [];

                $mergedItem['number_province_ary'] = array_values(array_filter(array_unique($number_province_ary),  function($item) {
                    return $item !== null;
                })) ?? [];
                $mergedItem['number_province'] = count($mergedItem['number_province_ary']) ?? 0;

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
                $mergedItem['e_number_province_ary'] = array_values(array_filter(array_unique($mergedItem['e_number_province_ary']),  function($item) {
                    return $item !== null;
                })) ?? [];
                $mergedItem['e_number_province'] = count($mergedItem['e_number_province_ary']) ?? 0;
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
                $per_number_province = ((int)$mergedItem['number_province']) ? ($mergedItem['e_number_province'] / $mergedItem['number_province']) * 100 : 0;
                $mergedItem['per_number_province'] = $per_number_province == (int) $per_number_province ? sprintf('%d', $per_number_province) : sprintf('%.2f', $per_number_province);
    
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
                $item['e_number_province_ary'] = [];
                $item['e_number_province'] = 0;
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
                $item['number_province'] = 0;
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
                $item['e_number_province_ary'] = array_values(array_filter(array_unique($item['e_number_province_ary']),  function($item) {
                    return $item !== null;
                })) ?? [];
                $item['e_number_province'] = count($item['e_number_province_ary']) ?? 0;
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

    // thực hiện theo tỉnh thành phố
    public static function getMarketEmplementProvince(&$province, $request, $permissions, $spp) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';

        // hợp đồng hãng thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        $firm_contracts = AccountDetail::fromSub(function($query) use ($request, $permissions, $spp) {
            $query->select([
                'contractable_id',
                'contractable_type',
            ])
                ->from('account_details')
                ->where('identify_number', 1311)
                ->where('contractable_type', FirmContract::class)
                ->whereNotIn('invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class]);
            $query = self::filterDate($request, $permissions, $query);
            $query->groupBy(['contractable_id']);
        }, 'sub')
            ->joinSub(function ($q) use ($spp, $request) {
                $q->select([
                    DB::raw('(fs.commission_sale) as commission_sale'),
                    'c.province_id',
                    'fc.approved_time',
                    'fc.id',
                    'fc.customer_id',
                    'c.created_at',
                    DB::raw("(COALESCE(fscd.commission_sale, 0)) as commission_sale_settlement"),
                    DB::raw('(fctp.revenue_contract +  COALESCE(fcc.revenue_contract, 0)
                    + fs.discount_rate_before_vat - fs.redundancy_cost) as revenue_contract'),
                ])
                    ->from('firm_contracts as fc')
                    ->join('firm_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
                    ->joinSub(function ($q) {
                        $q->select(['fctp.firm_contract_id', DB::raw('SUM(fctp.root_quantity * fctp.price) as revenue_contract')])
                            ->from('firm_contract_tab_products as fctp')
                            ->groupBy('fctp.firm_contract_id');
                    }, 'fctp', function ($join) {
                        $join->on('fc.id', '=', 'fctp.firm_contract_id');
                    })
                    ->leftJoinSub(function ($q) {
                        $q->select(['fcc.firm_contract_id', DB::raw('SUM(fcc.price) as revenue_contract')])
                            ->from('firm_contract_costs as fcc')
                            ->where('fcc.revenue_calculation', 1)
                            ->groupBy('fcc.firm_contract_id');
                    }, 'fcc', function ($join) {
                        $join->on('fc.id', '=', 'fcc.firm_contract_id');
                    })
                    ->leftJoinSub(function ($q) {
                        $q->select(['fscd.contractable_id', 'fscd.commission_sale'])
                            ->from('firm_settlement_contract_detail as fscd')
                            ->where('fscd.type', 2);
                    }, 'fscd', function ($join) {
                        $join->on('fc.id', '=', 'fscd.contractable_id');
                    })
                    ->join('customers as c', 'fc.customer_id', '=', 'c.id')
                    ->where('fs.status', 2)
                    ->whereIn('fc.status', [FirmContract::CO_HIEU_LUC, FirmContract::DANG_QUYET_TOAN, FirmContract::DA_QUYET_TOAN]);

                if($request->employee_id) {
                    $q->where('fc.created_by', $request->employee_id);
                }

            }, 'fc', function ($join) {
                $join->on('sub.contractable_id', '=', 'fc.id');
            })
            ->groupBy('fc.province_id')
            ->select([
                    'fc.province_id',
                    DB::raw('COUNT(DISTINCT CASE WHEN fc.approved_time < '.Carbon::parse($spp['updated_at'])->format('Y-m-d').' THEN fc.customer_id END) as e_number_customer_following'),
                    DB::raw('COUNT(DISTINCT CASE WHEN fc.approved_time >= '.Carbon::parse($spp['updated_at'])->format('Y-m-d').' THEN fc.customer_id END) as e_number_customer_common'),
                    DB::raw('COUNT(DISTINCT CASE WHEN fc.created_at > '.Carbon::parse($spp['updated_at'])->format('Y-m-d').' THEN fc.customer_id END) as e_number_customer_new'),
                    DB::raw('COUNT(fc.id) as e_number_contract'),
                    DB::raw('SUM(fc.commission_sale) as e_commission_sale'),
                    DB::raw('SUM(fc.commission_sale_settlement) as e_commission_sale_settlement'),
                    DB::raw('SUM(fc.revenue_contract) as e_revenue_contract'),
                ]
            )
            ->get();

        foreach ($firm_contracts as $item) {
            $province->push(collect($item));
        }

        // hợp đồng dich vu thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        $wr_contracts = AccountDetail::fromSub(function($query) use ($request, $permissions, $spp) {
            $query->select([
                'contractable_id',
                'contractable_type',
            ])
                ->from('account_details')
                ->where('identify_number', 1311)
                ->where('contractable_type', WrServiceContract::class)
                ->whereNotIn('invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class]);
            $query = self::filterDate($request, $permissions, $query);
            $query->groupBy(['contractable_id']);
        }, 'sub')
            ->joinSub(function ($q) use ($spp, $request){
                $q->select(
                    [
                        'fc.id', 'c.province_id', 'fs.commission_sale',   'fc.approved_time',   'fc.customer_id',
                        'c.created_at',
                        DB::raw('(wr_product_items.revenue_contract + COALESCE(extend_item.revenue_contract, 0) +
                    COALESCE(mer.revenue_contract, 0) + COALESCE(wr_products.revenue_contract, 0) + COALESCE(wr_product_service.revenue_contract, 0)
                      +  COALESCE(extend_service.revenue_contract, 0)
                    + fs.discount_rate_before_vat - fs.contingency_expense) as revenue_contract'),
                    ])
                    ->from('wr_service_contracts as fc')
                    ->join('wr_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
                    ->joinSub(function ($q) {
                        $q->select(['wr_product_items.wr_service_contract_id',
                                DB::raw('SUM(wr_product_items.quantity * (wr_product_items.sell_price - (wr_product_items.sell_price * wr_product_items.sale_percent / 100))) as revenue_contract'),
                            ]
                        )
                            ->from('wr_service_contract_product_items as wr_product_items')
                            ->groupBy('wr_product_items.wr_service_contract_id');
                    }, 'wr_product_items', function ($join) {
                        $join->on('fc.id', '=', 'wr_product_items.wr_service_contract_id');
                    })
                    ->leftJoinSub(function ($q) {
                        $q->select(['extend_item.wr_service_contract_id',
                                DB::raw('SUM(extend_item.qty * (extend_item.price - (extend_item.price * extend_item.sale_percent / 100))) as revenue_contract'),
                            ]
                        )
                            ->from('wr_service_contract_extend_product_service_items as extend_item')
                            ->groupBy('extend_item.wr_service_contract_id');
                    }, 'extend_item', function ($join) {
                        $join->on('fc.id', '=', 'extend_item.wr_service_contract_id');
                    })
                    ->leftJoinSub(function ($q) {
                        $q->select(['mer.wr_service_contract_id',
                                DB::raw('(mer.qty * mer.price) as revenue_contract'),
                            ]
                        )
                            ->from('wr_service_contract_merchandises as mer')
                            ->groupBy('mer.wr_service_contract_id');
                    }, 'mer', function ($join) {
                        $join->on('fc.id', '=', 'mer.wr_service_contract_id');
                    })
                    ->leftJoinSub(function ($q) {
                        $q->select(['wr_products.wr_service_contract_id',
                                DB::raw('(wr_products.engineering_work_qty * wr_products.price_after_discount) as revenue_contract'),
                            ]
                        )
                            ->from('wr_service_contract_products as wr_products')
                            ->groupBy('wr_products.wr_service_contract_id');
                    }, 'wr_products', function ($join) {
                        $join->on('fc.id', '=', 'wr_products.wr_service_contract_id');
                    })
                    ->leftJoinSub(function ($q) {
                        $q->select(['wr_product_service.wr_service_contract_id',
                                DB::raw('(wr_product_service.sell_price - (wr_product_service.sell_price * wr_product_service.sale_percent / 100)) as revenue_contract'),
                            ]
                        )
                            ->from('wr_service_contract_product_services as wr_product_service')
                            ->groupBy('wr_product_service.wr_service_contract_id');
                    }, 'wr_product_service', function ($join) {
                        $join->on('fc.id', '=', 'wr_product_service.wr_service_contract_id');
                    })
                    ->leftJoinSub(function ($q) {
                        $q->select(['extend_service.wr_service_contract_id',
                                DB::raw('((extend_service.price - (extend_service.price * extend_service.sale_percent / 100)) * extend_service.quantity) as revenue_contract'),
                            ]
                        )
                            ->from('wr_service_contract_extend_product_services as extend_service')
                            ->groupBy('extend_service.wr_service_contract_id');
                    }, 'extend_service', function ($join) {
                        $join->on('fc.id', '=', 'extend_service.wr_service_contract_id');
                    })
                    ->join('customers as c', 'fc.customer_id', '=', 'c.id')
                    ->where('fs.status', 2)
                    ->whereIn('fc.status', [WrServiceContract::CO_HIEU_LUC, WrServiceContract::DANG_QUYET_TOAN, WrServiceContract::DA_QUYET_TOAN]);

                if($request->employee_id) {
                    $q->where('fc.created_by', $request->employee_id);
                }

            }, 'fc', function ($join) {
                $join->on('sub.contractable_id', '=', 'fc.id');
            })
            ->groupBy('fc.province_id')
            ->select([
                    'fc.province_id',
                    DB::raw('COUNT(DISTINCT CASE WHEN fc.approved_time < '.Carbon::parse($spp['updated_at'])->format('Y-m-d').' THEN fc.customer_id END) as e_number_customer_following'),
                    DB::raw('COUNT(DISTINCT CASE WHEN fc.approved_time >= '.Carbon::parse($spp['updated_at'])->format('Y-m-d').' THEN fc.customer_id END) as e_number_customer_common'),
                    DB::raw('COUNT(DISTINCT CASE WHEN fc.created_at > '.Carbon::parse($spp['updated_at'])->format('Y-m-d').' THEN fc.customer_id END) as e_number_customer_new'),

                    DB::raw('COUNT(fc.id) as e_number_wr_contract'),
                    DB::raw('SUM(fc.commission_sale) as e_wr_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_wr_revenue_contract'),
                ]
            )
            ->get();

        foreach ($wr_contracts as $item) {
            self::pushDatasProvince($province, $item);

        }
    }

    // doanh số tiêu chuẩn quyết toán
    public static function getCommissionSaleSettlementCompany_($request) {
        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.company_id', 'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'), DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', FirmContract::class)
                    ->where('sc.status', 5);
            })
            ->join('firm_settlement_contract_detail as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            });

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails);
        $settlementContractDetails = $settlementContractDetails->groupBy('f.company_id');

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.company_id', 'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),  DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            });

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails);
        $settlementWrContractDetails = $settlementWrContractDetails->groupBy('f.company_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('company_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'), DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['company_id']);
        return $query->get();
    }

    public static function getCommissionSaleSettlementCompany($request) {
        $settlementContractDetails = DB::table('firm_contracts as f')
            ->select(['f.company_id', 'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'), DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', FirmContract::class)
                    ->where('sc.status', 5);
            })
            ->join('firm_settlement_contract_detail as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            });

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails);
        $settlementContractDetails = $settlementContractDetails->groupBy('f.company_id');

        $settlementWrContractDetails = DB::table('wr_service_contracts as f')
            ->select(['f.company_id', 'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),  DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            });

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails);
        $settlementWrContractDetails = $settlementWrContractDetails->groupBy('f.company_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('company_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'), DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['company_id']);
        return $query->get();
    }

    public static function addCommisionSaleSettlement($commissionSaleSettlementCompany, $emplementSaleCompanyCollect) {
        foreach ($emplementSaleCompanyCollect as $c) {
            $commissionSaleSettlement = $commissionSaleSettlementCompany->where('company_id', $c['company_id'])->first();
            if($commissionSaleSettlement) {
                $c['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary);
                $c['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
            }
        }

        return $emplementSaleCompanyCollect;
    }

    // doanh số tiêu chuẩn quyết toán phòng ban
    public static function getCommissionSaleSettlementDepartment_($request) {
        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
            DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')
            ])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', FirmContract::class)
                    ->where('sc.status', 5);
            })
            ->join('firm_settlement_contract_detail as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            });


        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.department_id', 'f.company_id');

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            });

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy('f.department_id', 'f.company_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('department_id', 'company_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['department_id', 'company_id']);

        return $query->get();
    }
    public static function getCommissionSaleSettlementDepartment($request) {
        $settlementContractDetails = DB::table('firm_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
                DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')
            ])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', FirmContract::class)
                    ->where('sc.status', 5);
            })
            ->join('firm_settlement_contract_detail as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            });


        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.department_id', 'f.company_id');

        $settlementWrContractDetails = DB::table('wr_service_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            });

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy('f.department_id', 'f.company_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('department_id', 'company_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['department_id', 'company_id']);

        return $query->get();
    }

    public static function addCommisionSaleSettlementDepartment($commissionSaleSettlementDepartment, $emplementSaleDepartmentCollect) {
        foreach ($emplementSaleDepartmentCollect as $d) {
            $commissionSaleSettlement = $commissionSaleSettlementDepartment
                ->where('company_id', $d['company_id'])
                ->where('department_id', $d['department_id'])->first();

            if($commissionSaleSettlement) {
                $d['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary);
                $d['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
            }
        }

        return $emplementSaleDepartmentCollect;
    }


    // doanh số tiêu chuẩn quyết toán nhan vien
    public static function getCommissionSaleSettlementEmployee_($request) {
        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
            DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')
            ])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', FirmContract::class)
                    ->where('sc.status', 5);
            })
            ->join('firm_settlement_contract_detail as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            });


        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.created_by', 'f.department_id', 'f.company_id');

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            });

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy('f.created_by', 'f.department_id', 'f.company_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('created_by', 'department_id', 'company_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['created_by', 'department_id', 'company_id']);

        return $query->get();
    }
    public static function getCommissionSaleSettlementEmployee($request) {
        $settlementContractDetails = DB::table('firm_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
                DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')
            ])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', FirmContract::class)
                    ->where('sc.status', 5);
            })
            ->join('firm_settlement_contract_detail as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            });


        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.created_by', 'f.department_id', 'f.company_id');

        $settlementWrContractDetails = DB::table('wr_service_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            });

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy('f.created_by', 'f.department_id', 'f.company_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('created_by', 'department_id', 'company_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['created_by', 'department_id', 'company_id']);

        return $query->get();
    }

    public static function addCommisionSaleSettlementEmployee($commissionSaleSettlementEmployee, $emplementSaleEmployeeCollect) {
        foreach ($emplementSaleEmployeeCollect as $e) {
            $commissionSaleSettlement = $commissionSaleSettlementEmployee
                ->where('company_id', $e['company_id'])
                ->where('department_id', $e['department_id'])
                ->where('created_by', $e['created_by'])
                ->first();

            if($commissionSaleSettlement) {
                $e['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary);
                $e['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
            }
        }

        return $emplementSaleEmployeeCollect;
    }

    // thực hiện theo công ty
    public static function getMarketEmplementCompany_(&$company, $request, $permissions, $saleCompany, $queryRevenueContract) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';

        // hợp đồng hãng thỏa mãn có tài khoản nơ và trạng thái có hiệu lực

        list($addition_annex, $annex) = GetDataForPlanImplementSaleService::getAnnexDataForFirmContract();

        $firm_contracts = AccountDetail::fromSub(function($query) use ($request, $permissions, $saleCompany, $customer_ids, $created_by_ids, $department_ids) {
            $query->select([
                'contractable_id',
                'contractable_type',
            ])
                ->from('account_details')
                ->where('identify_number', 1311)
                ->where('contractable_type', FirmContract::class)
                ->whereNotIn('invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class]);
            $query->groupBy(['contractable_id']);

            $query = self::filterDate($request, $permissions, $query);

        }, 'sub')
            ->joinSub(function ($q) use ($saleCompany, $request, $annex, $addition_annex) {
                $q->select([
                    'fc.company_id',
                    'fc.customer_id',
                    'fc.approved_time',
                    'c.province_id',
                    'c.created_at',
                    'fc.id',
                    DB::raw('(fctp.revenue_standard + COALESCE(fcc.revenue_standard, 0) + COALESCE(addition_annex.revenue_standard, 0) - COALESCE(annex.revenue_standard, 0)) as revenue_standard'),
                    DB::raw('(fctp.revenue_contract +  COALESCE(fcc.revenue_contract, 0) + COALESCE(annex.revenue_contract, 0)
                     + COALESCE(addition_annex.revenue_contract, 0)) as revenue_contract')
                ])
                    ->from('firm_contracts as fc')
                    ->join('firm_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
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
                    ->join('customers as c', 'fc.customer_id', '=', 'c.id')
                    ->where('fs.status', 2)
                    ->whereIn('fc.customer_id', $customer_ids)
                    ->whereIn('fc.department_id', $department_ids)
                    ->whereIn('fc.created_by', $created_by_ids)
                    ->whereNotNull('fc.approved_time')
                    ->whereIn('fc.status', [FirmContract::CO_HIEU_LUC, FirmContract::DANG_QUYET_TOAN, FirmContract::DA_QUYET_TOAN]);

                if($request->employee_id) {
                    $q->where('fc.created_by', $request->employee_id);
                }

            }, 'fc', function ($join) {
                $join->on('sub.contractable_id', '=', 'fc.id');
            })
            ->select([
                    'fc.company_id',
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_contract_ary'),
                    DB::raw('JSON_ARRAYAGG(fc.province_id) as e_number_province_ary'),
                    DB::raw('JSON_ARRAYAGG(((CASE WHEN fc.approved_time < "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_number_customer_following_ary'),
                    DB::raw('JSON_ARRAYAGG(((CASE WHEN fc.approved_time >= "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_number_customer_common_ary'),
                    DB::raw('JSON_ARRAYAGG(((CASE WHEN fc.created_at > "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_number_customer_new_ary'),

                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.approved_time < "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_number_customer_following'),
                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.approved_time >= "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_number_customer_common'),
                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at > "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_number_customer_new'),

                    DB::raw('COUNT(fc.id) as e_number_contract'),
                    DB::raw('SUM(fc.revenue_standard) as e_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_revenue_contract'),
                ]
            )->groupBy('fc.company_id')->get();

        foreach ($firm_contracts as $item) {
            $item['e_number_wr_contract_ary'] = [];
            $e_number_customer_following = json_decode($item['e_number_customer_following_ary'], true);
            $e_number_customer_common = json_decode($item['e_number_customer_common_ary'], true);
            $e_number_customer_new = json_decode($item['e_number_customer_new_ary'], true);
            $e_number_contract_ary = json_decode($item['e_number_contract_ary'], true);
            $e_number_province = json_decode($item['e_number_province_ary'], true);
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


            $item['e_number_province_ary'] = array_values(array_filter(array_unique($e_number_province),  function($item) {
                return $item !== null;
            })) ?? [];
            $company->push(collect($item));
        }

        // hợp đồng dich vu thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($annex, $addition_annex) = GetDataForPlanImplementSaleService::getAnnexDataForWrContract($queryRevenueContract);

        $wr_contracts = AccountDetail::fromSub(function($query) use ($request, $permissions, $saleCompany, $customer_ids, $created_by_ids, $department_ids) {
            $query->select([
                'company_id',
                'contractable_id',
                'contractable_type',
            ])
                ->from('account_details')
                ->where('identify_number', 1311)
                ->where('contractable_type', WrServiceContract::class)
                ->whereNotIn('invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class]);
            $query->groupBy(['contractable_id']);
            $query = self::filterDate($request, $permissions, $query);
        }, 'sub')
            ->joinSub(function ($q) use ($saleCompany, $request, $annex, $addition_annex, $queryRevenueContract)  {
                $q->select(
                    [
                        'fc.company_id',
                        'fc.approved_time',
                        'fc.customer_id',
                        'c.created_at',
                        'fc.id', 'c.province_id',
                        DB::raw('(d.revenue_standard + COALESCE(addition_annex.revenue_standard, 0) - COALESCE(annex.revenue_standard, 0)) as revenue_standard'),
                        DB::raw('(d.revenue_contract) + COALESCE(addition_annex.revenue_contract, 0) + COALESCE(addition_annex.revenue_contract, 0) as revenue_contract'),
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
                    ->whereIn('fc.customer_id', $customer_ids)
                    ->whereIn('fc.department_id', $department_ids)
                    ->whereIn('fc.created_by', $created_by_ids)
                    ->whereIn('fc.status', [WrServiceContract::CO_HIEU_LUC, WrServiceContract::DANG_QUYET_TOAN, WrServiceContract::DA_QUYET_TOAN]);

                if($request->employee_id) {
                    $q->where('fc.created_by', $request->employee_id);
                }

            }, 'fc', function ($join) {
                $join->on('sub.contractable_id', '=', 'fc.id');
            })
            ->select([
                    'fc.company_id',
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_wr_contract_ary'),
                    DB::raw('JSON_ARRAYAGG(fc.province_id) as e_number_province_ary'),
                    DB::raw('JSON_ARRAYAGG(((CASE WHEN fc.approved_time < "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_number_customer_following_ary'),
                    DB::raw('JSON_ARRAYAGG(((CASE WHEN fc.approved_time >= "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_number_customer_common_ary'),
                    DB::raw('JSON_ARRAYAGG(((CASE WHEN fc.created_at > "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_number_customer_new_ary'),

                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.approved_time < "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_wr_number_customer_following'),
                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.approved_time >= "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_wr_number_customer_common'),
                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at > "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_wr_number_customer_new'),

                    DB::raw('COUNT(fc.id) as e_number_wr_contract'),
                    DB::raw('COUNT(DISTINCT fc.customer_id) AS e_wr_number_customer'),

                    DB::raw('SUM(fc.revenue_standard) as e_wr_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_wr_revenue_contract'),
                ]
            )->groupBy('fc.company_id')
            ->get();

        foreach ($wr_contracts as $item) {
            self::pushDatasCompany($company, $item);
        }

    }
    public static function getMarketEmplementCompany(&$company, $request, $permissions, $saleCompany, $queryRevenueContract, $firm_contract_ids, $wr_contract_ids) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';

        // hợp đồng hãng thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($addition_annex, $annex) = GetDataForPlanImplementSaleService::getAnnexDataForFirmContract($firm_contract_ids);

        $firm_contracts = FirmContract::query()
            ->fromSub(function ($q) use ($saleCompany, $request, $annex, $addition_annex, $firm_contract_ids) {
                $q->select([
                    'fc.company_id',
                    'fc.customer_id',
                    'fc.approved_time',
                    'c.province_id',
                    'c.created_at',
                    'fc.id',
                    DB::raw('fs.commission_sale as revenue_standard'),
                    DB::raw('(fctp.revenue_contract +  COALESCE(fcc.revenue_contract, 0) +
                    (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) -
                    fs.redundancy_cost + COALESCE(annex.revenue_contract, 0)
                     + COALESCE(addition_annex.revenue_contract, 0)) as revenue_contract'),
                ])
                    ->from('firm_contracts as fc')
                    ->join('firm_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
                    ->joinSub(function ($q) use ($firm_contract_ids){
                        $q->select(['fctp.firm_contract_id',
                            DB::raw('SUM(fctp.root_quantity * fctp.price) as revenue_contract'),
                            DB::raw('SUM(fctp.root_quantity * fctp.standard_price) as revenue_standard'),
                        ])
                            ->from('firm_contract_tab_products as fctp');

                            if(count($firm_contract_ids)) {
                                //$q->join('temp_firm_contract_ids as tci', 'fctp.firm_contract_id', '=', 'tci.id');
                                $q->whereRaw("firm_contract_id in (".implode(',',$firm_contract_ids).")");
                            }

                            $q->groupBy('fctp.firm_contract_id');
                    }, 'fctp', function ($join) {
                        $join->on('fc.id', '=', 'fctp.firm_contract_id');
                    })
                    ->leftJoinSub(function ($q) use ($firm_contract_ids){
                        $q->select(['fcc.firm_contract_id',
                            DB::raw('SUM(fcc.price) as revenue_contract'),
                            DB::raw('SUM(fcc.standard_price) as revenue_standard')
                        ])
                            ->from('firm_contract_costs as fcc')
                            ->where('fcc.revenue_calculation', 1);

                        if(count($firm_contract_ids)) {
                            // $q->join('temp_firm_contract_ids as tci', 'fcc.firm_contract_id', '=', 'tci.id');
                            $q->whereRaw("firm_contract_id in (".implode(',',$firm_contract_ids).")");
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
                    ->join('customers as c', 'fc.customer_id', '=', 'c.id')
                    ->where('fs.status', 2)
                    ->whereNotNull('fc.approved_time')
                    ->whereIn('fc.status', [FirmContract::CO_HIEU_LUC, FirmContract::DANG_QUYET_TOAN, FirmContract::DA_QUYET_TOAN]);
                   // ->whereIn('fc.id', $firm_contract_ids);

                if($request->employee_id) {
                    $q->where('fc.created_by', $request->employee_id);
                }

                if ($firm_contract_ids) {
                    //$q->whereRaw("fc.id IN ($contractableIdsList)");
                    $q->join('temp_firm_contract_ids as tci', 'fc.id', '=', 'tci.id');
                    //$q->whereIn("fc.id", $contractableIds);
                }

            }, 'fc')
            ->select([
                    'fc.company_id',
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_contract_ary'),
                    DB::raw('JSON_ARRAYAGG(fc.province_id) as e_number_province_ary'),

                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" AND fc.approved_time < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_following_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" AND fc.approved_time > "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_common_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at > "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_new_ary'),

                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" AND fc.approved_time < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END)) ) as e_number_customer_following'),
                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" AND fc.approved_time > "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END)) ) as e_number_customer_common'),
                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at > "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END)) ) as e_number_customer_new'),

                    DB::raw('COUNT(fc.id) as e_number_contract'),
                    DB::raw('SUM(fc.revenue_standard) as e_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_revenue_contract'),
                ]
            )->groupBy('fc.company_id')->get();

        foreach ($firm_contracts as $item) {
            $item['e_number_wr_contract_ary'] = [];
            $e_number_customer_following = json_decode($item['e_number_customer_following_ary'], true);
            $e_number_customer_common = json_decode($item['e_number_customer_common_ary'], true);
            $e_number_customer_new = json_decode($item['e_number_customer_new_ary'], true);
            $e_number_contract_ary = json_decode($item['e_number_contract_ary'], true);
            $e_number_province = json_decode($item['e_number_province_ary'], true);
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


            $item['e_number_province_ary'] = array_values(array_filter(array_unique($e_number_province),  function($item) {
                return $item !== null;
            })) ?? [];


            $e_number_customer_common_ary_ = $item['e_number_customer_common_ary'];

            $e_number_customer_following_ = explode(',',  $item['e_number_customer_following']);
            $array = array_map('intval', $e_number_customer_following_);

            $intersection = array_intersect( $item['e_number_customer_common_ary'], $array);

            foreach ($intersection as $number) {
                $key = array_search($number, $e_number_customer_common_ary_);

                if ($key !== false) {
                    unset($e_number_customer_common_ary_[$key]);
                }
            }

            $item['e_number_customer_common_ary'] = $e_number_customer_common_ary_;

            $item['e_number_customer_common'] = implode(',' , $e_number_customer_common_ary_);


            $company->push(collect($item));
        }


        // hợp đồng dich vu thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($annex, $addition_annex) = GetDataForPlanImplementSaleService::getAnnexDataForWrContract($queryRevenueContract);

        $wr_contracts = WrServiceContract::query()
            ->fromSub(function ($q) use ($saleCompany, $request, $annex, $addition_annex, $queryRevenueContract, $wr_contract_ids)  {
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
                    ->whereIn('fc.status', [WrServiceContract::CO_HIEU_LUC, WrServiceContract::DANG_QUYET_TOAN, WrServiceContract::DA_QUYET_TOAN]);
                    //->whereIn('fc.id', $wr_contract_ids);

                if($request->employee_id) {
                    $q->where('fc.created_by', $request->employee_id);
                }

                if ($wr_contract_ids) {
                    //$q->whereRaw("fc.id IN ($contractableIdsList)");
                    $q->join('temp_wr_contract_ids as wtci', 'fc.id', '=', 'wtci.id');
                    //$q->whereIn("fc.id", $contractableIds);
                }

            }, 'fc')
            ->select([
                    'fc.company_id',
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_wr_contract_ary'),
                    DB::raw('JSON_ARRAYAGG(fc.province_id) as e_number_province_ary'),


                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" AND fc.approved_time < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_following_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" AND fc.approved_time > "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_common_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at > "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_new_ary'),

                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" AND fc.approved_time < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END)) ) as e_wr_number_customer_following'),
                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" AND fc.approved_time > "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END)) ) as e_wr_number_customer_common'),
                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at > "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END)) ) as e_wr_number_customer_new'),


                    DB::raw('COUNT(fc.id) as e_number_wr_contract'),
                    DB::raw('COUNT(DISTINCT fc.customer_id) AS e_wr_number_customer'),

                    DB::raw('SUM(fc.revenue_standard) as e_wr_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_wr_revenue_contract'),
                ]
            )->groupBy('fc.company_id')
            ->get();

        foreach ($wr_contracts as $item) {
            self::pushDatasCompany($company, $item);
        }
    }


    //  thực hiện theo phòng ban
    public static function getMarketEmplementDepartment_(&$department, $request, $permissions, $saleCompany, $queryRevenueContract) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        // hợp đồng hãng thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($addition_annex, $annex) = GetDataForPlanImplementSaleService::getAnnexDataForFirmContract();

        $firm_contracts = AccountDetail::fromSub(function($query) use ($request, $permissions, $saleCompany, $customer_ids, $created_by_ids, $department_ids) {
            $query->select([
                'company_id',
                'department_id',
                'contractable_id',
                'contractable_type',
            ])
                ->from('account_details')
                ->where('identify_number', 1311)
                ->where('contractable_type', FirmContract::class)
                ->whereNotIn('invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class]);
            $query->groupBy(['contractable_id']);

            $query = self::filterDate($request, $permissions, $query);

        }, 'sub')
            ->joinSub(function ($q) use ($saleCompany, $request, $annex, $addition_annex)  {
                $q->select([
                    'fc.id',
                    'fc.company_id',
                    'fc.approved_time',
                    'c.created_at',
                    'c.province_id',
                    'fc.customer_id',
                    'fc.department_id',
                    DB::raw('(fctp.revenue_standard + COALESCE(fcc.revenue_standard, 0) + COALESCE(addition_annex.revenue_standard, 0) - COALESCE(annex.revenue_standard, 0)) as revenue_standard'),
                    DB::raw('(fctp.revenue_contract +  COALESCE(fcc.revenue_contract, 0) + COALESCE(annex.revenue_contract, 0)
                     + COALESCE(addition_annex.revenue_contract, 0)) as revenue_contract')
                ])
                    ->from('firm_contracts as fc')
                    ->join('firm_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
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
                    ->join('customers as c', 'fc.customer_id', '=', 'c.id')
                    ->where('fs.status', 2)
                    ->whereIn('fc.status', [FirmContract::CO_HIEU_LUC, FirmContract::DANG_QUYET_TOAN, FirmContract::DA_QUYET_TOAN]);

                if($request->employee_id) {
                    $q->where('fc.created_by', $request->employee_id);
                }

            }, 'fc', function ($join) {
                $join->on('sub.contractable_id', '=', 'fc.id');
            })
            ->select([
                    'fc.id',
                    'fc.company_id',
                    'fc.department_id',
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_contract_ary'),
                    DB::raw('JSON_ARRAYAGG(fc.province_id) as e_number_province_ary'),
                    DB::raw('JSON_ARRAYAGG(((CASE WHEN fc.approved_time < "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_number_customer_following_ary'),
                    DB::raw('JSON_ARRAYAGG(((CASE WHEN fc.approved_time >= "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_number_customer_common_ary'),
                    DB::raw('JSON_ARRAYAGG(((CASE WHEN fc.created_at > "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_number_customer_new_ary'),

                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.approved_time < "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_number_customer_following'),
                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.approved_time >= "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_number_customer_common'),
                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at > "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_number_customer_new'),

                    DB::raw('COUNT(*) as e_number_contract'),
                    DB::raw('COUNT(DISTINCT fc.customer_id) AS e_number_customer'),

                    DB::raw('SUM(fc.revenue_standard) as e_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_revenue_contract'),
                ]
            )
            ->groupBy('fc.department_id', 'fc.company_id')

            ->get();


        foreach ($firm_contracts as $item) {
            $item['e_number_wr_contract_ary'] = [];
            $e_number_customer_following = json_decode($item['e_number_customer_following_ary'], true);
            $e_number_customer_common = json_decode($item['e_number_customer_common_ary'], true);
            $e_number_customer_new = json_decode($item['e_number_customer_new_ary'], true);
            $e_number_contract_ary = json_decode($item['e_number_contract_ary'], true);
            $e_number_province = json_decode($item['e_number_province_ary'], true);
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

            $item['e_number_province_ary'] = array_values(array_filter(array_unique($e_number_province),  function($item) {
                return $item !== null;
            })) ?? [];
            $department->push(collect($item));
        }

        // hợp đồng dich vu thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($annex, $addition_annex) = GetDataForPlanImplementSaleService::getAnnexDataForWrContract($queryRevenueContract);

        $wr_contracts = AccountDetail::fromSub(function($query) use ($request, $permissions, $saleCompany, $customer_ids, $created_by_ids, $department_ids) {
            $query->select([
                'company_id',
                'contractable_id',
                'contractable_type',
            ])
                ->from('account_details')
                ->where('identify_number', 1311)
                ->where('contractable_type', WrServiceContract::class)
                ->whereNotIn('invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class]);
            $query->groupBy(['contractable_id']);

            $query = self::filterDate($request, $permissions, $query);

        }, 'sub')
            ->joinSub(function ($q) use ($saleCompany, $request, $annex, $addition_annex, $queryRevenueContract)  {
                $q->select([
                    'fc.id', 'fc.customer_id', 'fc.department_id',  'fc.company_id', 'fc.approved_time',
                    'c.created_at',
                    'c.province_id',
                    DB::raw('(d.revenue_standard + COALESCE(addition_annex.revenue_standard, 0) - COALESCE(annex.revenue_standard, 0)) as revenue_standard'),
                    DB::raw('(d.revenue_contract) + COALESCE(addition_annex.revenue_contract, 0) + COALESCE(addition_annex.revenue_contract, 0) as revenue_contract'),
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
                    ->whereIn('fc.status', [WrServiceContract::CO_HIEU_LUC, WrServiceContract::DANG_QUYET_TOAN, WrServiceContract::DA_QUYET_TOAN]);

                if($request->employee_id) {
                    $q->where('fc.created_by', $request->employee_id);
                }

            }, 'fc', function ($join) {
                $join->on('sub.contractable_id', '=', 'fc.id');
            })->groupBy('fc.department_id', 'fc.company_id')
            ->select([
                    'fc.department_id',
                    'fc.company_id',
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_wr_contract_ary'),
                    DB::raw('JSON_ARRAYAGG(fc.province_id) as e_number_province_ary'),
                    DB::raw('JSON_ARRAYAGG(((CASE WHEN fc.approved_time < "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_number_customer_following_ary'),
                    DB::raw('JSON_ARRAYAGG(((CASE WHEN fc.approved_time >= "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_number_customer_common_ary'),
                    DB::raw('JSON_ARRAYAGG(((CASE WHEN fc.created_at > "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_number_customer_new_ary'),

                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.approved_time < "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_wr_number_customer_following'),
                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.approved_time >= "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_wr_number_customer_common'),
                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at > "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_wr_number_customer_new'),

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
    public static function getMarketEmplementDepartment(&$department, $request, $permissions, $saleCompany, $queryRevenueContract, $firm_contract_ids, $wr_contract_ids) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        // hợp đồng hãng thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($addition_annex, $annex) = GetDataForPlanImplementSaleService::getAnnexDataForFirmContract();

        $firm_contracts = FirmContract::query()
            ->fromSub(function ($q) use ($saleCompany, $request, $annex, $addition_annex, $firm_contract_ids)  {
                $q->select([
                    'fc.id',
                    'fc.company_id',
                    'fc.approved_time',
                    'c.created_at',
                    'c.province_id',
                    'fc.customer_id',
                    'fc.department_id',
                    'departments.name',
                    DB::raw('fs.commission_sale as revenue_standard'),
                    DB::raw('(fctp.revenue_contract +  COALESCE(fcc.revenue_contract, 0)  + (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) - fs.redundancy_cost + COALESCE(annex.revenue_contract, 0)
                     + COALESCE(addition_annex.revenue_contract, 0)) as revenue_contract'),

                ])
                    ->from('firm_contracts as fc')
                    ->join('departments', 'departments.id', '=', 'fc.department_id')
                    ->join('firm_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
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
                    ->join('customers as c', 'fc.customer_id', '=', 'c.id')
                    ->where('fs.status', 2)
                    ->whereIn('fc.status', [FirmContract::CO_HIEU_LUC, FirmContract::DANG_QUYET_TOAN, FirmContract::DA_QUYET_TOAN]);
                    // ->whereIn('fc.id',$firm_contract_ids);

                if($request->employee_id) {
                    $q->where('fc.created_by', $request->employee_id);
                }

                if ($firm_contract_ids) {
                    //$q->whereRaw("fc.id IN ($contractableIdsList)");
                    $q->join('temp_firm_contract_ids as tci', 'fc.id', '=', 'tci.id');
                    //$q->whereIn("fc.id", $contractableIds);
                }

            }, 'fc')
            ->select([
                    'fc.id',
                    'fc.company_id',
                    'fc.department_id',
                    'fc.name',
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_contract_ary'),
                    DB::raw('JSON_ARRAYAGG(fc.province_id) as e_number_province_ary'),

                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" AND fc.approved_time < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_following_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" AND fc.approved_time > "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_common_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at > "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_new_ary'),

                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" AND fc.approved_time < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END)) ) as e_number_customer_following'),
                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" AND fc.approved_time > "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END)) ) as e_number_customer_common'),
                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at > "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END)) ) as e_number_customer_new'),


                    DB::raw('COUNT(*) as e_number_contract'),
                    DB::raw('COUNT(DISTINCT fc.customer_id) AS e_number_customer'),

                    DB::raw('SUM(fc.revenue_standard) as e_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_revenue_contract'),
                ]
            )
            ->groupBy('fc.department_id', 'fc.company_id')

            ->get();


        foreach ($firm_contracts as $item) {
            $item['e_number_wr_contract_ary'] = [];
            $e_number_customer_following = json_decode($item['e_number_customer_following_ary'], true);
            $e_number_customer_common = json_decode($item['e_number_customer_common_ary'], true);
            $e_number_customer_new = json_decode($item['e_number_customer_new_ary'], true);
            $e_number_contract_ary = json_decode($item['e_number_contract_ary'], true);
            $e_number_province = json_decode($item['e_number_province_ary'], true);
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

            $item['e_number_province_ary'] = array_values(array_filter(array_unique($e_number_province),  function($item) {
                return $item !== null;
            })) ?? [];

            $e_number_customer_common_ary_ = $item['e_number_customer_common_ary'];

            $e_number_customer_following_ = explode(',',  $item['e_number_customer_following']);
            $array = array_map('intval', $e_number_customer_following_);

            $intersection = array_intersect( $item['e_number_customer_common_ary'], $array);

            foreach ($intersection as $number) {
                $key = array_search($number, $e_number_customer_common_ary_);

                if ($key !== false) {
                    unset($e_number_customer_common_ary_[$key]);
                }
            }

            $item['e_number_customer_common_ary'] = $e_number_customer_common_ary_;

            $item['e_number_customer_common'] = implode(',' , $e_number_customer_common_ary_);


            $department->push(collect($item));
        }

        // hợp đồng dich vu thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($annex, $addition_annex) = GetDataForPlanImplementSaleService::getAnnexDataForWrContract($queryRevenueContract);

        $wr_contracts = WrServiceContract::query()
            ->fromSub(function ($q) use ($saleCompany, $request, $annex, $addition_annex, $queryRevenueContract, $wr_contract_ids)  {
                $q->select([
                    'fc.id', 'fc.customer_id', 'fc.department_id',  'fc.company_id', 'fc.approved_time',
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
                    ->whereIn('fc.status', [WrServiceContract::CO_HIEU_LUC, WrServiceContract::DANG_QUYET_TOAN, WrServiceContract::DA_QUYET_TOAN]);
                   // ->whereIn('fc.id', $wr_contract_ids);

                if($request->employee_id) {
                    $q->where('fc.created_by', $request->employee_id);
                }

                if ($wr_contract_ids) {
                    //$q->whereRaw("fc.id IN ($contractableIdsList)");
                    $q->join('temp_wr_contract_ids as wtci', 'fc.id', '=', 'wtci.id');
                    //$q->whereIn("fc.id", $contractableIds);
                }

            }, 'fc')->groupBy('fc.department_id', 'fc.company_id')
            ->select([
                    'fc.department_id',
                    'fc.company_id',
                    'fc.name',
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_wr_contract_ary'),
                    DB::raw('JSON_ARRAYAGG(fc.province_id) as e_number_province_ary'),


                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" AND fc.approved_time < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_following_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" AND fc.approved_time > "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_common_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at > "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_new_ary'),

                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" AND fc.approved_time < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END)) ) as e_wr_number_customer_following'),
                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" AND fc.approved_time > "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END)) ) as e_wr_number_customer_common'),
                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at > "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END)) ) as e_wr_number_customer_new'),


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

    // thực hiện theo nhân viên
    public static function getMarketEmplementEmployee_(&$employee, $request, $permissions, $saleCompany, $queryRevenueContract) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        // hợp đồng hãng thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($addition_annex, $annex) = GetDataForPlanImplementSaleService::getAnnexDataForFirmContract();

        $firm_contracts = AccountDetail::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'company_id',
                'department_id',
                'contractable_id',
                'contractable_type',
            ])
                ->from('account_details')
                ->where('identify_number', 1311)
                ->where('contractable_type', FirmContract::class)
                ->whereNotIn('invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class]);
            $query->groupBy(['contractable_id']);
            $query = self::filterDate($request, $permissions, $query);

        }, 'sub')
            ->joinSub(function ($q) use ($saleCompany, $request, $annex, $addition_annex) {
                $q->select([
                    'fc.id', 'fc.customer_id',
                    'fc.department_id', 'fc.created_by',
                    'fc.company_id', 'c.province_id', 'fc.approved_time',
                    'c.created_at',
                    DB::raw('(fctp.revenue_standard + COALESCE(fcc.revenue_standard, 0) + COALESCE(addition_annex.revenue_standard, 0) - COALESCE(annex.revenue_standard, 0)) as revenue_standard'),
                    DB::raw('(fctp.revenue_contract +  COALESCE(fcc.revenue_contract, 0) + COALESCE(annex.revenue_contract, 0)
                     + COALESCE(addition_annex.revenue_contract, 0)) as revenue_contract')
                ])
                    ->from('firm_contracts as fc')
                    ->join('firm_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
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
                    ->join('customers as c', 'fc.customer_id', '=', 'c.id')
                    ->where('fs.status', 2)
                    ->whereIn('fc.customer_id', $customer_ids)
                    ->whereIn('fc.department_id', $department_ids)
                    ->whereIn('fc.created_by', $created_by_ids)
                    ->whereIn('fc.status', [FirmContract::CO_HIEU_LUC, FirmContract::DANG_QUYET_TOAN, FirmContract::DA_QUYET_TOAN]);

                if($request->employee_id) {
                    $q->where('fc.created_by', $request->employee_id);
                }

            }, 'fc', function ($join) {
                $join->on('sub.contractable_id', '=', 'fc.id');
            })->groupBy('fc.created_by', 'fc.department_id', 'fc.company_id')
            ->select([
                    'fc.department_id',
                    'fc.created_by',
                    'fc.company_id',
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_contract_ary'),
                    DB::raw('JSON_ARRAYAGG(fc.province_id) as e_number_province_ary'),
                    DB::raw('JSON_ARRAYAGG(((CASE WHEN fc.approved_time < "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_number_customer_following_ary'),
                    DB::raw('JSON_ARRAYAGG(((CASE WHEN fc.approved_time >= "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_number_customer_common_ary'),
                    DB::raw('JSON_ARRAYAGG(((CASE WHEN fc.created_at > "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_number_customer_new_ary'),

                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.approved_time < "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_number_customer_following'),
                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.approved_time >= "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_number_customer_common'),
                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at > "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_number_customer_new'),

                    DB::raw('COUNT(*) as e_number_contract'),
                    DB::raw('COUNT(DISTINCT fc.customer_id) AS e_number_customer'),

                    DB::raw('SUM(fc.revenue_standard) as e_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_revenue_contract'),
                ]
            )
            ->get();

        foreach ($firm_contracts as $item) {
            $item['e_number_wr_contract_ary'] = [];
            $e_number_customer_following = json_decode($item['e_number_customer_following_ary'], true);
            $e_number_customer_common = json_decode($item['e_number_customer_common_ary'], true);
            $e_number_customer_new = json_decode($item['e_number_customer_new_ary'], true);
            $e_number_contract_ary = json_decode($item['e_number_contract_ary'], true);
            $e_number_province = json_decode($item['e_number_province_ary'], true);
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

            $item['e_number_province_ary'] = array_values(array_filter(array_unique($e_number_province),  function($item) {
                return $item !== null;
            })) ?? [];
            $employee->push(collect($item));
        }
        // hợp đồng dich vu thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($annex, $addition_annex) = GetDataForPlanImplementSaleService::getAnnexDataForWrContract($queryRevenueContract);

        $wr_contracts = AccountDetail::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'company_id',
                'contractable_id',
                'contractable_type',
            ])
                ->from('account_details')
                ->where('identify_number', 1311)
                ->where('contractable_type', WrServiceContract::class)
                ->whereNotIn('invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class]);
            $query->groupBy(['contractable_id']);
            $query = self::filterDate($request, $permissions, $query);

        }, 'sub')
            ->joinSub(function ($q) use ($saleCompany, $request, $annex, $addition_annex, $queryRevenueContract) {
                $q->select(['fc.id', 'fc.customer_id', 'fc.department_id',
                    'fc.created_by', 'fc.company_id', 'c.province_id', 'fc.approved_time',
                    'c.created_at',
                    DB::raw('(d.revenue_standard + COALESCE(addition_annex.revenue_standard, 0) - COALESCE(annex.revenue_standard, 0)) as revenue_standard'),
                    DB::raw('(d.revenue_contract) + COALESCE(addition_annex.revenue_contract, 0) + COALESCE(addition_annex.revenue_contract, 0) as revenue_contract'),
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
                    ->whereIn('fc.customer_id', $customer_ids)
                    ->whereIn('fc.department_id', $department_ids)
                    ->whereIn('fc.created_by', $created_by_ids)
                    ->whereIn('fc.status', [WrServiceContract::CO_HIEU_LUC, WrServiceContract::DANG_QUYET_TOAN, WrServiceContract::DA_QUYET_TOAN]);

                if($request->employee_id) {
                    $q->where('fc.created_by', $request->employee_id);
                }

            }, 'fc', function ($join) {
                $join->on('sub.contractable_id', '=', 'fc.id');
            })->groupBy('fc.created_by', 'fc.department_id', 'fc.company_id')
            ->select([
                    'fc.department_id',
                    'fc.created_by',
                    'fc.company_id',
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_wr_contract_ary'),
                    DB::raw('JSON_ARRAYAGG(fc.province_id) as e_number_province_ary'),
                    DB::raw('JSON_ARRAYAGG(((CASE WHEN fc.approved_time < "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_number_customer_following_ary'),
                    DB::raw('JSON_ARRAYAGG(((CASE WHEN fc.approved_time >= "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_number_customer_common_ary'),
                    DB::raw('JSON_ARRAYAGG(((CASE WHEN fc.created_at > "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_number_customer_new_ary'),

                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.approved_time < "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_wr_number_customer_following'),
                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.approved_time >= "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_wr_number_customer_common'),
                    DB::raw('GROUP_CONCAT( DISTINCT ((CASE WHEN fc.created_at > "'.Carbon::parse($saleCompany['approved_time'])->format('Y-m-d').'" THEN fc.customer_id END)) ) as e_wr_number_customer_new'),

                    DB::raw('COUNT(*) as e_number_wr_contract'),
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
    public static function getMarketEmplementEmployee(&$employee, $request, $permissions, $saleCompany, $queryRevenueContract, $firm_contract_ids, $wr_contract_ids) {
        $sortColumn = $request->sortColumn ?? 'created_at';
        $order = $request->sortOrder ?? 'DESC';
        // hợp đồng hãng thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($addition_annex, $annex) = GetDataForPlanImplementSaleService::getAnnexDataForFirmContract();

        $firm_contracts = FirmContract::query()
            ->fromSub(function ($q) use ($saleCompany, $request, $annex, $addition_annex, $firm_contract_ids, $permissions) {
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
                    'employee_infos.fullname',
                    DB::raw('fs.commission_sale as revenue_standard'),
                    DB::raw('(fctp.revenue_contract +  COALESCE(fcc.revenue_contract, 0)  + (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) - fs.redundancy_cost + COALESCE(annex.revenue_contract, 0)
                     + COALESCE(addition_annex.revenue_contract, 0)) as revenue_contract')
                ])
                    ->from('firm_contracts as fc')
                    ->join('firm_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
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
                    ->join('customers as c', 'fc.customer_id', '=', 'c.id')
                    ->join('departments', 'departments.id', '=', 'fc.department_id')
                    ->join('employees', 'fc.created_by', 'employees.id')
                    ->join('employee_infos', 'employees.employee_info_id', 'employee_infos.id')
                    ->where('fs.status', 2)
                    ->whereIn('fc.status', [FirmContract::CO_HIEU_LUC, FirmContract::DANG_QUYET_TOAN, FirmContract::DA_QUYET_TOAN]);
                   // ->whereIn('fc.id', $firm_contract_ids);

                if ($firm_contract_ids) {
                    $q->join('temp_firm_contract_ids as tci', 'fc.id', '=', 'tci.id');
                }

                $q = self::searchFilter($q, $request, $permissions);

            }, 'fc')->groupBy('fc.created_by', 'fc.department_id', 'fc.company_id')
            ->select([
                    'fc.department_id',
                    'fc.created_by',
                    'fc.company_id',
                    'fc.fullname',
                    'fc.name',
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_contract_ary'),
                    DB::raw('JSON_ARRAYAGG(fc.province_id) as e_number_province_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" AND fc.approved_time < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_following_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" AND fc.approved_time > "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_common_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at > "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_new_ary'),
                    DB::raw('SUM(fc.revenue_standard) as e_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_revenue_contract'),
                ]
            )->get()
            ;

        foreach ($firm_contracts as $item) {
            $item['e_number_wr_contract_ary'] = [];
            $e_number_customer_following = json_decode($item['e_number_customer_following_ary'], true);
            $e_number_customer_common = json_decode($item['e_number_customer_common_ary'], true);
            $e_number_customer_new = json_decode($item['e_number_customer_new_ary'], true);
            $e_number_contract_ary = json_decode($item['e_number_contract_ary'], true);
            $e_number_province = json_decode($item['e_number_province_ary'], true);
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

            $item['e_number_province_ary'] = array_values(array_filter(array_unique($e_number_province),  function($item) {
                return $item !== null;
            })) ?? [];

            $item['e_number_wr_contract_ary'] = [];
            $item['e_wr_commission_sale'] = 0;
            $item['e_wr_revenue_contract'] = 0;
            $employee->push(collect($item));
        }


        // hợp đồng dich vu thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($annex, $addition_annex) = GetDataForPlanImplementSaleService::getAnnexDataForWrContract($queryRevenueContract);

        $wr_contracts = WrServiceContract::query()
            ->fromSub(function ($q) use ($saleCompany, $request, $permissions, $annex, $addition_annex, $queryRevenueContract, $wr_contract_ids) {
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
                    'employee_infos.fullname',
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
                    ->join('employees', 'fc.created_by', 'employees.id')
                    ->join('employee_infos', 'employees.employee_info_id', 'employee_infos.id')
                    ->join('departments', 'departments.id', '=', 'fc.department_id')
                    ->where('fs.status', 2)
                    ->whereIn('fc.status', [WrServiceContract::CO_HIEU_LUC, WrServiceContract::DANG_QUYET_TOAN, WrServiceContract::DA_QUYET_TOAN]);
                    //->whereIn('fc.id', $wr_contract_ids);

                if ($wr_contract_ids) {
                    //$q->whereRaw("fc.id IN ($contractableIdsList)");
                    $q->join('temp_wr_contract_ids as wtci', 'fc.id', '=', 'wtci.id');
                    //$q->whereIn("fc.id", $contractableIds);
                }
                $q = self::searchFilter($q, $request, $permissions);

            }, 'fc')
            ->groupBy('fc.created_by', 'fc.department_id', 'fc.company_id')
            ->select([
                    'fc.department_id',
                    'fc.created_by',
                    'fc.company_id',
                    'fc.fullname',
                    'fc.name',
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_wr_contract_ary'),
                    DB::raw('JSON_ARRAYAGG(fc.revenue_standard) as e_revenue_standard'),
                    DB::raw('JSON_ARRAYAGG(fc.province_id) as e_number_province_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" AND fc.approved_time < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_following_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at < "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" AND fc.approved_time > "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_common_ary'),
                    DB::raw('JSON_ARRAYAGG(CASE WHEN fc.created_at > "' . Carbon::parse($saleCompany['approved_time'])->format('Y-m-d') . '" THEN fc.customer_id END) as e_number_customer_new_ary'),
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


                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NULL THEN cu.customer_id END) AS number_customer_common_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NULL THEN cu.customer_name END) AS number_customer_new_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NOT NULL THEN cu.customer_id END) AS number_customer_following_ary'),
                DB::raw('JSON_ARRAYAGG(p.province_id) AS number_province_ary'),

                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NULL THEN cu.customer_id END) AS number_customer_common'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NULL THEN CONVERT(cu.customer_name USING latin1) COLLATE latin1_general_cs END) AS number_customer_new'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NOT NULL THEN cu.customer_id END) AS number_customer_following'),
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
            $query->groupBy('c.company_id');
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
                'p.updated_at',
                DB::raw('SUM(cu.order_quantity) as order_quantity'),
                DB::raw('SUM(cu.order_quantity_value) as order_quantity_value'),
                DB::raw('SUM(cu.standard_sale) as standard_sale'),
                DB::raw('SUM(cu.settlement_standard_value) as settlement_standard_value'),
                DB::raw('JSON_ARRAYAGG(p.province_id) AS number_province_ary'),
                DB::raw('SUM(cu.service_quantity_value) as service_quantity_value'),
                DB::raw('SUM(cu.service_standard_sale) as service_standard_sale'),
                DB::raw('SUM(cu.total_quantity) as total_quantity'),
                DB::raw('SUM(cu.total_quantity_value) as total_quantity_value'),
                DB::raw('SUM(cu.total_standard_sale) as total_standard_sale'),

                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NULL THEN cu.customer_id END) AS number_customer_common'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NULL CONVERT(cu.customer_name USING latin1) COLLATE latin1_general_cs END) AS number_customer_new'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NOT NULL THEN cu.customer_id END) AS number_customer_following'),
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
        return  SalesCompanyPlan::fromSub(function($query) use ($request, $permissions) {
            $query->select([
                'c.company_id',
                'd.department_id',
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

                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NULL THEN cu.customer_id END) AS number_customer_common_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NULL THEN cu.customer_name END) AS number_customer_new_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NOT NULL THEN cu.customer_id END) AS number_customer_following_ary'),

                DB::raw('JSON_ARRAYAGG(p.province_id) AS number_province_ary'),

                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NULL THEN cu.customer_id END) AS number_customer_common'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NULL THEN CONVERT(cu.customer_name USING latin1) COLLATE latin1_general_cs END) AS number_customer_new'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NOT NULL THEN cu.customer_id END) AS number_customer_following'),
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
            $query->groupBy(['d.department_id', 'c.company_id']);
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

                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NULL THEN cu.customer_id END) AS number_customer_common_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NULL THEN cu.customer_name END) AS number_customer_new_ary'),
                DB::raw('JSON_ARRAYAGG(CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NOT NULL THEN cu.customer_id END) AS number_customer_following_ary'),
                DB::raw('JSON_ARRAYAGG(p.province_id) AS number_province_ary'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NULL THEN cu.customer_id END) AS number_customer_common'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NULL THEN CONVERT(cu.customer_name USING latin1) COLLATE latin1_general_cs END) AS number_customer_new'),
                DB::raw('COUNT(DISTINCT CASE WHEN cu.customer_id IS NOT NULL AND cu.customer_contact IS NOT NULL THEN cu.customer_id END) AS number_customer_following'),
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
                ]);
        }, 'sub')
            ->select(['*', DB::raw('number_customer_common + number_customer_new + number_customer_following AS total_number_customer')])
            ->orderBy($sortColumn, $order)
            ->get();
    }

    public static function filterDate($request, $permissions, $query)
    {
//        if (isset($request->year)) {
//            $query->whereYear('account_details.invoiceable_date_accounting', $request->year);
//        }
//
//        if (isset($request->from_month)) {
//            $query->whereMonth('account_details.invoiceable_date_accounting', '>=', $request->from_month);
//        }
//
//        if (isset($request->to_month)) {
//            $query->whereMonth('account_details.invoiceable_date_accounting', '<=', $request->to_month);
//        }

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

        if ($request->employee_id) {
            $query->where('contract_created_by', $request->employee_id);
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

    public static function searchCommisionSaleSettlement($request, $query)
    {
        if (isset($request->from_month)) {
            $query->whereMonth('sc.approved_time', '>=', $request->from_month);
        }
        if (isset($request->to_month)) {
            $query->whereMonth('sc.approved_time', '<=', $request->to_month);
        }

        if (isset($request->year)) {
            $query->whereYear('sc.approved_time', $request->year);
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
            $e_number_customer_following = json_decode($item['e_number_customer_following_ary'], true);
            $e_number_customer_common = json_decode($item['e_number_customer_common_ary'], true);
            $e_number_customer_new = json_decode($item['e_number_customer_new_ary'], true);
            $e_number_wr_contract_ary = json_decode($item['e_number_wr_contract_ary'], true);
            $e_number_province = json_decode($item['e_number_province_ary'], true);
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

            $merged_e_number_province_ary = array_unique(array_merge($co['e_number_province_ary'], $e_number_province));
            $co['e_number_province_ary'] = array_values(array_filter(array_unique($merged_e_number_province_ary),  function($item) {
                return $item !== null;
            })) ?? [];

            //
            $e_number_customer_common_ary_ = $item['e_number_customer_common_ary'];

            $e_number_customer_following_ = explode(',',  $item['e_wr_number_customer_following']);
            $array = array_map('intval', $e_number_customer_following_);

            $intersection = array_intersect( $item['e_number_customer_common_ary'], $array);

            foreach ($intersection as $number) {
                $key = array_search($number, $e_number_customer_common_ary_);

                if ($key !== false) {
                    unset($e_number_customer_common_ary_[$key]);
                }
            }

            $item['e_number_customer_common_ary'] = $e_number_customer_common_ary_;

            $item['e_wr_number_customer_common'] = implode(',' , $e_number_customer_common_ary_);
            //

            $merged_number_customer_following_ary = array_unique(array_merge($co['e_number_customer_following_ary'], $item['e_number_customer_following_ary']));
            $merged_e_number_customer_common_ary = array_unique(array_merge($co['e_number_customer_common_ary'], $item['e_number_customer_common_ary']));
            $merged_e_number_customer_new_ary = array_unique(array_merge($co['e_number_customer_new_ary'], $item['e_number_customer_new_ary']));

            $co['e_number_customer_following_ary'] = array_values($merged_number_customer_following_ary);
//            $co['e_number_customer_following'] = count($co['e_number_customer_following_ary']);
            $co['e_number_customer_common_ary'] = array_values(array_diff($merged_e_number_customer_common_ary, $merged_number_customer_following_ary));

//            $co['e_number_customer_common'] = count($co['e_number_customer_common_ary']);
            $co['e_number_customer_new_ary'] = array_values($merged_e_number_customer_new_ary);
//            $co['e_number_customer_new'] = count($co['e_number_customer_new_ary']);

            $co['e_wr_number_customer_following'] = $item['e_wr_number_customer_following'];
            $co['e_wr_number_customer_common'] = $item['e_wr_number_customer_common'];
            $co['e_wr_number_customer_new'] = $item['e_wr_number_customer_new'];
            $co['e_number_wr_contract'] = $item['e_number_wr_contract'];
            $co['e_wr_commission_sale'] = $item['e_wr_commission_sale'];
            $co['e_wr_number_customer'] = $item['e_wr_number_customer'];
            $co['e_wr_revenue_contract'] = $item['e_wr_revenue_contract'];
        } else {
            $company->push(collect($item));
        }

    }

    public static function pushDatasProvince(&$province, $item) {
        $co = $province->where('province_id', $item['province_id'])->first();
        if ($co) {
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
            $e_number_customer_following = json_decode($item['e_number_customer_following_ary'], true);
            $e_number_customer_common = json_decode($item['e_number_customer_common_ary'], true);
            $e_number_customer_new = json_decode($item['e_number_customer_new_ary'], true);
            $e_number_wr_contract_ary = json_decode($item['e_number_wr_contract_ary'], true);
            $e_number_province = json_decode($item['e_number_province_ary'], true);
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

            $merged_e_number_province_ary = array_unique(array_merge($co['e_number_province_ary'], $e_number_province));
            $co['e_number_province_ary'] = array_values(array_filter(array_unique($merged_e_number_province_ary),  function($item) {
                return $item !== null;
            })) ?? [];

            //
            $e_number_customer_common_ary_ = $item['e_number_customer_common_ary'];

            $e_number_customer_following_ = explode(',',  $item['e_wr_number_customer_following']);
            $array = array_map('intval', $e_number_customer_following_);

            $intersection = array_intersect( $item['e_number_customer_common_ary'], $array);

            foreach ($intersection as $number) {
                $key = array_search($number, $e_number_customer_common_ary_);

                if ($key !== false) {
                    unset($e_number_customer_common_ary_[$key]);
                }
            }

            $item['e_number_customer_common_ary'] = $e_number_customer_common_ary_;

            $item['e_wr_number_customer_common'] = implode(',' , $e_number_customer_common_ary_);
            //

            $merged_number_customer_following_ary = array_unique(array_merge($co['e_number_customer_following_ary'], $item['e_number_customer_following_ary']));
            $merged_e_number_customer_common_ary = array_unique(array_merge($co['e_number_customer_common_ary'], $item['e_number_customer_common_ary']));
            $merged_e_number_customer_new_ary = array_unique(array_merge($co['e_number_customer_new_ary'], $item['e_number_customer_new_ary']));

            $co['e_number_customer_following_ary'] = array_values($merged_number_customer_following_ary);
//            $co['e_number_customer_following'] = count($co['e_number_customer_following_ary']);
            $co['e_number_customer_common_ary'] = array_values(array_diff($merged_e_number_customer_common_ary, $merged_number_customer_following_ary));

//            $co['e_number_customer_common'] = count($co['e_number_customer_common_ary']);
            $co['e_number_customer_new_ary'] = array_values($merged_e_number_customer_new_ary);
//            $co['e_number_customer_new'] = count($co['e_number_customer_new_ary']);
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
        $co = $employee->where('company_id', $item['company_id'])
            ->where('department_id', $item['department_id'])
            ->where('created_by', $item['created_by'])
            ->first();

        if ($co) {
            $e_number_customer_following = json_decode($item['e_number_customer_following_ary'], true);
            $e_number_customer_common = json_decode($item['e_number_customer_common_ary'], true);
            $e_number_customer_new = json_decode($item['e_number_customer_new_ary'], true);
            $e_number_wr_contract_ary = json_decode($item['e_number_wr_contract_ary'], true);
            $e_number_province = json_decode($item['e_number_province_ary'], true);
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

            $merged_e_number_province_ary = array_unique(array_merge($co['e_number_province_ary'], $e_number_province));

            $co['e_number_province_ary'] = array_values(array_filter(array_unique($merged_e_number_province_ary),  function($item) {
                return $item !== null;
            })) ?? [];

            //
            // $e_number_customer_common_ary_ = $item['e_number_customer_common_ary'];

            // $e_number_customer_following_ = explode(',',  $item['e_wr_number_customer_following']);
            // $array = array_map('intval', $e_number_customer_following_);

            // $intersection = array_intersect( $item['e_number_customer_common_ary'], $array);

            // foreach ($intersection as $number) {
            //     $key = array_search($number, $e_number_customer_common_ary_);

            //     if ($key !== false) {
            //         unset($e_number_customer_common_ary_[$key]);
            //     }
            // }

            // $item['e_number_customer_common_ary'] = $e_number_customer_common_ary_;

            // $item['e_wr_number_customer_common'] = implode(',' , $e_number_customer_common_ary_);
            //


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
            $e_number_province = json_decode($item['e_number_province_ary'], true);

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

            $merged_e_number_province_ary = array_unique($e_number_province);
            $item['e_number_province_ary'] = array_values(array_filter(array_unique($merged_e_number_province_ary),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_contract_ary'] = [];
            $item['e_commission_sale'] = 0;
            $item['e_revenue_contract'] = 0;
            $employee->push(collect($item));
        }
    }

    public static function printDataTable($data, $request, $permissions)
    {
        $rows = '';
        if ($permissions['is_all_company'] || $permissions['is_company']) {
            foreach ($data['data'] as $index => $company) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $company['name']). '</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>KH</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['total_number_customer']) && $company['total_number_customer'] != 0 ? formatCurrency($company['total_number_customer']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['number_customer_following']) && $company['number_customer_following'] != 0 ? formatCurrency($company['number_customer_following']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['number_customer_common']) && $company['number_customer_common'] != 0 ? formatCurrency($company['number_customer_common']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['number_customer_new']) && $company['number_customer_new'] != 0 ? formatCurrency($company['number_customer_new']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['number_province']) && $company['number_province'] != 0 ? formatCurrency($company['number_province']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['settlement_standard_value']) && $company['settlement_standard_value'] != 0 ? formatCurrency($company['settlement_standard_value']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['order_quantity']) && $company['order_quantity'] != 0 ? formatCurrency($company['order_quantity']) : formatCurrency($company['order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['order_quantity_value']) && $company['order_quantity_value'] != 0 ? formatCurrency($company['order_quantity_value']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['standard_sale']) && $company['standard_sale'] != 0 ? formatCurrency($company['standard_sale']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['service_quantity']) && $company['service_quantity'] != 0 ? formatCurrency($company['service_quantity']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['service_quantity_value']) && $company['service_quantity_value'] != 0 ? formatCurrency($company['service_quantity_value']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['service_standard_sale']) && $company['service_standard_sale'] != 0 ? formatCurrency($company['service_standard_sale']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['total_quantity']) && $company['total_quantity'] != 0 ? formatCurrency($company['total_quantity']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['total_quantity_value']) && $company['total_quantity_value'] != 0 ? formatCurrency($company['total_quantity_value']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['total_standard_sale']) && $company['total_standard_sale'] != 0 ? formatCurrency($company['total_standard_sale']) : '') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>TH</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_total_number_customer']) && $company['e_total_number_customer'] != 0 ? formatCurrency($company['e_total_number_customer']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_customer_following']) && $company['e_number_customer_following'] != 0 ? formatCurrency($company['e_number_customer_following']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_customer_common']) && $company['e_number_customer_common'] != 0 ? formatCurrency($company['e_number_customer_common']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_customer_new']) && $company['e_number_customer_new'] != 0 ? formatCurrency($company['e_number_customer_new']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_province']) && $company['e_number_province'] != 0 ? formatCurrency($company['e_number_province']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_commission_sale_settlement']) && $company['e_commission_sale_settlement'] != 0 ? formatCurrency($company['e_commission_sale_settlement']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_contract']) && $company['e_number_contract'] != 0 ? formatCurrency($company['e_number_contract']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_revenue_contract']) && $company['e_revenue_contract'] != 0 ? formatCurrency($company['e_revenue_contract']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_commission_sale']) && $company['e_commission_sale'] != 0 ? formatCurrency($company['e_commission_sale']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_wr_contract']) && $company['e_number_wr_contract'] != 0 ? formatCurrency($company['e_number_wr_contract']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_wr_revenue_contract']) && $company['e_wr_revenue_contract'] != 0 ? formatCurrency($company['e_wr_revenue_contract']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_wr_commission_sale']) && $company['e_wr_commission_sale'] != 0 ? formatCurrency($company['e_wr_commission_sale']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_total_contract_quantity']) && $company['e_total_contract_quantity'] != 0 ? formatCurrency($company['e_total_contract_quantity']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_total_revenue_contract']) && $company['e_total_revenue_contract'] != 0 ? formatCurrency($company['e_total_revenue_contract']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_total_commission_sale_value']) && $company['e_total_commission_sale_value'] != 0 ? formatCurrency($company['e_total_commission_sale_value']) : '') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ HT</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_total_number_customer']) && $company['per_total_number_customer'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_total_number_customer']) && $company['per_total_number_customer'] != 0 ? formatCurrency($company['per_total_number_customer'], 2) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_number_customer_following']) && $company['per_number_customer_following'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_number_customer_following']) && $company['per_number_customer_following'] != 0 ? formatCurrency($company['per_number_customer_following'], 2) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_number_customer_common']) && $company['per_number_customer_common'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_number_customer_common']) && $company['per_number_customer_common'] != 0 ? formatCurrency($company['per_number_customer_common'], 2) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_number_customer_new']) && $company['per_number_customer_new'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_number_customer_new']) && $company['per_number_customer_new'] != 0 ? formatCurrency($company['per_number_customer_new'], 2) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_number_province']) && $company['per_number_province'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_number_province']) && $company['per_number_province'] != 0 ? formatCurrency($company['per_number_province'], 2) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_settlement_standard_value']) && $company['per_settlement_standard_value'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_settlement_standard_value']) && $company['per_settlement_standard_value'] != 0 ? formatCurrency($company['per_settlement_standard_value'], 2) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_order_quantity']) && $company['per_order_quantity'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_order_quantity']) && $company['per_order_quantity'] != 0 ? formatCurrency($company['per_order_quantity'], 2) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_order_quantity_value']) && $company['per_order_quantity_value'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_order_quantity_value']) && $company['per_order_quantity_value'] != 0 ? formatCurrency($company['per_order_quantity_value'], 2) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_standard_sale']) && $company['per_standard_sale'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_standard_sale']) && $company['per_standard_sale'] != 0 ? formatCurrency($company['per_standard_sale'], 2) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_service_quantity']) && $company['per_service_quantity'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_service_quantity']) && $company['per_service_quantity'] != 0 ? formatCurrency($company['per_service_quantity'], 2) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_service_quantity_value']) && $company['per_service_quantity_value'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_service_quantity_value']) && $company['per_service_quantity_value'] != 0 ? formatCurrency($company['per_service_quantity_value'], 2) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_service_standard_sale']) && $company['per_service_standard_sale'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_service_standard_sale']) && $company['per_service_standard_sale'] != 0 ? formatCurrency($company['per_service_standard_sale'], 2) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_total_quantity']) && $company['per_total_quantity'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_total_quantity']) && $company['per_total_quantity'] != 0 ? formatCurrency($company['per_total_quantity'], 2) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_total_quantity_value']) && $company['per_total_quantity_value'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_total_quantity_value']) && $company['per_total_quantity_value'] != 0 ? formatCurrency($company['per_total_quantity_value'], 2) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_total_standard_sale']) && $company['per_total_standard_sale'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_total_standard_sale']) && $company['per_total_standard_sale'] != 0 ? formatCurrency($company['per_total_standard_sale'], 2) : '-') .'%</b></td>';
                $rows .= '</tr>';
                foreach ($company['department'] as $departmentIndex => $department) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: left;" rowspan="3"><b>'. ($index + 1) .'.'. ($departmentIndex + 1) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $department['name']). '</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left; color: #0000ff;"><b>KH</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['total_number_customer']) && $department['total_number_customer'] != 0 ? formatCurrency($department['total_number_customer']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['number_customer_following']) && $department['number_customer_following'] != 0 ? formatCurrency($department['number_customer_following']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['number_customer_common']) && $department['number_customer_common'] != 0 ? formatCurrency($department['number_customer_common']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['number_customer_new']) && $department['number_customer_new'] != 0 ? formatCurrency($department['number_customer_new']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['number_province']) && $department['number_province'] != 0 ? formatCurrency($department['number_province']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['settlement_standard_value']) && $department['settlement_standard_value'] != 0 ? formatCurrency($department['settlement_standard_value']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['order_quantity']) && $department['order_quantity'] != 0 ? formatCurrency($department['order_quantity']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['order_quantity_value']) && $department['order_quantity_value'] != 0 ? formatCurrency($department['order_quantity_value']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['standard_sale']) && $department['standard_sale'] != 0 ? formatCurrency($department['standard_sale']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['service_quantity']) && $department['service_quantity'] != 0 ? formatCurrency($department['service_quantity']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['service_quantity_value']) && $department['service_quantity_value'] != 0 ? formatCurrency($department['service_quantity_value']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['service_standard_sale']) && $department['service_standard_sale'] != 0 ? formatCurrency($department['service_standard_sale']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['total_quantity']) && $department['total_quantity'] != 0 ? formatCurrency($department['total_quantity']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['total_quantity_value']) && $department['total_quantity_value'] != 0 ? formatCurrency($department['total_quantity_value']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['total_standard_sale']) && $department['total_standard_sale'] != 0 ? formatCurrency($department['total_standard_sale']) : '') .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left; color: #0000ff;"><b>TH</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_total_number_customer']) && $department['e_total_number_customer'] != 0 ? formatCurrency($department['e_total_number_customer']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_number_customer_following']) && $department['e_number_customer_following'] != 0 ? formatCurrency($department['e_number_customer_following']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_number_customer_common']) && $department['e_number_customer_common'] != 0 ? formatCurrency($department['e_number_customer_common']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_number_customer_new']) && $department['e_number_customer_new'] != 0 ? formatCurrency($department['e_number_customer_new']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_number_province']) && $department['e_number_province'] != 0 ? formatCurrency($department['e_number_province']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_commission_sale_settlement']) && $department['e_commission_sale_settlement'] != 0 ? formatCurrency($department['e_commission_sale_settlement']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_number_contract']) && $department['e_number_contract'] != 0 ? formatCurrency($department['e_number_contract']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_revenue_contract']) && $department['e_revenue_contract'] != 0 ? formatCurrency($department['e_revenue_contract']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_commission_sale']) && $department['e_commission_sale'] != 0 ? formatCurrency($department['e_commission_sale']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_number_wr_contract']) && $department['e_number_wr_contract'] != 0 ? formatCurrency($department['e_number_wr_contract']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_wr_revenue_contract']) && $department['e_wr_revenue_contract'] != 0 ? formatCurrency($department['e_wr_revenue_contract']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_wr_commission_sale']) && $department['e_wr_commission_sale'] != 0 ? formatCurrency($department['e_wr_commission_sale']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_total_contract_quantity']) && $department['e_total_contract_quantity'] != 0 ? formatCurrency($department['e_total_contract_quantity']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_total_revenue_contract']) && $department['e_total_revenue_contract'] != 0 ? formatCurrency($department['e_total_revenue_contract']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_total_commission_sale_value']) && $department['e_total_commission_sale_value'] != 0 ? formatCurrency($department['e_total_commission_sale_value']) : '') .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left; color: #0000ff;"><b>Tỷ lệ HT</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_total_number_customer']) && $department['per_total_number_customer'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_total_number_customer']) && $department['per_total_number_customer'] != 0 ? formatCurrency($department['per_total_number_customer'], 2) :'-') .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_number_customer_following']) && $department['per_number_customer_following'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_number_customer_following']) && $department['per_number_customer_following'] != 0 ? formatCurrency($department['per_number_customer_following'], 2) : '-') .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_number_customer_common']) && $department['per_number_customer_common'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_number_customer_common']) && $department['per_number_customer_common'] != 0 ? formatCurrency($department['per_number_customer_common'], 2) : '-') .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_number_customer_new']) && $department['per_number_customer_new'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_number_customer_new']) && $department['per_number_customer_new'] != 0 ? formatCurrency($department['per_number_customer_new'], 2) : '-') .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_number_province']) && $department['per_number_province'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_number_province']) && $department['per_number_province'] != 0 ? formatCurrency($department['per_number_province'], 2) : '-') .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_settlement_standard_value']) && $department['per_settlement_standard_value'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_settlement_standard_value']) && $department['per_settlement_standard_value'] != 0 ? formatCurrency($department['per_settlement_standard_value'], 2) : '-') .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_order_quantity']) && $department['per_order_quantity'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_order_quantity']) && $department['per_order_quantity'] != 0 ? formatCurrency($department['per_order_quantity'], 2) : '-') .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_order_quantity_value']) && $department['per_order_quantity_value'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_order_quantity_value']) && $department['per_order_quantity_value'] != 0 ? formatCurrency($department['per_order_quantity_value'], 2) : '-') .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_standard_sale']) && $department['per_standard_sale'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_standard_sale']) && $department['per_standard_sale'] != 0 ? formatCurrency($department['per_standard_sale'], 2) : '-') .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_service_quantity']) && $department['per_service_quantity'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_service_quantity']) && $department['per_service_quantity'] != 0 ? formatCurrency($department['per_service_quantity'], 2) : '-') .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_service_quantity_value']) && $department['per_service_quantity_value'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_service_quantity_value']) && $department['per_service_quantity_value'] != 0 ? formatCurrency($department['per_service_quantity_value'], 2) : '-') .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_service_standard_sale']) && $department['per_service_standard_sale'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_service_standard_sale']) && $department['per_service_standard_sale'] != 0 ? formatCurrency($department['per_service_standard_sale'], 2) : '-') .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_total_quantity']) && $department['per_total_quantity'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_total_quantity']) && $department['per_total_quantity'] != 0 ? formatCurrency($department['per_total_quantity'], 2) : '-') .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_total_quantity_value']) && $department['per_total_quantity_value'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_total_quantity_value']) && $department['per_total_quantity_value'] != 0 ? formatCurrency($department['per_total_quantity_value'], 2) : '-') .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_total_standard_sale']) && $department['per_total_standard_sale'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_total_standard_sale']) && $department['per_total_standard_sale'] != 0 ? formatCurrency($department['per_total_standard_sale'], 2) : '-') .'%</b></td>';
                    $rows .= '</tr>';
                    if (isset($request->expand) && $request->expand) {
                        foreach ($department['employee'] as $employeeindex => $employee) {
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($index + 1) .'.'. ($departmentIndex + 1) .'.'. ($employeeindex + 1) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $employee['fullname']). '</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">KH</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_number_customer']) && $employee['total_number_customer'] != 0 ? formatCurrency($employee['total_number_customer']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_following']) && $employee['number_customer_following'] != 0 ? formatCurrency($employee['number_customer_following']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_common']) && $employee['number_customer_common'] != 0 ? formatCurrency($employee['number_customer_common']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_new']) && $employee['number_customer_new'] != 0 ? formatCurrency($employee['number_customer_new']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_province']) && $employee['number_province'] != 0 ? formatCurrency($employee['number_province']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['settlement_standard_value']) && $employee['settlement_standard_value'] != 0 ? formatCurrency($employee['settlement_standard_value']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['order_quantity']) && $employee['order_quantity'] != 0 ? formatCurrency($employee['order_quantity']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['order_quantity_value']) && $employee['order_quantity_value'] != 0 ? formatCurrency($employee['order_quantity_value']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['standard_sale']) && $employee['standard_sale'] != 0 ? formatCurrency($employee['standard_sale']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_quantity']) && $employee['service_quantity'] != 0 ? formatCurrency($employee['service_quantity']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_quantity_value']) && $employee['service_quantity_value'] != 0 ? formatCurrency($employee['service_quantity_value']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_standard_sale']) && $employee['service_standard_sale'] != 0 ? formatCurrency($employee['service_standard_sale']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity']) && $employee['total_quantity'] != 0 ? formatCurrency($employee['total_quantity']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity_value']) && $employee['total_quantity_value'] != 0 ? formatCurrency($employee['total_quantity_value']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_standard_sale']) && $employee['total_standard_sale'] != 0 ? formatCurrency($employee['total_standard_sale']) : '') .'</td>';
                            $rows .= '</tr>';
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">TH</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_number_customer']) && $employee['e_total_number_customer'] != 0 ? formatCurrency($employee['e_total_number_customer']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_following']) && $employee['e_number_customer_following'] != 0 ? formatCurrency($employee['e_number_customer_following']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_common']) && $employee['e_number_customer_common'] != 0 ? formatCurrency($employee['e_number_customer_common']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_new']) && $employee['e_number_customer_new'] != 0 ? formatCurrency($employee['e_number_customer_new']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_province']) && $employee['e_number_province'] != 0 ? formatCurrency($employee['e_number_province']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_commission_sale_settlement']) && $employee['e_commission_sale_settlement'] != 0 ? formatCurrency($employee['e_commission_sale_settlement']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_contract']) && $employee['e_number_contract'] != 0 ? formatCurrency($employee['e_number_contract']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_revenue_contract']) && $employee['e_revenue_contract'] != 0 ? formatCurrency($employee['e_revenue_contract']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_commission_sale']) && $employee['e_commission_sale'] != 0 ? formatCurrency($employee['e_commission_sale']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_wr_contract']) && $employee['e_number_wr_contract'] != 0 ? formatCurrency($employee['e_number_wr_contract']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_wr_revenue_contract']) && $employee['e_wr_revenue_contract'] != 0 ? formatCurrency($employee['e_wr_revenue_contract']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_wr_commission_sale']) && $employee['e_wr_commission_sale'] != 0 ? formatCurrency($employee['e_wr_commission_sale']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_contract_quantity']) && $employee['e_total_contract_quantity'] != 0 ? formatCurrency($employee['e_total_contract_quantity']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_revenue_contract']) && $employee['e_total_revenue_contract'] != 0 ? formatCurrency($employee['e_total_revenue_contract']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_commission_sale_value']) && $employee['e_total_commission_sale_value'] != 0 ? formatCurrency($employee['e_total_commission_sale_value']) : '') .'</td>';
                            $rows .= '</tr>';
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ HT</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_total_number_customer']) && $employee['per_total_number_customer'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_total_number_customer']) && $employee['per_total_number_customer'] != 0 ? formatCurrency($employee['per_total_number_customer'], 2) : '-') .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_number_customer_following']) && $employee['per_number_customer_following'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_number_customer_following']) && $employee['per_number_customer_following'] != 0 ? formatCurrency($employee['per_number_customer_following'], 2) : '-') .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_number_customer_common']) && $employee['per_number_customer_common'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_number_customer_common']) && $employee['per_number_customer_common'] != 0 ? formatCurrency($employee['per_number_customer_common'], 2) : '-') .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_number_customer_new']) && $employee['per_number_customer_new'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_number_customer_new']) && $employee['per_number_customer_new'] != 0 ? formatCurrency($employee['per_number_customer_new'], 2) : '-') .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_number_province']) && $employee['per_number_province'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_number_province']) && $employee['per_number_province'] != 0 ? formatCurrency($employee['per_number_province'], 2) : '-') .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_settlement_standard_value']) && $employee['per_settlement_standard_value'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_settlement_standard_value']) && $employee['per_settlement_standard_value'] != 0 ? formatCurrency($employee['per_settlement_standard_value'], 2) : '-') .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_order_quantity']) && $employee['per_order_quantity'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_order_quantity']) && $employee['per_order_quantity'] != 0 ? formatCurrency($employee['per_order_quantity'], 2) : '-') .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_order_quantity_value']) && $employee['per_order_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_order_quantity_value']) && $employee['per_order_quantity_value'] != 0 ? formatCurrency($employee['per_order_quantity_value'], 2) : '-') .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_standard_sale']) && $employee['per_standard_sale'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_standard_sale']) && $employee['per_standard_sale'] != 0 ? formatCurrency($employee['per_standard_sale'], 2) : '-') .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_service_quantity']) && $employee['per_service_quantity'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_service_quantity']) && $employee['per_service_quantity'] != 0 ? formatCurrency($employee['per_service_quantity'], 2) : '-') .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_service_quantity_value']) && $employee['per_service_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_service_quantity_value']) && $employee['per_service_quantity_value'] != 0 ? formatCurrency($employee['per_service_quantity_value'], 2) : '-') .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_service_standard_sale']) && $employee['per_service_standard_sale'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_service_standard_sale']) && $employee['per_service_standard_sale'] != 0 ? formatCurrency($employee['per_service_standard_sale'], 2) : '-') .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_total_quantity']) && $employee['per_total_quantity'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_total_quantity']) && $employee['per_total_quantity'] != 0 ? formatCurrency($employee['per_total_quantity'], 2) : '-') .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_total_quantity_value']) && $employee['per_total_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_total_quantity_value']) && $employee['per_total_quantity_value'] != 0 ? formatCurrency($employee['per_total_quantity_value'], 2) : '-') .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_total_standard_sale']) && $employee['per_total_standard_sale'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_total_standard_sale']) && $employee['per_total_standard_sale'] != 0 ? formatCurrency($employee['per_total_standard_sale'], 2) : '-') .'%</td>';
                            $rows .= '</tr>';
                        }
                    }
                }
            }
        } elseif($permissions['is_department'] || $permissions['is_part']) {
            foreach ($data['data'] as $departmentIndex => $department) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: left;" rowspan="3"><b>'. ($departmentIndex + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $department['name']). '</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left; color: #0000ff;"><b>KH</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['total_number_customer']) && $department['total_number_customer'] != 0 ? formatCurrency($department['total_number_customer']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['number_customer_following']) && $department['number_customer_following'] != 0 ? formatCurrency($department['number_customer_following']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['number_customer_common']) && $department['number_customer_common'] != 0 ? formatCurrency($department['number_customer_common']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['number_customer_new']) && $department['number_customer_new'] != 0 ? formatCurrency($department['number_customer_new']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['number_province']) && $department['number_province'] != 0 ? formatCurrency($department['number_province']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['settlement_standard_value']) && $department['settlement_standard_value'] != 0 ? formatCurrency($department['settlement_standard_value']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['order_quantity']) && $department['order_quantity'] != 0 ? formatCurrency($department['order_quantity']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['order_quantity_value']) && $department['order_quantity_value'] != 0 ? formatCurrency($department['order_quantity_value']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['standard_sale']) && $department['standard_sale'] != 0 ? formatCurrency($department['standard_sale']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['service_quantity']) && $department['service_quantity'] != 0 ? formatCurrency($department['service_quantity']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['service_quantity_value']) && $department['service_quantity_value'] != 0 ? formatCurrency($department['service_quantity_value']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['service_standard_sale']) && $department['service_standard_sale'] != 0 ? formatCurrency($department['service_standard_sale']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['total_quantity']) && $department['total_quantity'] != 0 ? formatCurrency($department['total_quantity']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['total_quantity_value']) && $department['total_quantity_value'] != 0 ? formatCurrency($department['total_quantity_value']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['total_standard_sale']) && $department['total_standard_sale'] != 0 ? formatCurrency($department['total_standard_sale']) : '') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left; color: #0000ff;"><b>TH</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_total_number_customer']) && $department['e_total_number_customer'] != 0 ? formatCurrency($department['e_total_number_customer']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_number_customer_following']) && $department['e_number_customer_following'] != 0 ? formatCurrency($department['e_number_customer_following']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_number_customer_common']) && $department['e_number_customer_common'] != 0 ? formatCurrency($department['e_number_customer_common']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_number_customer_new']) && $department['e_number_customer_new'] != 0 ? formatCurrency($department['e_number_customer_new']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_number_province']) && $department['e_number_province'] != 0 ? formatCurrency($department['e_number_province']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_commission_sale_settlement']) && $department['e_commission_sale_settlement'] != 0 ? formatCurrency($department['e_commission_sale_settlement']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_number_contract']) && $department['e_number_contract'] != 0 ? formatCurrency($department['e_number_contract']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_revenue_contract']) && $department['e_revenue_contract'] != 0 ? formatCurrency($department['e_revenue_contract']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_commission_sale']) && $department['e_commission_sale'] != 0 ? formatCurrency($department['e_commission_sale']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_number_wr_contract']) && $department['e_number_wr_contract'] != 0 ? formatCurrency($department['e_number_wr_contract']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_wr_revenue_contract']) && $department['e_wr_revenue_contract'] != 0 ? formatCurrency($department['e_wr_revenue_contract']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_wr_commission_sale']) && $department['e_wr_commission_sale'] != 0 ? formatCurrency($department['e_wr_commission_sale']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_total_contract_quantity']) && $department['e_total_contract_quantity'] != 0 ? formatCurrency($department['e_total_contract_quantity']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_total_revenue_contract']) && $department['e_total_revenue_contract'] != 0 ? formatCurrency($department['e_total_revenue_contract']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_total_commission_sale_value']) && $department['e_total_commission_sale_value'] != 0 ? formatCurrency($department['e_total_commission_sale_value']) : '') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left; color: #0000ff;"><b>Tỷ lệ HT</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_total_number_customer']) && $department['per_total_number_customer'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_total_number_customer']) && $department['per_total_number_customer'] != 0 ? formatCurrency($department['per_total_number_customer'], 2) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_number_customer_following']) && $department['per_number_customer_following'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_number_customer_following']) && $department['per_number_customer_following'] != 0 ? formatCurrency($department['per_number_customer_following'], 2) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_number_customer_common']) && $department['per_number_customer_common'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_number_customer_common']) && $department['per_number_customer_common'] != 0 ? formatCurrency($department['per_number_customer_common'], 2) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_number_customer_new']) && $department['per_number_customer_new'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_number_customer_new']) && $department['per_number_customer_new'] != 0 ? formatCurrency($department['per_number_customer_new'], 2) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_number_province']) && $department['per_number_province'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_number_province']) && $department['per_number_province'] != 0 ? formatCurrency($department['per_number_province'], 2) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_settlement_standard_value']) && $department['per_settlement_standard_value'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_settlement_standard_value']) && $department['per_settlement_standard_value'] != 0 ? formatCurrency($department['per_settlement_standard_value'], 2) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_order_quantity']) && $department['per_order_quantity'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_order_quantity']) && $department['per_order_quantity'] != 0 ? formatCurrency($department['per_order_quantity'], 2) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_order_quantity_value']) && $department['per_order_quantity_value'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_order_quantity_value']) && $department['per_order_quantity_value'] != 0 ? formatCurrency($department['per_order_quantity_value'], 2) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_standard_sale']) && $department['per_standard_sale'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_standard_sale']) && $department['per_standard_sale'] != 0 ? formatCurrency($department['per_standard_sale'], 2) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_service_quantity']) && $department['per_service_quantity'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_service_quantity']) && $department['per_service_quantity'] != 0 ? formatCurrency($department['per_service_quantity'], 2) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_service_quantity_value']) && $department['per_service_quantity_value'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_service_quantity_value']) && $department['per_service_quantity_value'] != 0 ? formatCurrency($department['per_service_quantity_value'], 2) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_service_standard_sale']) && $department['per_service_standard_sale'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_service_standard_sale']) && $department['per_service_standard_sale'] != 0 ? formatCurrency($department['per_service_standard_sale'], 2) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_total_quantity']) && $department['per_total_quantity'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_total_quantity']) && $department['per_total_quantity'] != 0 ? formatCurrency($department['per_total_quantity'], 2) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_total_quantity_value']) && $department['per_total_quantity_value'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_total_quantity_value']) && $department['per_total_quantity_value'] != 0 ? formatCurrency($department['per_total_quantity_value'], 2) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_total_standard_sale']) && $department['per_total_standard_sale'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_total_standard_sale']) && $department['per_total_standard_sale'] != 0 ? formatCurrency($department['per_total_standard_sale'], 2) : '-') .'%</b></td>';
                $rows .= '</tr>';
                if (isset($request->expand) && $request->expand) {
                    foreach ($department['employee'] as $employeeindex => $employee) {
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($departmentIndex + 1) .'.'. ($employeeindex + 1) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $employee['fullname']). '</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">KH</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_number_customer']) && $employee['total_number_customer'] != 0 ? formatCurrency($employee['total_number_customer']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_following']) && $employee['number_customer_following'] != 0 ? formatCurrency($employee['number_customer_following']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_common']) && $employee['number_customer_common'] != 0 ? formatCurrency($employee['number_customer_common']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_new']) && $employee['number_customer_new'] != 0 ? formatCurrency($employee['number_customer_new']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_province']) && $employee['number_province'] != 0 ? formatCurrency($employee['number_province']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['settlement_standard_value']) && $employee['settlement_standard_value'] != 0 ? formatCurrency($employee['settlement_standard_value']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['order_quantity']) && $employee['order_quantity'] != 0 ? formatCurrency($employee['order_quantity']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['order_quantity_value']) && $employee['order_quantity_value'] != 0 ? formatCurrency($employee['order_quantity_value']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['standard_sale']) && $employee['standard_sale'] != 0 ? formatCurrency($employee['standard_sale']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_quantity']) && $employee['service_quantity'] != 0 ? formatCurrency($employee['service_quantity']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_quantity_value']) && $employee['service_quantity_value'] != 0 ? formatCurrency($employee['service_quantity_value']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_standard_sale']) && $employee['service_standard_sale'] != 0 ? formatCurrency($employee['service_standard_sale']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity']) && $employee['total_quantity'] != 0 ? formatCurrency($employee['total_quantity']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity_value']) && $employee['total_quantity_value'] != 0 ? formatCurrency($employee['total_quantity_value']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_standard_sale']) && $employee['total_standard_sale'] != 0 ? formatCurrency($employee['total_standard_sale']) : '') .'</td>';
                        $rows .= '</tr>';
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">TH</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_number_customer']) && $employee['e_total_number_customer'] != 0 ? formatCurrency($employee['e_total_number_customer']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_following']) && $employee['e_number_customer_following'] != 0 ? formatCurrency($employee['e_number_customer_following']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_common']) && $employee['e_number_customer_common'] != 0 ? formatCurrency($employee['e_number_customer_common']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_new']) && $employee['e_number_customer_new'] != 0 ? formatCurrency($employee['e_number_customer_new']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_province']) && $employee['e_number_province'] != 0 ? formatCurrency($employee['e_number_province']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_commission_sale_settlement']) && $employee['e_commission_sale_settlement'] != 0 ? formatCurrency($employee['e_commission_sale_settlement']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_contract']) && $employee['e_number_contract'] != 0 ? formatCurrency($employee['e_number_contract']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_revenue_contract']) && $employee['e_revenue_contract'] != 0 ? formatCurrency($employee['e_revenue_contract']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_commission_sale']) && $employee['e_commission_sale'] != 0 ? formatCurrency($employee['e_commission_sale']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_wr_contract']) && $employee['e_number_wr_contract'] != 0 ? formatCurrency($employee['e_number_wr_contract']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_wr_revenue_contract']) && $employee['e_wr_revenue_contract'] != 0 ? formatCurrency($employee['e_wr_revenue_contract']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_wr_commission_sale']) && $employee['e_wr_commission_sale'] != 0 ? formatCurrency($employee['e_wr_commission_sale']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_contract_quantity']) && $employee['e_total_contract_quantity'] != 0 ? formatCurrency($employee['e_total_contract_quantity']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_revenue_contract']) && $employee['e_total_revenue_contract'] != 0 ? formatCurrency($employee['e_total_revenue_contract']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_commission_sale_value']) && $employee['e_total_commission_sale_value'] != 0 ? formatCurrency($employee['e_total_commission_sale_value']) : '') .'</td>';
                        $rows .= '</tr>';
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ HT</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_total_number_customer']) && $employee['per_total_number_customer'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_total_number_customer']) && $employee['per_total_number_customer'] != 0 ? formatCurrency($employee['per_total_number_customer'], 2) : '-') .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_number_customer_following']) && $employee['per_number_customer_following'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_number_customer_following']) && $employee['per_number_customer_following'] != 0 ? formatCurrency($employee['per_number_customer_following'], 2) : '-') .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_number_customer_common']) && $employee['per_number_customer_common'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_number_customer_common']) && $employee['per_number_customer_common'] != 0 ? formatCurrency($employee['per_number_customer_common'], 2) : '-') .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_number_customer_new']) && $employee['per_number_customer_new'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_number_customer_new']) && $employee['per_number_customer_new'] != 0 ? formatCurrency($employee['per_number_customer_new'], 2) : '-') .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_number_province']) && $employee['per_number_province'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_number_province']) && $employee['per_number_province'] != 0 ? formatCurrency($employee['per_number_province'], 2) : '-') .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_settlement_standard_value']) && $employee['per_settlement_standard_value'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_settlement_standard_value']) && $employee['per_settlement_standard_value'] != 0 ? formatCurrency($employee['per_settlement_standard_value'], 2) : '-') .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_order_quantity']) && $employee['per_order_quantity'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_order_quantity']) && $employee['per_order_quantity'] != 0 ? formatCurrency($employee['per_order_quantity'], 2) : '-') .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_order_quantity_value']) && $employee['per_order_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_order_quantity_value']) && $employee['per_order_quantity_value'] != 0 ? formatCurrency($employee['per_order_quantity_value'], 2) : '-') .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_standard_sale']) && $employee['per_standard_sale'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_standard_sale']) && $employee['per_standard_sale'] != 0 ? formatCurrency($employee['per_standard_sale'], 2) : '-') .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_service_quantity']) && $employee['per_service_quantity'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_service_quantity']) && $employee['per_service_quantity'] != 0 ? formatCurrency($employee['per_service_quantity'], 2) : '-') .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_service_quantity_value']) && $employee['per_service_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_service_quantity_value']) && $employee['per_service_quantity_value'] != 0 ? formatCurrency($employee['per_service_quantity_value'], 2) : '-') .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_service_standard_sale']) && $employee['per_service_standard_sale'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_service_standard_sale']) && $employee['per_service_standard_sale'] != 0 ? formatCurrency($employee['per_service_standard_sale'], 2) : '-') .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_total_quantity']) && $employee['per_total_quantity'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_total_quantity']) && $employee['per_total_quantity'] != 0 ? formatCurrency($employee['per_total_quantity'], 2) : '-') .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_total_quantity_value']) && $employee['per_total_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_total_quantity_value']) && $employee['per_total_quantity_value'] != 0 ? formatCurrency($employee['per_total_quantity_value'], 2) : '-') .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_total_standard_sale']) && $employee['per_total_standard_sale'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_total_standard_sale']) && $employee['per_total_standard_sale'] != 0 ? formatCurrency($employee['per_total_standard_sale'], 2) : '-') .'%</td>';
                        $rows .= '</tr>';
                    }
                }
            }
        } else {
            foreach ($data['data'] as $employeeindex => $employee) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($employeeindex + 1) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $employee['fullname']). '</td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">KH</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_number_customer']) && $employee['total_number_customer'] != 0 ? formatCurrency($employee['total_number_customer']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_following']) && $employee['number_customer_following'] != 0 ? formatCurrency($employee['number_customer_following']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_common']) && $employee['number_customer_common'] != 0 ? formatCurrency($employee['number_customer_common']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_new']) && $employee['number_customer_new'] != 0 ? formatCurrency($employee['number_customer_new']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_province']) && $employee['number_province'] != 0 ? formatCurrency($employee['number_province']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['settlement_standard_value']) && $employee['settlement_standard_value'] != 0 ? formatCurrency($employee['settlement_standard_value']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['order_quantity']) && $employee['order_quantity'] != 0 ? formatCurrency($employee['order_quantity']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['order_quantity_value']) && $employee['order_quantity_value'] != 0 ? formatCurrency($employee['order_quantity_value']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['standard_sale']) && $employee['standard_sale'] != 0 ? formatCurrency($employee['standard_sale']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_quantity']) && $employee['service_quantity'] != 0 ? formatCurrency($employee['service_quantity']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_quantity_value']) && $employee['service_quantity_value'] != 0 ? formatCurrency($employee['service_quantity_value']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_standard_sale']) && $employee['service_standard_sale'] != 0 ? formatCurrency($employee['service_standard_sale']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity']) && $employee['total_quantity'] != 0 ? formatCurrency($employee['total_quantity']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity_value']) && $employee['total_quantity_value'] != 0 ? formatCurrency($employee['total_quantity_value']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_standard_sale']) && $employee['total_standard_sale'] != 0 ? formatCurrency($employee['total_standard_sale']) : '') .'</td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">TH</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_number_customer']) && $employee['e_total_number_customer'] != 0 ? formatCurrency($employee['e_total_number_customer']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_following']) && $employee['e_number_customer_following'] != 0 ? formatCurrency($employee['e_number_customer_following']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_common']) && $employee['e_number_customer_common'] != 0 ? formatCurrency($employee['e_number_customer_common']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_new']) && $employee['e_number_customer_new'] != 0 ? formatCurrency($employee['e_number_customer_new']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_province']) && $employee['e_number_province'] != 0 ? formatCurrency($employee['e_number_province']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_commission_sale_settlement']) && $employee['e_commission_sale_settlement'] != 0 ? formatCurrency($employee['e_commission_sale_settlement']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_contract']) && $employee['e_number_contract'] != 0 ? formatCurrency($employee['e_number_contract']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_revenue_contract']) && $employee['e_revenue_contract'] != 0 ? formatCurrency($employee['e_revenue_contract']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_commission_sale']) && $employee['e_commission_sale'] != 0 ? formatCurrency($employee['e_commission_sale']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_wr_contract']) && $employee['e_number_wr_contract'] != 0 ? formatCurrency($employee['e_number_wr_contract']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_wr_revenue_contract']) && $employee['e_wr_revenue_contract'] != 0 ? formatCurrency($employee['e_wr_revenue_contract']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_wr_commission_sale']) && $employee['e_wr_commission_sale'] != 0 ? formatCurrency($employee['e_wr_commission_sale']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_contract_quantity']) && $employee['e_total_contract_quantity'] != 0 ? formatCurrency($employee['e_total_contract_quantity']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_revenue_contract']) && $employee['e_total_revenue_contract'] != 0 ? formatCurrency($employee['e_total_revenue_contract']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_commission_sale_value']) && $employee['e_total_commission_sale_value'] != 0 ? formatCurrency($employee['e_total_commission_sale_value']) : '') .'</td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ HT</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_total_number_customer']) && $employee['per_total_number_customer'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_total_number_customer']) && $employee['per_total_number_customer'] != 0 ? formatCurrency($employee['per_total_number_customer'], 2) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_number_customer_following']) && $employee['per_number_customer_following'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_number_customer_following']) && $employee['per_number_customer_following'] != 0 ? formatCurrency($employee['per_number_customer_following'], 2) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_number_customer_common']) && $employee['per_number_customer_common'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_number_customer_common']) && $employee['per_number_customer_common'] != 0 ? formatCurrency($employee['per_number_customer_common'], 2) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_number_customer_new']) && $employee['per_number_customer_new'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_number_customer_new']) && $employee['per_number_customer_new'] != 0 ? formatCurrency($employee['per_number_customer_new'], 2) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_number_province']) && $employee['per_number_province'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_number_province']) && $employee['per_number_province'] != 0 ? formatCurrency($employee['per_number_province'], 2) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_settlement_standard_value']) && $employee['per_settlement_standard_value'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_settlement_standard_value']) && $employee['per_settlement_standard_value'] != 0 ? formatCurrency($employee['per_settlement_standard_value'], 2) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_order_quantity']) && $employee['per_order_quantity'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_order_quantity']) && $employee['per_order_quantity'] != 0 ? formatCurrency($employee['per_order_quantity'], 2) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_order_quantity_value']) && $employee['per_order_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_order_quantity_value']) && $employee['per_order_quantity_value'] != 0 ? formatCurrency($employee['per_order_quantity_value'], 2) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_standard_sale']) && $employee['per_standard_sale'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_standard_sale']) && $employee['per_standard_sale'] != 0 ? formatCurrency($employee['per_standard_sale'], 2) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_service_quantity']) && $employee['per_service_quantity'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_service_quantity']) && $employee['per_service_quantity'] != 0 ? formatCurrency($employee['per_service_quantity'], 2) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_service_quantity_value']) && $employee['per_service_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_service_quantity_value']) && $employee['per_service_quantity_value'] != 0 ? formatCurrency($employee['per_service_quantity_value'], 2) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_service_standard_sale']) && $employee['per_service_standard_sale'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_service_standard_sale']) && $employee['per_service_standard_sale'] != 0 ? formatCurrency($employee['per_service_standard_sale'], 2) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_total_quantity']) && $employee['per_total_quantity'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_total_quantity']) && $employee['per_total_quantity'] != 0 ? formatCurrency($employee['per_total_quantity'], 2) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_total_quantity_value']) && $employee['per_total_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_total_quantity_value']) && $employee['per_total_quantity_value'] != 0 ? formatCurrency($employee['per_total_quantity_value'], 2) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_total_standard_sale']) && $employee['per_total_standard_sale'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_total_standard_sale']) && $employee['per_total_standard_sale'] != 0 ? formatCurrency($employee['per_total_standard_sale'], 2) : '-') .'%</td>';
                $rows .= '</tr>';
            }
        }


        $result = '<table style="width: 100%; table-layout: auto; font-size: 10px;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 300px" rowspan="2"><b>Phòng ban/Bộ phận/Nhân viên</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 90px" rowspan="2"><b>Chỉ tiêu</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 90px" rowspan="2"><b>SL khách hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 90px" rowspan="2"><b>KH đang theo dõi</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 90px" rowspan="2"><b>KH chung</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 90px" rowspan="2"><b>KH mới khai thác</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 90px" rowspan="2"><b>SL thị trường</b></td>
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
                    <td style="border: 1px solid black; text-align: left"><b>KH</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['total_number_customer'] != 0 ? formatCurrency($data['total']['total_number_customer']) : formatCurrency($data['total']['total_number_customer'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['number_customer_following'] != 0 ? formatCurrency($data['total']['number_customer_following']) : formatCurrency($data['total']['number_customer_following'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['number_customer_common'] != 0 ? formatCurrency($data['total']['number_customer_common']) : formatCurrency($data['total']['number_customer_common'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['number_customer_new'] != 0 ? formatCurrency($data['total']['number_customer_new']) : formatCurrency($data['total']['number_customer_new'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['number_province'] != 0 ? formatCurrency($data['total']['number_province']) : formatCurrency($data['total']['number_province'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['settlement_standard_value'] != 0 ? formatCurrency($data['total']['settlement_standard_value']) : formatCurrency($data['total']['settlement_standard_value'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['order_quantity'] != 0 ? formatCurrency($data['total']['order_quantity']) : formatCurrency($data['total']['order_quantity'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['order_quantity_value'] != 0 ? formatCurrency($data['total']['order_quantity_value']) : formatCurrency($data['total']['order_quantity_value'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['standard_sale'] != 0 ? formatCurrency($data['total']['standard_sale']) : formatCurrency($data['total']['standard_sale'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['service_quantity'] != 0 ? formatCurrency($data['total']['service_quantity']) : formatCurrency($data['total']['service_quantity'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['service_quantity_value'] != 0 ? formatCurrency($data['total']['service_quantity_value']) : formatCurrency($data['total']['service_quantity_value'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['service_standard_sale'] != 0 ? formatCurrency($data['total']['service_standard_sale']) : formatCurrency($data['total']['service_standard_sale'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['total_quantity'] != 0 ? formatCurrency($data['total']['total_quantity']) : formatCurrency($data['total']['total_quantity'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['total_quantity_value'] != 0 ? formatCurrency($data['total']['total_quantity_value']) : formatCurrency($data['total']['total_quantity_value'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['total_standard_sale'] != 0 ? formatCurrency($data['total']['total_standard_sale']) : formatCurrency($data['total']['total_standard_sale'])) .'</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: left"><b>TH</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_total_number_customer'] != 0 ? formatCurrency($data['total']['e_total_number_customer']) : formatCurrency($data['total']['e_total_number_customer'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_number_customer_following'] != 0 ? formatCurrency($data['total']['e_number_customer_following']) : formatCurrency($data['total']['e_number_customer_following'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_number_customer_common'] != 0 ? formatCurrency($data['total']['e_number_customer_common']) : formatCurrency($data['total']['e_number_customer_common'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_number_customer_new'] != 0 ? formatCurrency($data['total']['e_number_customer_new']) : formatCurrency($data['total']['e_number_customer_new'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_number_province'] != 0 ? formatCurrency($data['total']['e_number_province']) : formatCurrency($data['total']['e_number_province'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_commission_sale_settlement'] != 0 ? formatCurrency($data['total']['e_commission_sale_settlement']) : formatCurrency($data['total']['e_commission_sale_settlement'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_number_contract'] != 0 ? formatCurrency($data['total']['e_number_contract']) : formatCurrency($data['total']['e_number_contract'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_revenue_contract'] != 0 ? formatCurrency($data['total']['e_revenue_contract']) : formatCurrency($data['total']['e_revenue_contract'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_commission_sale'] != 0 ? formatCurrency($data['total']['e_commission_sale']) : formatCurrency($data['total']['e_commission_sale'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_number_wr_contract'] != 0 ? formatCurrency($data['total']['e_number_wr_contract']) : formatCurrency($data['total']['e_number_wr_contract'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_wr_revenue_contract'] != 0 ? formatCurrency($data['total']['e_wr_revenue_contract']) : formatCurrency($data['total']['e_wr_revenue_contract'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_wr_commission_sale'] != 0 ? formatCurrency($data['total']['e_wr_commission_sale']) : formatCurrency($data['total']['e_wr_commission_sale'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_total_contract_quantity'] != 0 ? formatCurrency($data['total']['e_total_contract_quantity']) : formatCurrency($data['total']['e_total_contract_quantity'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_total_revenue_contract'] != 0 ? formatCurrency($data['total']['e_total_revenue_contract']) : formatCurrency($data['total']['e_total_revenue_contract'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_total_commission_sale_value'] != 0 ? formatCurrency($data['total']['e_total_commission_sale_value']) : formatCurrency($data['total']['e_total_commission_sale_value'])) .'</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: left"><b>Tỷ lệ HT</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_total_number_customer'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_total_number_customer'] != 0 ? formatCurrency($data['total']['per_total_number_customer'],2) : formatCurrency($data['total']['per_total_number_customer'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_number_customer_following'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_number_customer_following'] != 0 ? formatCurrency($data['total']['per_number_customer_following'],2) : formatCurrency($data['total']['per_number_customer_following'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_number_customer_common'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_number_customer_common'] != 0 ? formatCurrency($data['total']['per_number_customer_common'],2) : formatCurrency($data['total']['per_number_customer_common'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_number_customer_new'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_number_customer_new'] != 0 ? formatCurrency($data['total']['per_number_customer_new'],2) : formatCurrency($data['total']['per_number_customer_new'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_number_province'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_number_province'] != 0 ? formatCurrency($data['total']['per_number_province'],2) : formatCurrency($data['total']['per_number_province'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_settlement_standard_value'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_settlement_standard_value'] != 0 ? formatCurrency($data['total']['per_settlement_standard_value'],2) : formatCurrency($data['total']['per_settlement_standard_value'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_order_quantity'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_order_quantity'] != 0 ? formatCurrency($data['total']['per_order_quantity'],2) : formatCurrency($data['total']['per_order_quantity'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_order_quantity_value'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_order_quantity_value'] != 0 ? formatCurrency($data['total']['per_order_quantity_value'],2) : formatCurrency($data['total']['per_order_quantity_value'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_standard_sale'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_standard_sale'] != 0 ? formatCurrency($data['total']['per_standard_sale'],2) : formatCurrency($data['total']['per_standard_sale'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_service_quantity'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_service_quantity'] != 0 ? formatCurrency($data['total']['per_service_quantity'],2) : formatCurrency($data['total']['per_service_quantity'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_service_quantity_value'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_service_quantity_value'] != 0 ? formatCurrency($data['total']['per_service_quantity_value'],2) : formatCurrency($data['total']['per_service_quantity_value'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_service_standard_sale'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_service_standard_sale'] != 0 ? formatCurrency($data['total']['per_service_standard_sale'],2) : formatCurrency($data['total']['per_service_standard_sale'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_total_quantity'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_total_quantity'] != 0 ? formatCurrency($data['total']['per_total_quantity'],2) : formatCurrency($data['total']['per_total_quantity'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_total_quantity_value'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_total_quantity_value'] != 0 ? formatCurrency($data['total']['per_total_quantity_value'],2) : formatCurrency($data['total']['per_total_quantity_value'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_total_standard_sale'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_total_standard_sale'] != 0 ? formatCurrency($data['total']['per_total_standard_sale'],2) : formatCurrency($data['total']['per_total_standard_sale'])) .'%</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }
    
    public static function exportDataTable($data, $request, $permissions)
    {
        $rows = '';
        if ($permissions['is_all_company'] || $permissions['is_company']) {
            foreach ($data['data'] as $index => $company) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $company['name']). '</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>KH</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['total_number_customer']) && $company['total_number_customer'] != 0 ? ($company['total_number_customer']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['number_customer_following']) && $company['number_customer_following'] != 0 ? ($company['number_customer_following']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['number_customer_common']) && $company['number_customer_common'] != 0 ? ($company['number_customer_common']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['number_customer_new']) && $company['number_customer_new'] != 0 ? ($company['number_customer_new']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['number_province']) && $company['number_province'] != 0 ? ($company['number_province']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['settlement_standard_value']) && $company['settlement_standard_value'] != 0 ? ($company['settlement_standard_value']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['order_quantity']) && $company['order_quantity'] != 0 ? ($company['order_quantity']) : ($company['order_quantity'])) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['order_quantity_value']) && $company['order_quantity_value'] != 0 ? ($company['order_quantity_value']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['standard_sale']) && $company['standard_sale'] != 0 ? ($company['standard_sale']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['service_quantity']) && $company['service_quantity'] != 0 ? ($company['service_quantity']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['service_quantity_value']) && $company['service_quantity_value'] != 0 ? ($company['service_quantity_value']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['service_standard_sale']) && $company['service_standard_sale'] != 0 ? ($company['service_standard_sale']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['total_quantity']) && $company['total_quantity'] != 0 ? ($company['total_quantity']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['total_quantity_value']) && $company['total_quantity_value'] != 0 ? ($company['total_quantity_value']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['total_standard_sale']) && $company['total_standard_sale'] != 0 ? ($company['total_standard_sale']) : '') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>TH</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_total_number_customer']) && $company['e_total_number_customer'] != 0 ? ($company['e_total_number_customer']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_customer_following']) && $company['e_number_customer_following'] != 0 ? ($company['e_number_customer_following']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_customer_common']) && $company['e_number_customer_common'] != 0 ? ($company['e_number_customer_common']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_customer_new']) && $company['e_number_customer_new'] != 0 ? ($company['e_number_customer_new']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_province']) && $company['e_number_province'] != 0 ? ($company['e_number_province']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_commission_sale_settlement']) && $company['e_commission_sale_settlement'] != 0 ? ($company['e_commission_sale_settlement']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_contract']) && $company['e_number_contract'] != 0 ? ($company['e_number_contract']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_revenue_contract']) && $company['e_revenue_contract'] != 0 ? ($company['e_revenue_contract']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_commission_sale']) && $company['e_commission_sale'] != 0 ? ($company['e_commission_sale']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_number_wr_contract']) && $company['e_number_wr_contract'] != 0 ? ($company['e_number_wr_contract']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_wr_revenue_contract']) && $company['e_wr_revenue_contract'] != 0 ? ($company['e_wr_revenue_contract']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_wr_commission_sale']) && $company['e_wr_commission_sale'] != 0 ? ($company['e_wr_commission_sale']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_total_contract_quantity']) && $company['e_total_contract_quantity'] != 0 ? ($company['e_total_contract_quantity']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_total_revenue_contract']) && $company['e_total_revenue_contract'] != 0 ? ($company['e_total_revenue_contract']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. (isset($company['e_total_commission_sale_value']) && $company['e_total_commission_sale_value'] != 0 ? ($company['e_total_commission_sale_value']) : '') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>Tỷ lệ HT</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_total_number_customer']) && $company['per_total_number_customer'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_total_number_customer']) && $company['per_total_number_customer'] != 0 ? ($company['per_total_number_customer']) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_number_customer_following']) && $company['per_number_customer_following'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_number_customer_following']) && $company['per_number_customer_following'] != 0 ? ($company['per_number_customer_following']) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_number_customer_common']) && $company['per_number_customer_common'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_number_customer_common']) && $company['per_number_customer_common'] != 0 ? ($company['per_number_customer_common']) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_number_customer_new']) && $company['per_number_customer_new'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_number_customer_new']) && $company['per_number_customer_new'] != 0 ? ($company['per_number_customer_new']) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_number_province']) && $company['per_number_province'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_number_province']) && $company['per_number_province'] != 0 ? ($company['per_number_province']) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_settlement_standard_value']) && $company['per_settlement_standard_value'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_settlement_standard_value']) && $company['per_settlement_standard_value'] != 0 ? ($company['per_settlement_standard_value']) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_order_quantity']) && $company['per_order_quantity'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_order_quantity']) && $company['per_order_quantity'] != 0 ? ($company['per_order_quantity']) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_order_quantity_value']) && $company['per_order_quantity_value'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_order_quantity_value']) && $company['per_order_quantity_value'] != 0 ? ($company['per_order_quantity_value']) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_standard_sale']) && $company['per_standard_sale'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_standard_sale']) && $company['per_standard_sale'] != 0 ? ($company['per_standard_sale']) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_service_quantity']) && $company['per_service_quantity'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_service_quantity']) && $company['per_service_quantity'] != 0 ? ($company['per_service_quantity']) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_service_quantity_value']) && $company['per_service_quantity_value'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_service_quantity_value']) && $company['per_service_quantity_value'] != 0 ? ($company['per_service_quantity_value']) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_service_standard_sale']) && $company['per_service_standard_sale'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_service_standard_sale']) && $company['per_service_standard_sale'] != 0 ? ($company['per_service_standard_sale']) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_total_quantity']) && $company['per_total_quantity'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_total_quantity']) && $company['per_total_quantity'] != 0 ? ($company['per_total_quantity']) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_total_quantity_value']) && $company['per_total_quantity_value'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_total_quantity_value']) && $company['per_total_quantity_value'] != 0 ? ($company['per_total_quantity_value']) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($company['per_total_standard_sale']) && $company['per_total_standard_sale'] < 100 ? 'color:#c70808' : '').'"><b>'. (isset($company['per_total_standard_sale']) && $company['per_total_standard_sale'] != 0 ? ($company['per_total_standard_sale']) : '-') .'%</b></td>';
                $rows .= '</tr>';
                foreach ($company['department'] as $departmentIndex => $department) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: left;" rowspan="3"><b>'. ($index + 1) .'.'. ($departmentIndex + 1) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $department['name']). '</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left; color: #0000ff;"><b>KH</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['total_number_customer']) && $department['total_number_customer'] != 0 ? ($department['total_number_customer']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['number_customer_following']) && $department['number_customer_following'] != 0 ? ($department['number_customer_following']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['number_customer_common']) && $department['number_customer_common'] != 0 ? ($department['number_customer_common']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['number_customer_new']) && $department['number_customer_new'] != 0 ? ($department['number_customer_new']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['number_province']) && $department['number_province'] != 0 ? ($department['number_province']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['settlement_standard_value']) && $department['settlement_standard_value'] != 0 ? ($department['settlement_standard_value']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['order_quantity']) && $department['order_quantity'] != 0 ? ($department['order_quantity']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['order_quantity_value']) && $department['order_quantity_value'] != 0 ? ($department['order_quantity_value']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['standard_sale']) && $department['standard_sale'] != 0 ? ($department['standard_sale']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['service_quantity']) && $department['service_quantity'] != 0 ? ($department['service_quantity']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['service_quantity_value']) && $department['service_quantity_value'] != 0 ? ($department['service_quantity_value']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['service_standard_sale']) && $department['service_standard_sale'] != 0 ? ($department['service_standard_sale']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['total_quantity']) && $department['total_quantity'] != 0 ? ($department['total_quantity']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['total_quantity_value']) && $department['total_quantity_value'] != 0 ? ($department['total_quantity_value']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['total_standard_sale']) && $department['total_standard_sale'] != 0 ? ($department['total_standard_sale']) : '') .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left; color: #0000ff;"><b>TH</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_total_number_customer']) && $department['e_total_number_customer'] != 0 ? ($department['e_total_number_customer']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_number_customer_following']) && $department['e_number_customer_following'] != 0 ? ($department['e_number_customer_following']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_number_customer_common']) && $department['e_number_customer_common'] != 0 ? ($department['e_number_customer_common']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_number_customer_new']) && $department['e_number_customer_new'] != 0 ? ($department['e_number_customer_new']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_number_province']) && $department['e_number_province'] != 0 ? ($department['e_number_province']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_commission_sale_settlement']) && $department['e_commission_sale_settlement'] != 0 ? ($department['e_commission_sale_settlement']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_number_contract']) && $department['e_number_contract'] != 0 ? ($department['e_number_contract']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_revenue_contract']) && $department['e_revenue_contract'] != 0 ? ($department['e_revenue_contract']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_commission_sale']) && $department['e_commission_sale'] != 0 ? ($department['e_commission_sale']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_number_wr_contract']) && $department['e_number_wr_contract'] != 0 ? ($department['e_number_wr_contract']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_wr_revenue_contract']) && $department['e_wr_revenue_contract'] != 0 ? ($department['e_wr_revenue_contract']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_wr_commission_sale']) && $department['e_wr_commission_sale'] != 0 ? ($department['e_wr_commission_sale']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_total_contract_quantity']) && $department['e_total_contract_quantity'] != 0 ? ($department['e_total_contract_quantity']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_total_revenue_contract']) && $department['e_total_revenue_contract'] != 0 ? ($department['e_total_revenue_contract']) : '') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_total_commission_sale_value']) && $department['e_total_commission_sale_value'] != 0 ? ($department['e_total_commission_sale_value']) : '') .'</b></td>';
                    $rows .= '</tr>';
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; text-align: left; color: #0000ff;"><b>Tỷ lệ HT</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_total_number_customer']) && $department['per_total_number_customer'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_total_number_customer']) && $department['per_total_number_customer'] != 0 ? ($department['per_total_number_customer']) :'-') .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_number_customer_following']) && $department['per_number_customer_following'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_number_customer_following']) && $department['per_number_customer_following'] != 0 ? ($department['per_number_customer_following']) : '-') .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_number_customer_common']) && $department['per_number_customer_common'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_number_customer_common']) && $department['per_number_customer_common'] != 0 ? ($department['per_number_customer_common']) : '-') .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_number_customer_new']) && $department['per_number_customer_new'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_number_customer_new']) && $department['per_number_customer_new'] != 0 ? ($department['per_number_customer_new']) : '-') .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_number_province']) && $department['per_number_province'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_number_province']) && $department['per_number_province'] != 0 ? ($department['per_number_province']) : '-') .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_settlement_standard_value']) && $department['per_settlement_standard_value'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_settlement_standard_value']) && $department['per_settlement_standard_value'] != 0 ? ($department['per_settlement_standard_value']) : '-') .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_order_quantity']) && $department['per_order_quantity'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_order_quantity']) && $department['per_order_quantity'] != 0 ? ($department['per_order_quantity']) : '-') .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_order_quantity_value']) && $department['per_order_quantity_value'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_order_quantity_value']) && $department['per_order_quantity_value'] != 0 ? ($department['per_order_quantity_value']) : '-') .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_standard_sale']) && $department['per_standard_sale'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_standard_sale']) && $department['per_standard_sale'] != 0 ? ($department['per_standard_sale']) : '-') .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_service_quantity']) && $department['per_service_quantity'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_service_quantity']) && $department['per_service_quantity'] != 0 ? ($department['per_service_quantity']) : '-') .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_service_quantity_value']) && $department['per_service_quantity_value'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_service_quantity_value']) && $department['per_service_quantity_value'] != 0 ? ($department['per_service_quantity_value']) : '-') .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_service_standard_sale']) && $department['per_service_standard_sale'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_service_standard_sale']) && $department['per_service_standard_sale'] != 0 ? ($department['per_service_standard_sale']) : '-') .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_total_quantity']) && $department['per_total_quantity'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_total_quantity']) && $department['per_total_quantity'] != 0 ? ($department['per_total_quantity']) : '-') .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_total_quantity_value']) && $department['per_total_quantity_value'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_total_quantity_value']) && $department['per_total_quantity_value'] != 0 ? ($department['per_total_quantity_value']) : '-') .'%</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_total_standard_sale']) && $department['per_total_standard_sale'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_total_standard_sale']) && $department['per_total_standard_sale'] != 0 ? ($department['per_total_standard_sale']) : '-') .'%</b></td>';
                    $rows .= '</tr>';
                    if (isset($request->expand) && $request->expand) {
                        foreach ($department['employee'] as $employeeindex => $employee) {
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($index + 1) .'.'. ($departmentIndex + 1) .'.'. ($employeeindex + 1) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $employee['fullname']). '</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">KH</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_number_customer']) && $employee['total_number_customer'] != 0 ? ($employee['total_number_customer']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_following']) && $employee['number_customer_following'] != 0 ? ($employee['number_customer_following']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_common']) && $employee['number_customer_common'] != 0 ? ($employee['number_customer_common']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_new']) && $employee['number_customer_new'] != 0 ? ($employee['number_customer_new']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_province']) && $employee['number_province'] != 0 ? ($employee['number_province']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['settlement_standard_value']) && $employee['settlement_standard_value'] != 0 ? ($employee['settlement_standard_value']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['order_quantity']) && $employee['order_quantity'] != 0 ? ($employee['order_quantity']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['order_quantity_value']) && $employee['order_quantity_value'] != 0 ? ($employee['order_quantity_value']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['standard_sale']) && $employee['standard_sale'] != 0 ? ($employee['standard_sale']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_quantity']) && $employee['service_quantity'] != 0 ? ($employee['service_quantity']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_quantity_value']) && $employee['service_quantity_value'] != 0 ? ($employee['service_quantity_value']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_standard_sale']) && $employee['service_standard_sale'] != 0 ? ($employee['service_standard_sale']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity']) && $employee['total_quantity'] != 0 ? ($employee['total_quantity']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity_value']) && $employee['total_quantity_value'] != 0 ? ($employee['total_quantity_value']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_standard_sale']) && $employee['total_standard_sale'] != 0 ? ($employee['total_standard_sale']) : '') .'</td>';
                            $rows .= '</tr>';
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">TH</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_number_customer']) && $employee['e_total_number_customer'] != 0 ? ($employee['e_total_number_customer']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_following']) && $employee['e_number_customer_following'] != 0 ? ($employee['e_number_customer_following']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_common']) && $employee['e_number_customer_common'] != 0 ? ($employee['e_number_customer_common']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_new']) && $employee['e_number_customer_new'] != 0 ? ($employee['e_number_customer_new']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_province']) && $employee['e_number_province'] != 0 ? ($employee['e_number_province']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_commission_sale_settlement']) && $employee['e_commission_sale_settlement'] != 0 ? ($employee['e_commission_sale_settlement']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_contract']) && $employee['e_number_contract'] != 0 ? ($employee['e_number_contract']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_revenue_contract']) && $employee['e_revenue_contract'] != 0 ? ($employee['e_revenue_contract']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_commission_sale']) && $employee['e_commission_sale'] != 0 ? ($employee['e_commission_sale']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_wr_contract']) && $employee['e_number_wr_contract'] != 0 ? ($employee['e_number_wr_contract']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_wr_revenue_contract']) && $employee['e_wr_revenue_contract'] != 0 ? ($employee['e_wr_revenue_contract']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_wr_commission_sale']) && $employee['e_wr_commission_sale'] != 0 ? ($employee['e_wr_commission_sale']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_contract_quantity']) && $employee['e_total_contract_quantity'] != 0 ? ($employee['e_total_contract_quantity']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_revenue_contract']) && $employee['e_total_revenue_contract'] != 0 ? ($employee['e_total_revenue_contract']) : '') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_commission_sale_value']) && $employee['e_total_commission_sale_value'] != 0 ? ($employee['e_total_commission_sale_value']) : '') .'</td>';
                            $rows .= '</tr>';
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ HT</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_total_number_customer']) && $employee['per_total_number_customer'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_total_number_customer']) && $employee['per_total_number_customer'] != 0 ? ($employee['per_total_number_customer']) : '-') .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_number_customer_following']) && $employee['per_number_customer_following'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_number_customer_following']) && $employee['per_number_customer_following'] != 0 ? ($employee['per_number_customer_following']) : '-') .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_number_customer_common']) && $employee['per_number_customer_common'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_number_customer_common']) && $employee['per_number_customer_common'] != 0 ? ($employee['per_number_customer_common']) : '-') .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_number_customer_new']) && $employee['per_number_customer_new'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_number_customer_new']) && $employee['per_number_customer_new'] != 0 ? ($employee['per_number_customer_new']) : '-') .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_number_province']) && $employee['per_number_province'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_number_province']) && $employee['per_number_province'] != 0 ? ($employee['per_number_province']) : '-') .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_settlement_standard_value']) && $employee['per_settlement_standard_value'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_settlement_standard_value']) && $employee['per_settlement_standard_value'] != 0 ? ($employee['per_settlement_standard_value']) : '-') .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_order_quantity']) && $employee['per_order_quantity'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_order_quantity']) && $employee['per_order_quantity'] != 0 ? ($employee['per_order_quantity']) : '-') .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_order_quantity_value']) && $employee['per_order_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_order_quantity_value']) && $employee['per_order_quantity_value'] != 0 ? ($employee['per_order_quantity_value']) : '-') .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_standard_sale']) && $employee['per_standard_sale'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_standard_sale']) && $employee['per_standard_sale'] != 0 ? ($employee['per_standard_sale']) : '-') .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_service_quantity']) && $employee['per_service_quantity'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_service_quantity']) && $employee['per_service_quantity'] != 0 ? ($employee['per_service_quantity']) : '-') .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_service_quantity_value']) && $employee['per_service_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_service_quantity_value']) && $employee['per_service_quantity_value'] != 0 ? ($employee['per_service_quantity_value']) : '-') .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_service_standard_sale']) && $employee['per_service_standard_sale'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_service_standard_sale']) && $employee['per_service_standard_sale'] != 0 ? ($employee['per_service_standard_sale']) : '-') .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_total_quantity']) && $employee['per_total_quantity'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_total_quantity']) && $employee['per_total_quantity'] != 0 ? ($employee['per_total_quantity']) : '-') .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_total_quantity_value']) && $employee['per_total_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_total_quantity_value']) && $employee['per_total_quantity_value'] != 0 ? ($employee['per_total_quantity_value']) : '-') .'%</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_total_standard_sale']) && $employee['per_total_standard_sale'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_total_standard_sale']) && $employee['per_total_standard_sale'] != 0 ? ($employee['per_total_standard_sale']) : '-') .'%</td>';
                            $rows .= '</tr>';
                        }
                    }
                }
            }
        } elseif($permissions['is_department'] || $permissions['is_part']) {
            foreach ($data['data'] as $departmentIndex => $department) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: left;" rowspan="3"><b>'. ($departmentIndex + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; color: #0000ff; text-align: left;" rowspan="3"><b>'. str_replace('&', ' &amp; ', $department['name']). '</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left; color: #0000ff;"><b>KH</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['total_number_customer']) && $department['total_number_customer'] != 0 ? ($department['total_number_customer']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['number_customer_following']) && $department['number_customer_following'] != 0 ? ($department['number_customer_following']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['number_customer_common']) && $department['number_customer_common'] != 0 ? ($department['number_customer_common']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['number_customer_new']) && $department['number_customer_new'] != 0 ? ($department['number_customer_new']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['number_province']) && $department['number_province'] != 0 ? ($department['number_province']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['settlement_standard_value']) && $department['settlement_standard_value'] != 0 ? ($department['settlement_standard_value']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['order_quantity']) && $department['order_quantity'] != 0 ? ($department['order_quantity']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['order_quantity_value']) && $department['order_quantity_value'] != 0 ? ($department['order_quantity_value']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['standard_sale']) && $department['standard_sale'] != 0 ? ($department['standard_sale']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['service_quantity']) && $department['service_quantity'] != 0 ? ($department['service_quantity']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['service_quantity_value']) && $department['service_quantity_value'] != 0 ? ($department['service_quantity_value']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['service_standard_sale']) && $department['service_standard_sale'] != 0 ? ($department['service_standard_sale']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['total_quantity']) && $department['total_quantity'] != 0 ? ($department['total_quantity']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['total_quantity_value']) && $department['total_quantity_value'] != 0 ? ($department['total_quantity_value']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['total_standard_sale']) && $department['total_standard_sale'] != 0 ? ($department['total_standard_sale']) : '') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left; color: #0000ff;"><b>TH</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_total_number_customer']) && $department['e_total_number_customer'] != 0 ? ($department['e_total_number_customer']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_number_customer_following']) && $department['e_number_customer_following'] != 0 ? ($department['e_number_customer_following']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_number_customer_common']) && $department['e_number_customer_common'] != 0 ? ($department['e_number_customer_common']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_number_customer_new']) && $department['e_number_customer_new'] != 0 ? ($department['e_number_customer_new']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_number_province']) && $department['e_number_province'] != 0 ? ($department['e_number_province']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_commission_sale_settlement']) && $department['e_commission_sale_settlement'] != 0 ? ($department['e_commission_sale_settlement']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_number_contract']) && $department['e_number_contract'] != 0 ? ($department['e_number_contract']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_revenue_contract']) && $department['e_revenue_contract'] != 0 ? ($department['e_revenue_contract']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_commission_sale']) && $department['e_commission_sale'] != 0 ? ($department['e_commission_sale']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_number_wr_contract']) && $department['e_number_wr_contract'] != 0 ? ($department['e_number_wr_contract']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_wr_revenue_contract']) && $department['e_wr_revenue_contract'] != 0 ? ($department['e_wr_revenue_contract']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_wr_commission_sale']) && $department['e_wr_commission_sale'] != 0 ? ($department['e_wr_commission_sale']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_total_contract_quantity']) && $department['e_total_contract_quantity'] != 0 ? ($department['e_total_contract_quantity']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_total_revenue_contract']) && $department['e_total_revenue_contract'] != 0 ? ($department['e_total_revenue_contract']) : '') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right; color: #0000ff;"><b>'. (isset($department['e_total_commission_sale_value']) && $department['e_total_commission_sale_value'] != 0 ? ($department['e_total_commission_sale_value']) : '') .'</b></td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left; color: #0000ff;"><b>Tỷ lệ HT</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_total_number_customer']) && $department['per_total_number_customer'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_total_number_customer']) && $department['per_total_number_customer'] != 0 ? ($department['per_total_number_customer']) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_number_customer_following']) && $department['per_number_customer_following'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_number_customer_following']) && $department['per_number_customer_following'] != 0 ? ($department['per_number_customer_following']) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_number_customer_common']) && $department['per_number_customer_common'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_number_customer_common']) && $department['per_number_customer_common'] != 0 ? ($department['per_number_customer_common']) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_number_customer_new']) && $department['per_number_customer_new'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_number_customer_new']) && $department['per_number_customer_new'] != 0 ? ($department['per_number_customer_new']) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_number_province']) && $department['per_number_province'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_number_province']) && $department['per_number_province'] != 0 ? ($department['per_number_province']) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_settlement_standard_value']) && $department['per_settlement_standard_value'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_settlement_standard_value']) && $department['per_settlement_standard_value'] != 0 ? ($department['per_settlement_standard_value']) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_order_quantity']) && $department['per_order_quantity'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_order_quantity']) && $department['per_order_quantity'] != 0 ? ($department['per_order_quantity']) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_order_quantity_value']) && $department['per_order_quantity_value'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_order_quantity_value']) && $department['per_order_quantity_value'] != 0 ? ($department['per_order_quantity_value']) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_standard_sale']) && $department['per_standard_sale'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_standard_sale']) && $department['per_standard_sale'] != 0 ? ($department['per_standard_sale']) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_service_quantity']) && $department['per_service_quantity'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_service_quantity']) && $department['per_service_quantity'] != 0 ? ($department['per_service_quantity']) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_service_quantity_value']) && $department['per_service_quantity_value'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_service_quantity_value']) && $department['per_service_quantity_value'] != 0 ? ($department['per_service_quantity_value']) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_service_standard_sale']) && $department['per_service_standard_sale'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_service_standard_sale']) && $department['per_service_standard_sale'] != 0 ? ($department['per_service_standard_sale']) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_total_quantity']) && $department['per_total_quantity'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_total_quantity']) && $department['per_total_quantity'] != 0 ? ($department['per_total_quantity']) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_total_quantity_value']) && $department['per_total_quantity_value'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_total_quantity_value']) && $department['per_total_quantity_value'] != 0 ? ($department['per_total_quantity_value']) : '-') .'%</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($department['per_total_standard_sale']) && $department['per_total_standard_sale'] < 100 ? 'color:#c70808' : 'color: #0000ff;').'"><b>'. (isset($department['per_total_standard_sale']) && $department['per_total_standard_sale'] != 0 ? ($department['per_total_standard_sale']) : '-') .'%</b></td>';
                $rows .= '</tr>';
                if (isset($request->expand) && $request->expand) {
                    foreach ($department['employee'] as $employeeindex => $employee) {
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($departmentIndex + 1) .'.'. ($employeeindex + 1) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $employee['fullname']). '</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">KH</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_number_customer']) && $employee['total_number_customer'] != 0 ? ($employee['total_number_customer']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_following']) && $employee['number_customer_following'] != 0 ? ($employee['number_customer_following']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_common']) && $employee['number_customer_common'] != 0 ? ($employee['number_customer_common']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_new']) && $employee['number_customer_new'] != 0 ? ($employee['number_customer_new']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_province']) && $employee['number_province'] != 0 ? ($employee['number_province']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['settlement_standard_value']) && $employee['settlement_standard_value'] != 0 ? ($employee['settlement_standard_value']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['order_quantity']) && $employee['order_quantity'] != 0 ? ($employee['order_quantity']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['order_quantity_value']) && $employee['order_quantity_value'] != 0 ? ($employee['order_quantity_value']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['standard_sale']) && $employee['standard_sale'] != 0 ? ($employee['standard_sale']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_quantity']) && $employee['service_quantity'] != 0 ? ($employee['service_quantity']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_quantity_value']) && $employee['service_quantity_value'] != 0 ? ($employee['service_quantity_value']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_standard_sale']) && $employee['service_standard_sale'] != 0 ? ($employee['service_standard_sale']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity']) && $employee['total_quantity'] != 0 ? ($employee['total_quantity']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity_value']) && $employee['total_quantity_value'] != 0 ? ($employee['total_quantity_value']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_standard_sale']) && $employee['total_standard_sale'] != 0 ? ($employee['total_standard_sale']) : '') .'</td>';
                        $rows .= '</tr>';
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">TH</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_number_customer']) && $employee['e_total_number_customer'] != 0 ? ($employee['e_total_number_customer']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_following']) && $employee['e_number_customer_following'] != 0 ? ($employee['e_number_customer_following']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_common']) && $employee['e_number_customer_common'] != 0 ? ($employee['e_number_customer_common']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_new']) && $employee['e_number_customer_new'] != 0 ? ($employee['e_number_customer_new']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_province']) && $employee['e_number_province'] != 0 ? ($employee['e_number_province']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_commission_sale_settlement']) && $employee['e_commission_sale_settlement'] != 0 ? ($employee['e_commission_sale_settlement']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_contract']) && $employee['e_number_contract'] != 0 ? ($employee['e_number_contract']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_revenue_contract']) && $employee['e_revenue_contract'] != 0 ? ($employee['e_revenue_contract']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_commission_sale']) && $employee['e_commission_sale'] != 0 ? ($employee['e_commission_sale']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_wr_contract']) && $employee['e_number_wr_contract'] != 0 ? ($employee['e_number_wr_contract']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_wr_revenue_contract']) && $employee['e_wr_revenue_contract'] != 0 ? ($employee['e_wr_revenue_contract']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_wr_commission_sale']) && $employee['e_wr_commission_sale'] != 0 ? ($employee['e_wr_commission_sale']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_contract_quantity']) && $employee['e_total_contract_quantity'] != 0 ? ($employee['e_total_contract_quantity']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_revenue_contract']) && $employee['e_total_revenue_contract'] != 0 ? ($employee['e_total_revenue_contract']) : '') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_commission_sale_value']) && $employee['e_total_commission_sale_value'] != 0 ? ($employee['e_total_commission_sale_value']) : '') .'</td>';
                        $rows .= '</tr>';
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ HT</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_total_number_customer']) && $employee['per_total_number_customer'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_total_number_customer']) && $employee['per_total_number_customer'] != 0 ? ($employee['per_total_number_customer']) : '-') .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_number_customer_following']) && $employee['per_number_customer_following'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_number_customer_following']) && $employee['per_number_customer_following'] != 0 ? ($employee['per_number_customer_following']) : '-') .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_number_customer_common']) && $employee['per_number_customer_common'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_number_customer_common']) && $employee['per_number_customer_common'] != 0 ? ($employee['per_number_customer_common']) : '-') .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_number_customer_new']) && $employee['per_number_customer_new'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_number_customer_new']) && $employee['per_number_customer_new'] != 0 ? ($employee['per_number_customer_new']) : '-') .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_number_province']) && $employee['per_number_province'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_number_province']) && $employee['per_number_province'] != 0 ? ($employee['per_number_province']) : '-') .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_settlement_standard_value']) && $employee['per_settlement_standard_value'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_settlement_standard_value']) && $employee['per_settlement_standard_value'] != 0 ? ($employee['per_settlement_standard_value']) : '-') .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_order_quantity']) && $employee['per_order_quantity'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_order_quantity']) && $employee['per_order_quantity'] != 0 ? ($employee['per_order_quantity']) : '-') .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_order_quantity_value']) && $employee['per_order_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_order_quantity_value']) && $employee['per_order_quantity_value'] != 0 ? ($employee['per_order_quantity_value']) : '-') .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_standard_sale']) && $employee['per_standard_sale'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_standard_sale']) && $employee['per_standard_sale'] != 0 ? ($employee['per_standard_sale']) : '-') .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_service_quantity']) && $employee['per_service_quantity'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_service_quantity']) && $employee['per_service_quantity'] != 0 ? ($employee['per_service_quantity']) : '-') .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_service_quantity_value']) && $employee['per_service_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_service_quantity_value']) && $employee['per_service_quantity_value'] != 0 ? ($employee['per_service_quantity_value']) : '-') .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_service_standard_sale']) && $employee['per_service_standard_sale'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_service_standard_sale']) && $employee['per_service_standard_sale'] != 0 ? ($employee['per_service_standard_sale']) : '-') .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_total_quantity']) && $employee['per_total_quantity'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_total_quantity']) && $employee['per_total_quantity'] != 0 ? ($employee['per_total_quantity']) : '-') .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_total_quantity_value']) && $employee['per_total_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_total_quantity_value']) && $employee['per_total_quantity_value'] != 0 ? ($employee['per_total_quantity_value']) : '-') .'%</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_total_standard_sale']) && $employee['per_total_standard_sale'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_total_standard_sale']) && $employee['per_total_standard_sale'] != 0 ? ($employee['per_total_standard_sale']) : '-') .'%</td>';
                        $rows .= '</tr>';
                    }
                }
            }
        } else {
            foreach ($data['data'] as $employeeindex => $employee) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. ($employeeindex + 1) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;" rowspan="3">'. str_replace('&', ' &amp; ', $employee['fullname']). '</td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">KH</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_number_customer']) && $employee['total_number_customer'] != 0 ? ($employee['total_number_customer']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_following']) && $employee['number_customer_following'] != 0 ? ($employee['number_customer_following']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_common']) && $employee['number_customer_common'] != 0 ? ($employee['number_customer_common']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_customer_new']) && $employee['number_customer_new'] != 0 ? ($employee['number_customer_new']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['number_province']) && $employee['number_province'] != 0 ? ($employee['number_province']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['settlement_standard_value']) && $employee['settlement_standard_value'] != 0 ? ($employee['settlement_standard_value']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['order_quantity']) && $employee['order_quantity'] != 0 ? ($employee['order_quantity']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['order_quantity_value']) && $employee['order_quantity_value'] != 0 ? ($employee['order_quantity_value']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['standard_sale']) && $employee['standard_sale'] != 0 ? ($employee['standard_sale']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_quantity']) && $employee['service_quantity'] != 0 ? ($employee['service_quantity']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_quantity_value']) && $employee['service_quantity_value'] != 0 ? ($employee['service_quantity_value']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['service_standard_sale']) && $employee['service_standard_sale'] != 0 ? ($employee['service_standard_sale']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity']) && $employee['total_quantity'] != 0 ? ($employee['total_quantity']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_quantity_value']) && $employee['total_quantity_value'] != 0 ? ($employee['total_quantity_value']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['total_standard_sale']) && $employee['total_standard_sale'] != 0 ? ($employee['total_standard_sale']) : '') .'</td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">TH</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_number_customer']) && $employee['e_total_number_customer'] != 0 ? ($employee['e_total_number_customer']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_following']) && $employee['e_number_customer_following'] != 0 ? ($employee['e_number_customer_following']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_common']) && $employee['e_number_customer_common'] != 0 ? ($employee['e_number_customer_common']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_customer_new']) && $employee['e_number_customer_new'] != 0 ? ($employee['e_number_customer_new']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_province']) && $employee['e_number_province'] != 0 ? ($employee['e_number_province']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_commission_sale_settlement']) && $employee['e_commission_sale_settlement'] != 0 ? ($employee['e_commission_sale_settlement']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_contract']) && $employee['e_number_contract'] != 0 ? ($employee['e_number_contract']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_revenue_contract']) && $employee['e_revenue_contract'] != 0 ? ($employee['e_revenue_contract']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_commission_sale']) && $employee['e_commission_sale'] != 0 ? ($employee['e_commission_sale']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_number_wr_contract']) && $employee['e_number_wr_contract'] != 0 ? ($employee['e_number_wr_contract']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_wr_revenue_contract']) && $employee['e_wr_revenue_contract'] != 0 ? ($employee['e_wr_revenue_contract']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_wr_commission_sale']) && $employee['e_wr_commission_sale'] != 0 ? ($employee['e_wr_commission_sale']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_contract_quantity']) && $employee['e_total_contract_quantity'] != 0 ? ($employee['e_total_contract_quantity']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_revenue_contract']) && $employee['e_total_revenue_contract'] != 0 ? ($employee['e_total_revenue_contract']) : '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. (isset($employee['e_total_commission_sale_value']) && $employee['e_total_commission_sale_value'] != 0 ? ($employee['e_total_commission_sale_value']) : '') .'</td>';
                $rows .= '</tr>';
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">Tỷ lệ HT</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_total_number_customer']) && $employee['per_total_number_customer'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_total_number_customer']) && $employee['per_total_number_customer'] != 0 ? ($employee['per_total_number_customer']) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_number_customer_following']) && $employee['per_number_customer_following'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_number_customer_following']) && $employee['per_number_customer_following'] != 0 ? ($employee['per_number_customer_following']) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_number_customer_common']) && $employee['per_number_customer_common'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_number_customer_common']) && $employee['per_number_customer_common'] != 0 ? ($employee['per_number_customer_common']) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_number_customer_new']) && $employee['per_number_customer_new'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_number_customer_new']) && $employee['per_number_customer_new'] != 0 ? ($employee['per_number_customer_new']) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_number_province']) && $employee['per_number_province'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_number_province']) && $employee['per_number_province'] != 0 ? ($employee['per_number_province']) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_settlement_standard_value']) && $employee['per_settlement_standard_value'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_settlement_standard_value']) && $employee['per_settlement_standard_value'] != 0 ? ($employee['per_settlement_standard_value']) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_order_quantity']) && $employee['per_order_quantity'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_order_quantity']) && $employee['per_order_quantity'] != 0 ? ($employee['per_order_quantity']) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_order_quantity_value']) && $employee['per_order_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_order_quantity_value']) && $employee['per_order_quantity_value'] != 0 ? ($employee['per_order_quantity_value']) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_standard_sale']) && $employee['per_standard_sale'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_standard_sale']) && $employee['per_standard_sale'] != 0 ? ($employee['per_standard_sale']) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_service_quantity']) && $employee['per_service_quantity'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_service_quantity']) && $employee['per_service_quantity'] != 0 ? ($employee['per_service_quantity']) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_service_quantity_value']) && $employee['per_service_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_service_quantity_value']) && $employee['per_service_quantity_value'] != 0 ? ($employee['per_service_quantity_value']) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_service_standard_sale']) && $employee['per_service_standard_sale'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_service_standard_sale']) && $employee['per_service_standard_sale'] != 0 ? ($employee['per_service_standard_sale']) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_total_quantity']) && $employee['per_total_quantity'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_total_quantity']) && $employee['per_total_quantity'] != 0 ? ($employee['per_total_quantity']) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_total_quantity_value']) && $employee['per_total_quantity_value'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_total_quantity_value']) && $employee['per_total_quantity_value'] != 0 ? ($employee['per_total_quantity_value']) : '-') .'%</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;'.(isset($employee['per_total_standard_sale']) && $employee['per_total_standard_sale'] < 100 ? 'color:#c70808' : '').'">'. (isset($employee['per_total_standard_sale']) && $employee['per_total_standard_sale'] != 0 ? ($employee['per_total_standard_sale']) : '-') .'%</td>';
                $rows .= '</tr>';
            }
        }


        $result = '<table style="width: 100%; table-layout: auto; font-size: 10px;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 300px" rowspan="2"><b>Phòng ban/Bộ phận/Nhân viên</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 90px" rowspan="2"><b>Chỉ tiêu</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 90px" rowspan="2"><b>SL khách hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 90px" rowspan="2"><b>KH đang theo dõi</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 90px" rowspan="2"><b>KH chung</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 90px" rowspan="2"><b>KH mới khai thác</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 90px" rowspan="2"><b>SL thị trường</b></td>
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
                    <td style="border: 1px solid black; text-align: left"><b>KH</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['total_number_customer'] != 0 ? ($data['total']['total_number_customer']) : ($data['total']['total_number_customer'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['number_customer_following'] != 0 ? ($data['total']['number_customer_following']) : ($data['total']['number_customer_following'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['number_customer_common'] != 0 ? ($data['total']['number_customer_common']) : ($data['total']['number_customer_common'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['number_customer_new'] != 0 ? ($data['total']['number_customer_new']) : ($data['total']['number_customer_new'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['number_province'] != 0 ? ($data['total']['number_province']) : ($data['total']['number_province'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['settlement_standard_value'] != 0 ? ($data['total']['settlement_standard_value']) : ($data['total']['settlement_standard_value'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['order_quantity'] != 0 ? ($data['total']['order_quantity']) : ($data['total']['order_quantity'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['order_quantity_value'] != 0 ? ($data['total']['order_quantity_value']) : ($data['total']['order_quantity_value'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['standard_sale'] != 0 ? ($data['total']['standard_sale']) : ($data['total']['standard_sale'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['service_quantity'] != 0 ? ($data['total']['service_quantity']) : ($data['total']['service_quantity'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['service_quantity_value'] != 0 ? ($data['total']['service_quantity_value']) : ($data['total']['service_quantity_value'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['service_standard_sale'] != 0 ? ($data['total']['service_standard_sale']) : ($data['total']['service_standard_sale'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['total_quantity'] != 0 ? ($data['total']['total_quantity']) : ($data['total']['total_quantity'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['total_quantity_value'] != 0 ? ($data['total']['total_quantity_value']) : ($data['total']['total_quantity_value'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ( $data['total']['total_standard_sale'] != 0 ? ($data['total']['total_standard_sale']) : ($data['total']['total_standard_sale'])) .'</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: left"><b>TH</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_total_number_customer'] != 0 ? ($data['total']['e_total_number_customer']) : ($data['total']['e_total_number_customer'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_number_customer_following'] != 0 ? ($data['total']['e_number_customer_following']) : ($data['total']['e_number_customer_following'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_number_customer_common'] != 0 ? ($data['total']['e_number_customer_common']) : ($data['total']['e_number_customer_common'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_number_customer_new'] != 0 ? ($data['total']['e_number_customer_new']) : ($data['total']['e_number_customer_new'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_number_province'] != 0 ? ($data['total']['e_number_province']) : ($data['total']['e_number_province'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_commission_sale_settlement'] != 0 ? ($data['total']['e_commission_sale_settlement']) : ($data['total']['e_commission_sale_settlement'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_number_contract'] != 0 ? ($data['total']['e_number_contract']) : ($data['total']['e_number_contract'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_revenue_contract'] != 0 ? ($data['total']['e_revenue_contract']) : ($data['total']['e_revenue_contract'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_commission_sale'] != 0 ? ($data['total']['e_commission_sale']) : ($data['total']['e_commission_sale'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_number_wr_contract'] != 0 ? ($data['total']['e_number_wr_contract']) : ($data['total']['e_number_wr_contract'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_wr_revenue_contract'] != 0 ? ($data['total']['e_wr_revenue_contract']) : ($data['total']['e_wr_revenue_contract'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_wr_commission_sale'] != 0 ? ($data['total']['e_wr_commission_sale']) : ($data['total']['e_wr_commission_sale'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_total_contract_quantity'] != 0 ? ($data['total']['e_total_contract_quantity']) : ($data['total']['e_total_contract_quantity'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_total_revenue_contract'] != 0 ? ($data['total']['e_total_revenue_contract']) : ($data['total']['e_total_revenue_contract'])) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['e_total_commission_sale_value'] != 0 ? ($data['total']['e_total_commission_sale_value']) : ($data['total']['e_total_commission_sale_value'])) .'</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: left"><b>Tỷ lệ HT</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_total_number_customer'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_total_number_customer'] != 0 ? ($data['total']['per_total_number_customer']) : ($data['total']['per_total_number_customer'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_number_customer_following'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_number_customer_following'] != 0 ? ($data['total']['per_number_customer_following']) : ($data['total']['per_number_customer_following'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_number_customer_common'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_number_customer_common'] != 0 ? ($data['total']['per_number_customer_common']) : ($data['total']['per_number_customer_common'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_number_customer_new'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_number_customer_new'] != 0 ? ($data['total']['per_number_customer_new']) : ($data['total']['per_number_customer_new'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_number_province'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_number_province'] != 0 ? ($data['total']['per_number_province']) : ($data['total']['per_number_province'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_settlement_standard_value'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_settlement_standard_value'] != 0 ? ($data['total']['per_settlement_standard_value']) : ($data['total']['per_settlement_standard_value'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_order_quantity'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_order_quantity'] != 0 ? ($data['total']['per_order_quantity']) : ($data['total']['per_order_quantity'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_order_quantity_value'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_order_quantity_value'] != 0 ? ($data['total']['per_order_quantity_value']) : ($data['total']['per_order_quantity_value'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_standard_sale'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_standard_sale'] != 0 ? ($data['total']['per_standard_sale']) : ($data['total']['per_standard_sale'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_service_quantity'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_service_quantity'] != 0 ? ($data['total']['per_service_quantity']) : ($data['total']['per_service_quantity'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_service_quantity_value'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_service_quantity_value'] != 0 ? ($data['total']['per_service_quantity_value']) : ($data['total']['per_service_quantity_value'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_service_standard_sale'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_service_standard_sale'] != 0 ? ($data['total']['per_service_standard_sale']) : ($data['total']['per_service_standard_sale'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_total_quantity'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_total_quantity'] != 0 ? ($data['total']['per_total_quantity']) : ($data['total']['per_total_quantity'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_total_quantity_value'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_total_quantity_value'] != 0 ? ($data['total']['per_total_quantity_value']) : ($data['total']['per_total_quantity_value'])) .'%</b></td>
                    <td style="border: 1px solid black; text-align: right;'.($data['total']['per_total_standard_sale'] < 100 ? 'color:#c70808' : '').'"><b>'. ($data['total']['per_total_standard_sale'] != 0 ? ($data['total']['per_total_standard_sale']) : ($data['total']['per_total_standard_sale'])) .'%</b></td>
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

    public static function getDataFollowGroup($data, $commissionSaleSettlementCompany, $commissionSaleSettlementDepartment, $commissionSaleSettlementEmployee, $compay = null, $department = null) {
        $result = [
            'companyData' => [],
            'departmentData' => []
        ];
        foreach ($data as $item) {
            $commissionSaleSettlement = $commissionSaleSettlementEmployee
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
                // Tạo key nhóm dựa trên company_id và department_id
                $groupKey = $item['company_id'] . '-' . $item['department_id'];
                
                if (!array_key_exists($groupKey, $result['departmentData'])) {
                    $commissionSaleSettlement = $commissionSaleSettlementDepartment
                        ->where('department_id', $item['department_id'])
                        ->first();
                    // Nếu chưa tồn tại, thêm mới vào grouped
                    $result['departmentData'][$groupKey] = [
                        "fullname" => $item['fullname'],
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
                        "e_number_province_ary" => array_filter($item['e_number_province_ary']),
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
                        "fullname" => $existing['fullname'],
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
                        "e_number_province_ary" => array_unique(array_merge($existing['e_number_province_ary'], array_filter($item['e_number_province_ary']))),
                        "e_number_customer_following_ary" => array_unique(array_merge($existing['e_number_customer_following_ary'], array_filter($item['e_number_customer_following_ary']))),
                        "e_number_customer_common_ary" => array_unique(array_merge($existing['e_number_customer_common_ary'], array_filter($item['e_number_customer_common_ary']))),
                        "e_number_customer_new_ary" => array_unique(array_merge($existing['e_number_customer_new_ary'], array_filter($item['e_number_customer_new_ary']))),
                        "e_settlement_contract_ary" => $existing['e_settlement_contract_ary'],
                        "e_commission_sale_settlement" => $existing['e_commission_sale_settlement'],
                    ];
                }
            }
             
            if ($compay) {
                // Tạo key nhóm dựa trên company_id
                $groupKey = $item['company_id'];
                if (!array_key_exists($groupKey, $result['companyData'])) {
                    $commissionSaleSettlement = $commissionSaleSettlementCompany
                        ->where('company_id', $item['company_id'])
                        ->first();
                    // Nếu chưa tồn tại, thêm mới vào grouped
                    $result['companyData'][$groupKey] = [
                        "fullname" => $item['fullname'],
                        "company_id" => $item['company_id'],
                        "created_by" => $item['created_by'],
                        "department_id" => $item['department_id'],
                        "e_number_contract_ary" => array_filter($item['e_number_contract_ary'] ?? []),
                        "e_number_wr_contract_ary" => array_filter($item['e_number_wr_contract_ary'] ?? []),
                        "e_commission_sale" => (float)$item['e_commission_sale'],
                        "e_revenue_contract" => (float)$item['e_revenue_contract'],
                        "e_wr_commission_sale" => (float)($item['e_wr_commission_sale'] ?? 0),
                        "e_wr_revenue_contract" => (float)($item['e_wr_revenue_contract'] ?? 0),
                        "e_number_province_ary" => array_filter($item['e_number_province_ary']),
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
                        "fullname" => $existing['fullname'],
                        "company_id" => $existing['company_id'],
                        "created_by" => $existing['created_by'],
                        "department_id" => $existing['department_id'],
                        "e_number_contract_ary" => array_unique(array_merge($existing['e_number_contract_ary'], array_filter($item['e_number_contract_ary']))),
                        "e_commission_sale" => $existing['e_commission_sale'] + (float)$item['e_commission_sale'],
                        "e_revenue_contract" => $existing['e_revenue_contract'] + (float)$item['e_revenue_contract'],
                        "e_number_wr_contract_ary" => array_unique(array_merge($existing['e_number_wr_contract_ary'], array_filter($item['e_number_wr_contract_ary'] ?? []))),
                        "e_wr_commission_sale" => $existing['e_wr_commission_sale'] + (float)($item['e_wr_commission_sale'] ?? 0),
                        "e_wr_revenue_contract" => $existing['e_wr_revenue_contract'] + (float)($item['e_wr_revenue_contract'] ?? 0),
                        "e_number_province_ary" => array_unique(array_merge($existing['e_number_province_ary'], array_filter($item['e_number_province_ary']))),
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
}
