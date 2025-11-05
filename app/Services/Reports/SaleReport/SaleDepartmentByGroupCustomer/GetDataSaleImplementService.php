<?php

namespace App\Services\Reports\SaleReport\SaleDepartmentByGroupCustomer;

use App\Model\Customers\WrServiceContract;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Services\Reports\GetDataForPlanImplementSaleService;
use App\Services\Reports\GetDataForPlanImplementSaleService_;
use Illuminate\Support\Facades\DB;

class GetDataSaleImplementService
{

    public static function getSalesImplementDepartment(&$department, $request, $queryRevenueContract, $accountDetailsFirmContract, $accountDetailsWrContract)
    {

        $contractableIds = array_unique($accountDetailsFirmContract);
        $contractableIdsList = implode(',', $contractableIds);

        // hợp đồng hãng thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($addition_annex, $annex) = GetDataForPlanImplementSaleService::getAnnexDataForFirmContract($contractableIds);

        $firm_contracts = FirmContract::query()
            ->fromSub(function ($q) use ($request, $annex, $addition_annex, $contractableIdsList) {
                $q->select([
                    'fc.id', 'fc.department_id', 'departments.name','fc.customer_id',
                    DB::raw('fs.commission_sale as revenue_standard'),
                    DB::raw('(fctp.revenue_contract +  COALESCE(fcc.revenue_contract, 0) +
                    (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) -
                    fs.redundancy_cost + COALESCE(annex.revenue_contract, 0)
                     + COALESCE(addition_annex.revenue_contract, 0)) as revenue_contract'),
                ])
                    ->from('firm_contracts as fc')
                    ->join('departments', 'departments.id', '=', 'fc.department_id')
                    ->join('customers as c', 'fc.customer_id', '=', 'c.id')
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
                    ->joinSub(function ($q) {
                        $q->select('chg.customer_group_id', 'chg.customer_id')
                            ->from('customer_has_groups as chg')
                            ->join('customer_groups as cg', 'cg.id', '=', 'chg.customer_group_id');
                    }, 'chg', 'chg.customer_id', '=', 'fc.customer_id')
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
                    ->where('fs.status', 2)
                    ->whereIn('fc.status', [FirmContract::CO_HIEU_LUC, FirmContract::DANG_QUYET_TOAN, FirmContract::DA_QUYET_TOAN]);

                if (!empty($contractableIdsList)) {
                    $q->whereRaw("fc.id IN ($contractableIdsList)");
                } else {
                    $q->whereNull('fc.id');
                }

                if ($request->customer_group_id) {
                    $q->whereIn('chg.customer_group_id', $request->customer_group_id);
                }
            }, 'fc')
            ->groupBy('fc.department_id')
            ->select(
                [
                    'fc.department_id',
                    'fc.name',
                    DB::raw('JSON_ARRAYAGG(fc.customer_id) as number_customer'),
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_contract_ary'),
                    DB::raw('COUNT(*) as e_number_contract'),
                    DB::raw('SUM(fc.revenue_standard) as e_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_revenue_contract'),
                ]
            )
            ->get();

        foreach ($firm_contracts as $item) {
            $number_customer = json_decode($item['number_customer'], true);
            unset($item['number_customer']);
            $item['e_number_customer_ary'] = array_values(array_filter(array_unique($number_customer),  function($item) {
                return $item !== null;
            })) ?? [];
            $e_number_contract_ary = json_decode($item['e_number_contract_ary'], true) ?? [];
            $item['e_number_contract_ary'] = array_values(array_filter(array_unique($e_number_contract_ary),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer'] = count($item['e_number_customer_ary']);
            $item['e_number_contract'] = count($item['e_number_contract_ary']);

            $item['e_number_wr_contract_ary'] = [];
            $item['e_number_wr_contract'] = 0;
            $item['e_wr_commission_sale'] = 0;
            $item['e_wr_revenue_contract'] = 0;
            $department->push(collect($item));
        }

        // hợp đồng dich vu thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($annex, $addition_annex) = GetDataForPlanImplementSaleService::getAnnexDataForWrContract($queryRevenueContract);

        $contractableIds = $accountDetailsWrContract;
        $contractableIdsList = implode(',', $contractableIds);

        $wr_contracts = WrServiceContract::query()
            ->fromSub(function ($q) use ($request, $annex, $addition_annex, $queryRevenueContract, $contractableIdsList) {
                $q->select([
                    'fc.id', 'fc.customer_id', 'fc.department_id','departments.name',
                    DB::raw('( (d.revenue_standard + (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) - fs.contingency_expense) + COALESCE(addition_annex.revenue_standard, 0) - COALESCE(annex.revenue_standard, 0)) as revenue_standard'),
                    DB::raw('(d.revenue_contract  + (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) - fs.contingency_expense) + COALESCE(addition_annex.revenue_contract, 0) + COALESCE(addition_annex.revenue_contract, 0) as revenue_contract'),
                ])
                    ->from('wr_service_contracts as fc')
                    ->join('customers as c', 'fc.customer_id', '=', 'c.id')
                    ->join('wr_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
                    ->join('departments', 'departments.id', '=', 'fc.department_id')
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
                        $q->select('chg.customer_group_id', 'chg.customer_id')
                            ->from('customer_has_groups as chg')
                            ->join('customer_groups as cg', 'cg.id', '=', 'chg.customer_group_id');
                    }, 'chg', 'chg.customer_id', '=', 'fc.customer_id')
                    ->where('fs.status', 2)
                    ->whereIn('fc.status', [WrServiceContract::CO_HIEU_LUC, WrServiceContract::DANG_QUYET_TOAN, WrServiceContract::DA_QUYET_TOAN]);

                if (!empty($contractableIdsList)) {
                    $q->whereRaw("fc.id IN ($contractableIdsList)");
                } else {
                    $q->whereNull('fc.id');
                }

                if ($request->customer_group_id) {
                    $q->whereIn('chg.customer_group_id', $request->customer_group_id);
                }
            }, 'fc')->groupBy('fc.department_id')
            ->select(
                [
                    'fc.department_id',
                    'fc.name',
                    DB::raw('JSON_ARRAYAGG(fc.customer_id) as number_customer'),
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_wr_contract_ary'),
                    DB::raw('COUNT(*) as e_number_wr_contract'),

                    DB::raw('SUM(fc.revenue_standard) as e_wr_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_wr_revenue_contract'),
                ]
            )
            ->get();

        foreach ($wr_contracts as $item) {
            // check type
            $number_customer = json_decode($item['number_customer'], true);
            unset($item['number_customer']);
            $item['e_number_customer_ary'] = array_values(array_filter(array_unique($number_customer),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer'] = count($item['e_number_customer_ary']);
            self::pushDataDepartment($department, $item);
        }
    }

    public static function getSalesImplementEmployee(&$employee, $request, $queryRevenueContract, $accountDetailsFirmContract, $accountDetailsWrContract)
    {
        $contractableIds = array_unique($accountDetailsFirmContract);
        $contractableIdsList = implode(',', $contractableIds);

        // hợp đồng hãng thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($addition_annex, $annex) = GetDataForPlanImplementSaleService::getAnnexDataForFirmContract($contractableIds);

        $firm_contracts = FirmContract::query()
            ->fromSub(function ($q) use ($request, $annex, $addition_annex, $contractableIdsList) {
                $q->select([
                    'fc.id', 'fc.customer_id', 'fc.department_id', 'fc.created_by','ef.fullname',

                    DB::raw('fs.commission_sale as revenue_standard'),
                    DB::raw('(fctp.revenue_contract +  COALESCE(fcc.revenue_contract, 0) +
                    (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) -
                    fs.redundancy_cost + COALESCE(annex.revenue_contract, 0)
                     + COALESCE(addition_annex.revenue_contract, 0)) as revenue_contract'),
                ])
                    ->from('firm_contracts as fc')
                    ->join('customers as c', 'fc.customer_id', '=', 'c.id')
                    ->leftJoin('employees as e', 'e.id', '=', 'fc.created_by')
                    ->leftJoin('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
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
                    ->joinSub(function ($q) {
                        $q->select('chg.customer_group_id', 'chg.customer_id')
                            ->from('customer_has_groups as chg')
                            ->join('customer_groups as cg', 'cg.id', '=', 'chg.customer_group_id');
                    }, 'chg', 'chg.customer_id', '=', 'fc.customer_id')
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
                    ->where('fs.status', 2)
                    ->whereIn('fc.status', [FirmContract::CO_HIEU_LUC, FirmContract::DANG_QUYET_TOAN, FirmContract::DA_QUYET_TOAN]);

                if (!empty($contractableIdsList)) {
                    $q->whereRaw("fc.id IN ($contractableIdsList)");
                }else {
                    $q->whereNull('fc.id');
                }

                if ($request->customer_group_id) {
                    $q->whereIn('chg.customer_group_id', $request->customer_group_id);
                }
            }, 'fc')->groupBy('fc.created_by', 'fc.department_id')
            ->select(
                [
                    DB::raw('JSON_ARRAYAGG(fc.customer_id) as number_customer'),
                    'fc.department_id',
                    'fc.created_by',
                    'fc.fullname',
//                    DB::raw('JSON_ARRAYAGG(fc.settlement_contract_id) as e_settlement_contract_ary'),
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_contract_ary'),
                    DB::raw('COUNT(*) as e_number_contract'),
//                    DB::raw('SUM(fc.commission_sale_settlement) as e_commission_sale_settlement'),

                    DB::raw('SUM(fc.revenue_standard) as e_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_revenue_contract'),
                ]
            )
            ->get();

        foreach ($firm_contracts as $item) {
            $number_customer = json_decode($item['number_customer'], true);
            unset($item['number_customer']);
            $item['e_number_customer_ary'] = array_values(array_filter(array_unique($number_customer),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer'] = count($item['e_number_customer_ary']);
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
            $item['e_number_wr_contract'] = 0;
            $item['e_wr_commission_sale'] = 0;
            $item['e_wr_revenue_contract'] = 0;
            $employee->push(collect($item));
        }

        // hợp đồng dich vu thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($annex, $addition_annex) = GetDataForPlanImplementSaleService::getAnnexDataForWrContract($queryRevenueContract);
        $contractableIds = array_unique($accountDetailsWrContract);
        $contractableIdsList = implode(',', $contractableIds);

        $wr_contracts = WrServiceContract::query()
            ->fromSub(function ($q) use ($request, $annex, $addition_annex, $queryRevenueContract, $contractableIdsList) {
                $q->select([
                    'fc.id', 'fc.customer_id', 'fc.department_id', 'fc.created_by','ef.fullname',
                    DB::raw('( (d.revenue_standard + (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) - fs.contingency_expense) + COALESCE(addition_annex.revenue_standard, 0) - COALESCE(annex.revenue_standard, 0)) as revenue_standard'),
                    DB::raw('(d.revenue_contract  + (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) - fs.contingency_expense) + COALESCE(addition_annex.revenue_contract, 0) + COALESCE(addition_annex.revenue_contract, 0) as revenue_contract'),
                ])
                    ->from('wr_service_contracts as fc')
                    ->join('customers as c', 'fc.customer_id', '=', 'c.id')
                    ->join('wr_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
                    ->leftJoin('employees as e', 'e.id', '=', 'fc.created_by')
                    ->leftJoin('employee_infos as ef', 'e.employee_info_id', '=', 'ef.id')
                    ->joinSub(function ($q) {
                        $q->select('chg.customer_group_id', 'chg.customer_id')
                            ->from('customer_has_groups as chg')
                            ->join('customer_groups as cg', 'cg.id', '=', 'chg.customer_group_id');
                    }, 'chg', 'chg.customer_id', '=', 'fc.customer_id')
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
                if ($request->customer_group_id) {
                    $q->whereIn('chg.customer_group_id', $request->customer_group_id);
                }

                if (!empty($contractableIdsList)) {
                    $q->whereRaw("fc.id IN ($contractableIdsList)");
                }else {
                    $q->whereNull('fc.id');
                }
            }, 'fc')->groupBy('fc.created_by', 'fc.department_id')
            ->select(
                [
                    'fc.department_id',
                    'fc.created_by',
                    'fc.fullname',
                    DB::raw('JSON_ARRAYAGG(fc.customer_id) as number_customer'),
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_wr_contract_ary'),
                    DB::raw('COUNT(*) as e_number_wr_contract'),
                    DB::raw('SUM(fc.revenue_standard) as e_wr_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_wr_revenue_contract'),
                ]
            )
            ->get();

        foreach ($wr_contracts as $item) {
            // check type
            $number_customer = json_decode($item['number_customer'], true);
            unset($item['number_customer']);
            $item['e_number_customer_ary'] = array_values(array_filter(array_unique($number_customer),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer'] = count($item['e_number_customer_ary']);
            self::pushDataEmployee($employee, $item);
        }
        return;
    }

    public static function getSalesImplementGroupCustomer(&$group, $request, $queryRevenueContract, $accountDetailsFirmContract, $accountDetailsWrContract)
    {
        $contractableIds = array_unique($accountDetailsFirmContract);
        $contractableIdsList = implode(',', $contractableIds);

        // hợp đồng hãng thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($addition_annex, $annex) = GetDataForPlanImplementSaleService::getAnnexDataForFirmContract($contractableIds);

        $firm_contracts = FirmContract::query()
            ->fromSub(function ($q) use ($request, $annex, $addition_annex, $contractableIdsList) {
                $q->select([
                    'fc.id', 'fc.customer_id', 'chg.customer_group_id', 'fc.department_id', 'fc.created_by','chg.name',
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
                    ->joinSub(function ($q) {
                        $q->select('chg.customer_group_id', 'chg.customer_id', 'cg.name')
                            ->from('customer_has_groups as chg')
                            ->join('customer_groups as cg', 'cg.id', '=', 'chg.customer_group_id');
                    }, 'chg', 'chg.customer_id', '=', 'fc.customer_id')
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
                    ->where('fs.status', 2)
                    ->whereIn('fc.status', [FirmContract::CO_HIEU_LUC, FirmContract::DANG_QUYET_TOAN, FirmContract::DA_QUYET_TOAN]);

                if (!empty($contractableIdsList)) {
                    $q->whereRaw("fc.id IN ($contractableIdsList)");
                }else {
                    $q->whereNull('fc.id');
                }

                if ($request->customer_group_id) {
                    $q->whereIn('chg.customer_group_id', $request->customer_group_id);
                }
            }, 'fc')->groupBy(['fc.customer_group_id', 'fc.created_by', 'fc.department_id'])
            ->select(
                [
                    'fc.department_id',
                    'fc.created_by',
                    'fc.customer_group_id',
                    'fc.name',
                    DB::raw('JSON_ARRAYAGG(fc.customer_id) as number_customer'),
//                    DB::raw('JSON_ARRAYAGG(fc.settlement_contract_id) as e_settlement_contract_ary'),
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_contract_ary'),
                    DB::raw('COUNT(*) as e_number_contract'),
//                    DB::raw('SUM(fc.commission_sale_settlement) as e_commission_sale_settlement'),

                    DB::raw('SUM(fc.revenue_standard) as e_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_revenue_contract'),
                ]
            )
            ->get();
        foreach ($firm_contracts as $item) {
            $number_customer = json_decode($item['number_customer'], true);
            unset($item['number_customer']);
            $item['e_number_customer_ary'] = array_values(array_filter(array_unique($number_customer),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer'] = count($item['e_number_customer_ary']);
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

            $item['e_number_wr_contract'] = 0;
            $item['e_wr_commission_sale'] = 0;
            $item['e_wr_revenue_contract'] = 0;
            $group->push(collect($item));
        }

        // hợp đồng dich vu thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($annex, $addition_annex) = GetDataForPlanImplementSaleService::getAnnexDataForWrContract($queryRevenueContract);
        $contractableIds = array_unique($accountDetailsWrContract);
        $contractableIdsList = implode(',', $contractableIds);

        $wr_contracts = WrServiceContract::query()
            ->fromSub(function ($q) use ($request, $annex, $addition_annex, $queryRevenueContract, $contractableIdsList) {
                $q->select([
                    'fc.id', 'fc.customer_id', 'chg.customer_group_id', 'fc.department_id', 'fc.created_by','chg.name',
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
                    ->joinSub(function ($q) {
                        $q->select('chg.customer_group_id', 'cg.name', 'chg.customer_id')
                            ->from('customer_has_groups as chg')
                            ->join('customer_groups as cg', 'cg.id', '=', 'chg.customer_group_id');
                    }, 'chg', 'chg.customer_id', '=', 'fc.customer_id')
                    ->where('fs.status', 2)
                    ->whereIn('fc.status', [WrServiceContract::CO_HIEU_LUC, WrServiceContract::DANG_QUYET_TOAN, WrServiceContract::DA_QUYET_TOAN]);

                if (!empty($contractableIdsList)) {
                    $q->whereRaw("fc.id IN ($contractableIdsList)");
                }else {
                    $q->whereNull('fc.id');
                }

                if ($request->customer_group_id) {
                    $q->whereIn('chg.customer_group_id', $request->customer_group_id);
                }
            }, 'fc')->groupBy(['fc.customer_group_id', 'fc.created_by', 'fc.department_id'])
            ->select(
                [
                    'fc.department_id',
                    'fc.created_by',
                    'fc.customer_group_id',
                    'fc.name',
                    DB::raw('JSON_ARRAYAGG(fc.customer_id) as number_customer'),
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_wr_contract_ary'),
                    DB::raw('COUNT(*) as e_number_wr_contract'),

                    DB::raw('SUM(fc.revenue_standard) as e_wr_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_wr_revenue_contract'),
                ]
            )
            ->get();

        foreach ($wr_contracts as $item) {
            // check type
            $number_customer = json_decode($item['number_customer'], true);
            unset($item['number_customer']);
            $item['e_number_customer_ary'] = array_values(array_filter(array_unique($number_customer),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer'] = count($item['e_number_customer_ary']);
            self::pushDataGroupCustomer($group, $item);
        }
    }

    public static function getSalesImplementCustomer(&$customer, $request, $queryRevenueContract, $accountDetailsFirmContract, $accountDetailsWrContract)
    {

        $contractableIds = array_unique($accountDetailsFirmContract);
        $contractableIdsList = implode(',', $contractableIds);

        // hợp đồng hãng thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($addition_annex, $annex) = GetDataForPlanImplementSaleService::getAnnexDataForFirmContract($contractableIds);

        $firm_contracts = FirmContract::query()
            ->fromSub(function ($q) use ($request, $addition_annex, $annex, $contractableIdsList) {
                $q->select([
                    'fc.id', 'fc.customer_id', 'fc.department_id', 'fc.created_by', 'chg.customer_group_id','c.fullname as customer_name',
                    'c.code as customer_code',
                    DB::raw('fs.commission_sale as revenue_standard'),
                    DB::raw('(fctp.revenue_contract +  COALESCE(fcc.revenue_contract, 0) +
                    (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) -
                    fs.redundancy_cost + COALESCE(annex.revenue_contract, 0)
                     + COALESCE(addition_annex.revenue_contract, 0)) as revenue_contract'),
                ])
                    ->from('firm_contracts as fc')
                    ->join('customers as c', 'fc.customer_id', '=', 'c.id')
                    ->joinSub(function ($q) {
                        $q->select('chg.customer_group_id', 'chg.customer_id')
                            ->from('customer_has_groups as chg')
                            ->join('customer_groups as cg', 'cg.id', '=', 'chg.customer_group_id');
                    }, 'chg', 'chg.customer_id', '=', 'fc.customer_id')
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
                    ->where('fs.status', 2)
                    ->whereIn('fc.status', [FirmContract::CO_HIEU_LUC, FirmContract::DANG_QUYET_TOAN, FirmContract::DA_QUYET_TOAN]);

                if (!empty($contractableIdsList)) {
                    $q->whereRaw("fc.id IN ($contractableIdsList)");
                }else {
                    $q->whereNull('fc.id');
                }

                if ($request->customer_group_id) {
                    $q->whereIn('chg.customer_group_id', $request->customer_group_id);
                }
            }, 'fc')->groupBy(['fc.customer_id', 'fc.customer_group_id', 'fc.created_by', 'fc.department_id'])
            ->select(
                [
                    'fc.department_id',
                    'fc.created_by',
                    'fc.customer_id',
                    'fc.customer_group_id',
                    'fc.customer_name',
                    'fc.customer_code',
                    DB::raw('JSON_ARRAYAGG(fc.customer_id) as number_customer'),
//                    DB::raw('JSON_ARRAYAGG(fc.settlement_contract_id) as e_settlement_contract_ary'),
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_contract_ary'),
                    DB::raw('COUNT(*) as e_number_contract'),
//                    DB::raw('SUM(fc.commission_sale_settlement) as e_commission_sale_settlement'),

                    DB::raw('SUM(fc.revenue_standard) as e_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_revenue_contract'),
                ]
            )
            ->get();

        foreach ($firm_contracts as $item) {
            $number_customer = json_decode($item['number_customer'], true);
            unset($item['number_customer']);
            $item['e_number_customer_ary'] = array_values(array_filter(array_unique($number_customer),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer'] = count($item['e_number_customer_ary']);
            $e_number_contract_ary = json_decode($item['e_number_contract_ary'], true) ?? [];
            $item['e_number_contract'] = count($e_number_contract_ary);

            $item['e_number_wr_contract_ary'] = [];
            $item['e_number_wr_contract'] = 0;
            $item['e_wr_commission_sale'] = 0;
            $item['e_wr_revenue_contract'] = 0;

            $item['e_number_contract_ary'] = $e_number_contract_ary;
            $customer->push(collect($item));
        }

        ;
        // hợp đồng dich vu thỏa mãn có tài khoản nơ và trạng thái có hiệu lực
        list($annex, $addition_annex) = GetDataForPlanImplementSaleService::getAnnexDataForWrContract($queryRevenueContract);
        $contractableIds = array_unique($accountDetailsWrContract);
        $contractableIdsList = implode(',', $contractableIds);

        $wr_contracts = WrServiceContract::query()
            ->fromSub(function ($q) use ($request, $annex, $addition_annex, $queryRevenueContract, $contractableIdsList) {
                $q->select([
                    'fc.id', 'fc.customer_id', 'fs.commission_sale', 'fc.department_id', 'fc.created_by', 'chg.customer_group_id','c.fullname as customer_name',
                    'c.code as customer_code',
                    DB::raw('( (d.revenue_standard + (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) - fs.contingency_expense) + COALESCE(addition_annex.revenue_standard, 0) - COALESCE(annex.revenue_standard, 0)) as revenue_standard'),
                    DB::raw('(d.revenue_contract  + (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) - fs.contingency_expense) + COALESCE(addition_annex.revenue_contract, 0) + COALESCE(addition_annex.revenue_contract, 0) as revenue_contract'),
                ])
                    ->from('wr_service_contracts as fc')
                    ->join('wr_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
                    ->join('customers as c', 'fc.customer_id', '=', 'c.id')
                    ->joinSub(function ($q) {
                        $q->select('chg.customer_group_id', 'chg.customer_id')
                            ->from('customer_has_groups as chg')
                            ->join('customer_groups as cg', 'cg.id', '=', 'chg.customer_group_id');
                    }, 'chg', 'chg.customer_id', '=', 'fc.customer_id')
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
                    $q->whereRaw("fc.id IN ($contractableIdsList)");
                }else {
                    $q->whereNull('fc.id');
                }

                if ($request->customer_group_id) {
                    $q->whereIn('chg.customer_group_id', $request->customer_group_id);
                }
            }, 'fc')->groupBy(['fc.customer_id','fc.customer_group_id', 'fc.created_by', 'fc.department_id'])
            ->select(
                [
                    'fc.department_id',
                    'fc.created_by',
                    'fc.customer_id',
                    'fc.customer_group_id',
                    'fc.customer_name',
                    'fc.customer_code',
                    DB::raw('JSON_ARRAYAGG(fc.customer_id) as number_customer'),
                    DB::raw('JSON_ARRAYAGG(fc.id) as e_number_wr_contract_ary'),
                    DB::raw('COUNT(*) as e_number_wr_contract'),
                    DB::raw('COUNT(DISTINCT fc.customer_id) AS e_wr_number_customer'),

                    DB::raw('SUM(fc.revenue_standard) as e_wr_commission_sale'),
                    DB::raw('SUM(fc.revenue_contract) as e_wr_revenue_contract'),
                ]
            )
            ->get();

        foreach ($wr_contracts as $item) {
            // check type
            $number_customer = json_decode($item['number_customer'], true);
            unset($item['number_customer']);
            $item['e_number_customer_ary'] = array_values(array_filter(array_unique($number_customer),  function($item) {
                return $item !== null;
            })) ?? [];
            $item['e_number_customer'] = count($item['e_number_customer_ary']);
            self::pushDataCustomer($customer, $item);
        }
        return;
    }

    public static function pushDataDepartment(&$department, $item)
    {
        $co = $department->where('department_id', $item['department_id'])->first();
        if ($co) {
            $e_number_wr_contract_ary = json_decode($item['e_number_wr_contract_ary'], true) ?? [];
            $co['e_number_wr_contract_ary'] = array_values(array_filter(array_unique($e_number_wr_contract_ary),  function($item) {
                return $item !== null;
            })) ?? [];
            $merged_e_number_customer_ary = array_unique(array_merge($co['e_number_customer_ary'] ?? [], $item['e_number_customer_ary']));
            $co['e_number_customer_ary'] = array_values($merged_e_number_customer_ary);
            $co['e_number_customer'] = count($co['e_number_customer_ary']);
            $co['e_number_wr_contract'] = count($e_number_wr_contract_ary);
            $co['e_wr_commission_sale'] = $item['e_wr_commission_sale'];
            $co['e_wr_revenue_contract'] = $item['e_wr_revenue_contract'];
        } else {
            $item['e_number_wr_contract'] = 0;
            $item['e_wr_commission_sale'] = 0;
            $item['e_wr_revenue_contract'] = 0;
            $department->push(collect($item));
        }
    }
    public static function pushDataEmployee(&$employee, $item)
    {
        $co = $employee->where('department_id', $item['department_id'])
            ->where('created_by', $item['created_by'])
            ->first();

        if ($co) {
            $e_number_wr_contract_ary = json_decode($item['e_number_wr_contract_ary'], true) ?? [];
            $co['e_number_wr_contract_ary'] = array_values(array_filter(array_unique($e_number_wr_contract_ary),  function($item) {
                return $item !== null;
            })) ?? [];
            $merged_e_number_customer_ary = array_unique(array_merge($co['e_number_customer_ary'] ?? [], $item['e_number_customer_ary']));
            $co['e_number_customer_ary'] = array_values($merged_e_number_customer_ary);
            $co['e_number_customer'] = count($co['e_number_customer_ary']);
            $co['e_number_wr_contract'] = count($e_number_wr_contract_ary);
            $co['e_wr_commission_sale'] = $item['e_wr_commission_sale'];
            $co['e_wr_revenue_contract'] = $item['e_wr_revenue_contract'];
        } else {
            $item['e_number_wr_contract'] = 0;
            $item['e_wr_commission_sale'] = 0;
            $item['e_wr_revenue_contract'] = 0;
            $employee->push(collect($item));
        }
    }

    public static function pushDataGroupCustomer(&$group, $item)
    {
        $co = $group->where('department_id', $item['department_id'])
            ->where('created_by', $item['created_by'])
            ->where('customer_group_id', $item['customer_group_id'])
            ->first();
        if ($co) {
            $e_number_wr_contract_ary = json_decode($item['e_number_wr_contract_ary'], true) ?? [];
            $co['e_number_wr_contract_ary'] = array_values(array_filter(array_unique($e_number_wr_contract_ary),  function($item) {
                return $item !== null;
            })) ?? [];
            $merged_e_number_customer_ary = array_unique(array_merge($co['e_number_customer_ary'] ?? [], $item['e_number_customer_ary']));
            $co['e_number_customer_ary'] = array_values($merged_e_number_customer_ary);
            $co['e_number_customer'] = count($co['e_number_customer_ary']);
            $co['e_number_wr_contract'] = count($e_number_wr_contract_ary);
            $co['e_wr_commission_sale'] = $item['e_wr_commission_sale'];
            $co['e_wr_revenue_contract'] = $item['e_wr_revenue_contract'];
        } else {
            $item['e_number_wr_contract'] = 0;
            $item['e_wr_commission_sale'] = 0;
            $item['e_wr_revenue_contract'] = 0;
            $group->push(collect($item));
        }
    }

    public static function pushDataCustomer($customer, $item)
    {
        $co = $customer->where('department_id', $item['department_id'])
            ->where('created_by', $item['created_by'])
            ->where('customer_group_id', $item['customer_group_id'])
            ->where('customer_id', $item['customer_id'])
            ->first();
        if ($co) {
            $e_number_wr_contract_ary = json_decode($item['e_number_wr_contract_ary'], true) ?? [];
            $co['e_number_wr_contract_ary'] = array_values(array_filter(array_unique($e_number_wr_contract_ary),  function($item) {
                return $item !== null;
            })) ?? [];
            $merged_e_number_customer_ary = array_unique(array_merge($co['e_number_customer_ary'] ?? [], $item['e_number_customer_ary']));
            $co['e_number_customer_ary'] = array_values($merged_e_number_customer_ary);
            $co['e_number_customer'] = count($co['e_number_customer_ary']);
            $co['e_number_wr_contract'] = count($e_number_wr_contract_ary);
            $co['e_wr_commission_sale'] = $item['e_wr_commission_sale'];
            $co['e_wr_revenue_contract'] = $item['e_wr_revenue_contract'];
        } else {
            $item['e_number_wr_contract'] = 0;
            $item['e_wr_commission_sale'] = 0;
            $item['e_wr_revenue_contract'] = 0;
            $customer->push(collect($item));
        }
    }
}
