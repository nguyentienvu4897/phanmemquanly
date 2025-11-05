<?php

namespace App\Services\Reports;

use App\Http\Requests\Sale\Firm\Contract\FirmContractApproveRequest;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\ClosingEntry;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceContractExtendProductService;
use App\Model\Customers\WrServiceContractExtendProductServiceItem;
use App\Model\Customers\WrServiceContractMerchandise;
use App\Model\Customers\WrServiceContractProduct;
use App\Model\Customers\WrServiceContractProductItem;
use App\Model\Customers\WrServiceContractProductService;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\Plan\SalesCompanyPlan;
use App\Model\Sale\Firm\Contract\FirmContract;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class GetDataForPlanImplementSaleService_
{
    public static function getAnnexDataForFirmContract() {
        $addition_annex = DB::table('firm_contracts as fc')
            ->where('type', 2)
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
            })->select([
                'parent_contract_id',
                DB::raw('SUM(fctp.revenue_contract +  COALESCE(fcc.revenue_contract, 0)) as revenue_contract'),
                DB::raw('SUM(fctp.revenue_standard +  COALESCE(fcc.revenue_standard, 0)) as revenue_standard'),
            ])->groupBy('parent_contract_id');

        $annex = DB::table('firm_contracts as fc')
            ->where('type', 3)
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
            })->select([
                'parent_contract_id',
                DB::raw('SUM(fctp.revenue_contract +  COALESCE(fcc.revenue_contract, 0)) as revenue_contract'),
                DB::raw('SUM(fctp.revenue_standard +  COALESCE(fcc.revenue_standard, 0)) as revenue_standard'),
            ])->groupBy('parent_contract_id');

        return [$addition_annex, $annex];
    }

    public static function getAnnexDataForWrContract($queryRevenueContract) {

        $addition_annex = DB::table('wr_service_contracts as fc')
            ->where('type', 3)
            ->leftJoinSub($queryRevenueContract, 'd', function ($join) {
                $join->on('fc.id', '=', 'd.wr_contract_id');
            })
            ->select([
                'parent_id',
                DB::raw('SUM(d.revenue_contract) as revenue_contract'),
                DB::raw('SUM(d.revenue_standard) as revenue_standard'),

            ])->groupBy('parent_id');

        $annex = DB::table('wr_service_contracts as fc')
            ->where('type', 4)
            ->leftJoinSub($queryRevenueContract, 'd', function ($join) {
                $join->on('fc.id', '=', 'd.wr_contract_id');
            })
            ->select([
                'parent_id',
                DB::raw('SUM(d.revenue_contract) as revenue_contract'),
                DB::raw('SUM(d.revenue_standard) as revenue_standard'),

            ])->groupBy('parent_id');

        return [$addition_annex, $annex];
    }

    public static function getRevenueContract() {
        $wr_product_items = WrServiceContractProductItem::query()->from('wr_service_contract_product_items as wr_product_items')
            ->select([
                'wr_contract.id as wr_contract_id',
                'wr_product_items.product_id as object_id',
                DB::raw('(wr_product_items.quantity * (wr_product_items.sell_price - (wr_product_items.sell_price * wr_product_items.sale_percent / 100))) as revenue_contract'),
                DB::raw('(wr_product_items.quantity * wr_product_items.net_price) as revenue_net'),
                DB::raw('(wr_product_items.quantity * wr_product_items.standard_price) as revenue_standard'),
            ])
            ->leftJoin('wr_service_contracts as wr_contract', 'wr_contract.id', '=', 'wr_product_items.wr_service_contract_id')
            ->where('wr_product_items.quantity', '>', 0);

        $wr_extend_products = WrServiceContractExtendProductServiceItem::query()->from('wr_service_contract_extend_product_service_items as extend_item')
            ->select([
                'wr_contract.id as wr_contract_id',
                'extend_item.product_id as object_id',
                DB::raw('(extend_item.qty * (extend_item.price - (extend_item.price * extend_item.sale_percent / 100))) as revenue_contract'),
                DB::raw('(extend_item.qty * extend_item.net_price) as revenue_net'),
                DB::raw('(extend_item.qty * extend_item.standard_price) as revenue_standard'),
            ])
            ->leftJoin('wr_service_contracts as wr_contract', 'wr_contract.id', '=', 'extend_item.wr_service_contract_id')
            ->where('extend_item.qty', '>', 0);

        $wr_merchandise = WrServiceContractMerchandise::query()->from('wr_service_contract_merchandises as mer')
            ->select([
                'wr_contract.id as wr_contract_id',
                'mer.product_id as object_id',
                DB::raw('(mer.qty * mer.price) as revenue_contract'),
                DB::raw('(mer.qty * mer.net_price) as revenue_net'),
                DB::raw('(mer.qty * mer.standard_price) as revenue_standard'),
            ])
            ->leftJoin('wr_service_contracts as wr_contract', 'wr_contract.id', '=', 'mer.wr_service_contract_id')
            ->where('mer.qty', '>', 0);

        // dich vu hop dong dich vu
        $wr_product = WrServiceContractProduct::query()->from('wr_service_contract_products as wr_products')
            ->select([
                'wr_contract.id as wr_contract_id',
                'wr_products.product_id as object_id',
                DB::raw('(wr_products.engineering_work_qty * wr_products.price_after_discount) as revenue_contract'),
                DB::raw('(wr_products.engineering_work_qty * wr_products.net_price) as revenue_net'),
                DB::raw('(wr_products.engineering_work_qty * wr_products.standard_price) as revenue_standard'),
            ])
            ->leftJoin('wr_service_contracts as wr_contract', 'wr_contract.id', '=', 'wr_products.wr_service_contract_id')
            ->where('wr_products.engineering_work_qty', '>', 0);

        $wr_product_service = WrServiceContractProductService::query()->from('wr_service_contract_product_services as wr_product_service')
            ->select([
                'wr_contract.id as wr_contract_id',
                'wr_product_service.cost_id as object_id',
                DB::raw('wr_product_service.quantity * (wr_product_service.sell_price - (wr_product_service.sell_price * wr_product_service.sale_percent / 100)) as revenue_contract'),
                DB::raw('wr_product_service.quantity * wr_product_service.net_price as revenue_net'),
                DB::raw('wr_product_service.quantity * wr_product_service.standard_price as revenue_standard'),
            ])
            ->leftJoin('wr_service_contracts as wr_contract', 'wr_contract.id', '=', 'wr_product_service.wr_service_contract_id')
            ->where('wr_product_service.quantity', '>', 0);

        $wr_extend_service = WrServiceContractExtendProductService::query()->from('wr_service_contract_extend_product_services as extend_service')
            ->select([
                'wr_contract.id as wr_contract_id',
                'extend_service.service_id as object_id',
                DB::raw('((extend_service.price - (extend_service.price * extend_service.sale_percent / 100)) * extend_service.quantity) as revenue_contract'),
                DB::raw('(extend_service.net_price * extend_service.quantity) as revenue_net'),
                DB::raw('(extend_service.standard_price * extend_service.quantity) as revenue_standard'),
            ])
            ->leftJoin('wr_service_contracts as wr_contract', 'wr_contract.id', '=', 'extend_service.wr_service_contract_id')
            ->where('extend_service.quantity', '>', 0);


        $q = $wr_product_items->union($wr_extend_products)->union($wr_merchandise)->union($wr_product)->union($wr_product_service)->union($wr_extend_service);

        $query_contract = DB::query()->fromSub($q, 'qc')
            ->select([
                'wr_contract_id',
                DB::raw('SUM(revenue_contract) as revenue_contract'),
                DB::raw('SUM(revenue_standard) as revenue_standard'),
            ])
            ->groupBy(['wr_contract_id']);

        return $query_contract;

    }

    // doanh số tiêu chuẩn quyết toán theo tháng, khu vực
    public static function getCommissionSaleSettlementMonthProvince($request, $department_ids = null, $employee_ids = null, $customer_ids = null) {
        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'c.province_id' ,'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
                DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary'),
                DB::raw('YEAR(sc.approved_time) AS year'),
                DB::raw('MONTH(sc.approved_time) AS month'),
            ])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', FirmContract::class)
                    ->where('sc.status', 5);
            })
            ->join('firm_settlement_contract_detail as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            })
            ->join('customers as c', 'f.id', '=', 'c.id');


        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementContractDetails = $settlementContractDetails->groupBy(
            DB::raw('YEAR(sc.approved_time)'),
            DB::raw('MONTH(sc.approved_time)'),
            'c.province_id');

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'c.province_id', 'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
                DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary'),
                DB::raw('YEAR(sc.approved_time) AS year'),
                DB::raw('MONTH(sc.approved_time) AS month'),
            ])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            })
            ->join('customers as c', 'f.id', '=', 'c.id');

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy(
            DB::raw('YEAR(sc.approved_time)'),
            DB::raw('MONTH(sc.approved_time)'), 'c.province_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('year', 'month', 'province_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['year', 'month', 'province_id']);

        return $query->get();
    }

    public static function addCommisionSaleSettlementMonthProvince($commissionSaleSettlementDepartment, $emplementSaleDepartmentCollect) {
        foreach ($emplementSaleDepartmentCollect as $d) {
            $commissionSaleSettlement = $commissionSaleSettlementDepartment
                ->where('province_id', $d['province_id'])
                ->where('year', $d['year'])
                ->where('month', $d['month'])
                ->first();

            if($commissionSaleSettlement) {
                $d['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary);
                $d['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
            } else {
                $d['e_settlement_contract_ary'] = [];
                $d['e_commission_sale_settlement'] = 0;
            }
        }

        return $emplementSaleDepartmentCollect;
    }

    // doanh số tiêu chuẩn quyết toán theo tháng, khu vực, công ty
    public static function getCommissionSaleSettlementMonthProvinceCompany($request, $department_ids = null, $employee_ids = null, $customer_ids = null) {
        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'c.province_id' ,'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
                DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary'),
                DB::raw('YEAR(sc.approved_time) AS year'),
                DB::raw('MONTH(sc.approved_time) AS month'),
            ])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', FirmContract::class)
                    ->where('sc.status', 5);
            })
            ->join('firm_settlement_contract_detail as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            })
            ->join('customers as c', 'f.id', '=', 'c.id');


        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementContractDetails = $settlementContractDetails->groupBy(
            DB::raw('YEAR(sc.approved_time)'),
            DB::raw('MONTH(sc.approved_time)'),
            'f.department_id', 'c.province_id');

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'c.province_id', 'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
                DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary'),
                DB::raw('YEAR(sc.approved_time) AS year'),
                DB::raw('MONTH(sc.approved_time) AS month'),
            ])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            })
            ->join('customers as c', 'f.id', '=', 'c.id');

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy(
            DB::raw('YEAR(sc.approved_time)'),
            DB::raw('MONTH(sc.approved_time)'), 'f.department_id', 'c.province_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('company_id', 'year', 'month', 'department_id', 'province_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['year', 'month', 'department_id', 'province_id']);

        return $query->get();
    }

    // doanh số tiêu chuẩn quyết toán theo tháng, khu vực, phòng ban
    public static function getCommissionSaleSettlementMonthProvinceDepartment($request, $department_ids = null, $employee_ids = null, $customer_ids = null) {
        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'c.province_id' ,'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
                DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary'),
                DB::raw('YEAR(sc.approved_time) AS year'),
                DB::raw('MONTH(sc.approved_time) AS month'),
            ])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', FirmContract::class)
                    ->where('sc.status', 5);
            })
            ->join('firm_settlement_contract_detail as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            })
            ->join('customers as c', 'f.id', '=', 'c.id');


        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementContractDetails = $settlementContractDetails->groupBy(
            DB::raw('YEAR(sc.approved_time)'),
            DB::raw('MONTH(sc.approved_time)'),
            'f.department_id', 'c.province_id');

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'c.province_id', 'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
                DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary'),
                DB::raw('YEAR(sc.approved_time) AS year'),
                DB::raw('MONTH(sc.approved_time) AS month'),
            ])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            })
            ->join('customers as c', 'f.id', '=', 'c.id');

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy(
            DB::raw('YEAR(sc.approved_time)'),
            DB::raw('MONTH(sc.approved_time)'), 'f.department_id', 'c.province_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('year', 'month', 'department_id', 'province_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['year', 'month', 'department_id', 'province_id']);

        return $query->get();
    }

    public static function addCommisionSaleSettlementMonthProvinceCompany($commissionSaleSettlementDepartment, $emplementSaleDepartmentCollect) {
        foreach ($emplementSaleDepartmentCollect as $d) {
            $commissionSaleSettlement = $commissionSaleSettlementDepartment
                ->where('province_id', $d['province_id'])
                ->where('year', $d['year'])
                ->where('month', $d['month'])
                ->where('company_id', $d['company_id'])
                ->first();

            if($commissionSaleSettlement) {
                $d['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary);
                $d['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
            } else {
                $d['e_settlement_contract_ary'] = [];
                $d['e_commission_sale_settlement'] = 0;
            }
        }

        return $emplementSaleDepartmentCollect;
    }

    public static function addCommisionSaleSettlementMonthProvinceDepartment($commissionSaleSettlementDepartment, $emplementSaleDepartmentCollect) {
        foreach ($emplementSaleDepartmentCollect as $d) {
            $commissionSaleSettlement = $commissionSaleSettlementDepartment
                ->where('province_id', $d['province_id'])
                ->where('year', $d['year'])
                ->where('month', $d['month'])
                ->where('department_id', $d['department_id'])
                ->first();

            if($commissionSaleSettlement) {
                $d['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary);
                $d['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
            } else {
                $d['e_settlement_contract_ary'] = [];
                $d['e_commission_sale_settlement'] = 0;
            }
        }

        return $emplementSaleDepartmentCollect;
    }

    // doanh số tiêu chuẩn quyết toán theo tháng, khu vực, phòng ban, nhân viên
    public static function getCommissionSaleSettlementMonthProvinceDepartmentEmployee($request, $department_ids = null, $employee_ids = null, $customer_ids = null) {
        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'c.province_id' ,'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
                DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary'),
                DB::raw('YEAR(sc.approved_time) AS year'),
                DB::raw('MONTH(sc.approved_time) AS month'),
            ])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', FirmContract::class)
                    ->where('sc.status', 5);
            })
            ->join('firm_settlement_contract_detail as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            })
            ->join('customers as c', 'f.id', '=', 'c.id');


        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementContractDetails = $settlementContractDetails->groupBy(
            DB::raw('YEAR(sc.approved_time)'),
            DB::raw('MONTH(sc.approved_time)'), 'f.created_by', 'f.department_id', 'c.province_id');

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'c.province_id', 'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
                DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary'),
                DB::raw('YEAR(sc.approved_time) AS year'),
                DB::raw('MONTH(sc.approved_time) AS month'),
            ])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            })
            ->join('customers as c', 'f.id', '=', 'c.id');

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy(
            DB::raw('YEAR(sc.approved_time)'),
            DB::raw('MONTH(sc.approved_time)'), 'f.created_by', 'f.department_id', 'c.province_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('year', 'month', 'created_by', 'department_id', 'province_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['year', 'month', 'created_by', 'department_id', 'province_id']);

        return $query->get();
    }

    public static function addCommisionSaleSettlementMonthProvinceDepartmentEmployee($commissionSaleSettlementDepartment, $emplementSaleDepartmentCollect) {
        foreach ($emplementSaleDepartmentCollect as $d) {
            $commissionSaleSettlement = $commissionSaleSettlementDepartment
                ->where('province_id', $d['province_id'])
                ->where('year', $d['year'])
                ->where('month', $d['month'])
                ->where('department_id', $d['department_id'])
                ->where('created_by', $d['created_by'])
                ->first();

            if($commissionSaleSettlement) {
                $d['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary);
                $d['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
            } else {
                $d['e_settlement_contract_ary'] = [];
                $d['e_commission_sale_settlement'] = 0;
            }
        }

        return $emplementSaleDepartmentCollect;
    }

    // doanh số tiêu chuẩn quyết toán theo khu vực
    public static function getCommissionSaleSettlementProvince($request, $department_ids = null, $employee_ids = null, $customer_ids = null) {
        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'c.province_id' ,'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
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
            })
            ->join('customers as c', 'f.id', '=', 'c.id');


        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementContractDetails = $settlementContractDetails->groupBy('c.province_id');

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'c.province_id', 'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            })
            ->join('customers as c', 'f.id', '=', 'c.id');

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy('c.province_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('province_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['province_id']);

        return $query->get();
    }

    public static function addCommisionSaleSettlementProvince($commissionSaleSettlementDepartment, $emplementSaleDepartmentCollect) {
        foreach ($emplementSaleDepartmentCollect as $d) {
            $commissionSaleSettlement = $commissionSaleSettlementDepartment
                ->where('province_id', $d['province_id'])->first();

            if($commissionSaleSettlement) {
                $d['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary);
                $d['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
            } else {
                $d['e_settlement_contract_ary'] = [];
                $d['e_commission_sale_settlement'] = 0;
            }
        }

        return $emplementSaleDepartmentCollect;
    }

    // doanh số tiêu chuẩn quyết toán theo khu vực và công ty
    public static function getCommissionSaleSettlementByCompanyProvince($request, $department_ids = null, $employee_ids = null, $customer_ids = null) {
        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'c.province_id' , 'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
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
            })
            ->join('customers as c', 'f.id', '=', 'c.id');


        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.company_id', 'c.province_id');

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'c.province_id', 'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            })
            ->join('customers as c', 'f.id', '=', 'c.id');

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy('f.company_id', 'c.province_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('company_id', 'province_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['company_id', 'province_id']);

        return $query->get();
    }

    public static function addCommisionSaleSettlementCompanyProvince($commissionSaleSettlementDepartment, $emplementSaleDepartmentCollect) {
        foreach ($emplementSaleDepartmentCollect as $d) {
            $commissionSaleSettlement = $commissionSaleSettlementDepartment
                ->where('province_id', $d['province_id'])
                ->where('company_id', $d['company_id'])
                ->first();

            if($commissionSaleSettlement) {
                $d['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary);
                $d['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
            } else {
                $d['e_settlement_contract_ary'] = [];
                $d['e_commission_sale_settlement'] = 0;
            }
        }

        return $emplementSaleDepartmentCollect;
    }

    // doanh số tiêu chuẩn quyết toán theo khu vực và phòng ban, công ty
    public static function getCommissionSaleSettlementByDepartmentProvince($request, $department_ids = null, $employee_ids = null, $customer_ids = null) {
        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'c.province_id' , 'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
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
            })
            ->join('customers as c', 'f.id', '=', 'c.id');


        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.department_id','f.company_id', 'c.province_id');

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'c.province_id', 'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            })
            ->join('customers as c', 'f.id', '=', 'c.id');

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy('f.department_id','f.company_id', 'c.province_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('department_id','company_id', 'province_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['department_id','company_id', 'province_id']);

        return $query->get();
    }

    public static function addCommisionSaleSettlementDepartmentProvince($commissionSaleSettlementDepartment, $emplementSaleDepartmentCollect) {
        foreach ($emplementSaleDepartmentCollect as $d) {
            $commissionSaleSettlement = $commissionSaleSettlementDepartment
                ->where('province_id', $d['province_id'])
                ->where('company_id', $d['company_id'])
                ->where('department_id', $d['department_id'])
                ->first();

            if($commissionSaleSettlement) {
                $d['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary);
                $d['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
            } else {
                $d['e_settlement_contract_ary'] = [];
                $d['e_commission_sale_settlement'] = 0;
            }
        }

        return $emplementSaleDepartmentCollect;
    }

    // doanh số tiêu chuẩn quyết toán theo khu vực và nhân viên, phòng ban, công ty
    public static function getCommissionSaleSettlementByEmployeeProvince($request, $department_ids = null, $employee_ids = null, $customer_ids = null) {
        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'c.province_id' , 'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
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
            })
            ->join('customers as c', 'f.id', '=', 'c.id');


        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.created_by','f.department_id','f.company_id', 'c.province_id');

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'c.province_id', 'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            })
            ->join('customers as c', 'f.id', '=', 'c.id');

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy('f.created_by', 'f.department_id','f.company_id', 'c.province_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('created_by','department_id','company_id', 'province_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['created_by','department_id','company_id', 'province_id']);

        return $query->get();
    }

    public static function addCommisionSaleSettlementEmployeeProvince($commissionSaleSettlementDepartment, $emplementSaleDepartmentCollect) {
        foreach ($emplementSaleDepartmentCollect as $d) {
            $commissionSaleSettlement = $commissionSaleSettlementDepartment
                ->where('province_id', $d['province_id'])
                ->where('company_id', $d['company_id'])
                ->where('department_id', $d['department_id'])
                ->where('created_by', $d['created_by'])
                ->first();

            if($commissionSaleSettlement) {
                $d['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary);
                $d['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
            } else {
                $d['e_settlement_contract_ary'] = [];
                $d['e_commission_sale_settlement'] = 0;
            }
        }

        return $emplementSaleDepartmentCollect;
    }
    // doanh số tiêu chuẩn quyết toán công ty
    public static function getCommissionSaleSettlementCompany($request, $department_ids = null, $employee_ids = null, $customer_ids = null) {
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


        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.company_id');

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

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy('f.company_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('company_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['company_id']);

        return $query->get();
    }

    public static function addCommisionSaleSettlementCompany($commissionSaleSettlementDepartment, $emplementSaleDepartmentCollect) {
        foreach ($emplementSaleDepartmentCollect as $d) {
            $commissionSaleSettlement = $commissionSaleSettlementDepartment
                ->where('company_id', $d['company_id'])->first();

            if($commissionSaleSettlement) {
                $d['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary);
                $d['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
            } else {
                $d['e_settlement_contract_ary'] = [];
                $d['e_commission_sale_settlement'] = 0;
            }
        }

        return $emplementSaleDepartmentCollect;
    }


    // doanh số tiêu chuẩn quyết toán phòng ban
    public static function getCommissionSaleSettlementDepartment($request, $department_ids = null, $employee_ids = null, $customer_ids = null) {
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

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $department_ids, $employee_ids, $customer_ids);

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

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy('f.department_id', 'f.company_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('department_id', 'company_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['department_id', 'company_id']);

        return $query->get();
    }

    // doanh số tiêu chuẩn quyết toán phòng ban lọc theo nhóm khách
    public static function getCommissionSaleSettlementDepartmentByGroupCustomer($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2) {
        $contractableIds = array_unique($accountDetailsFirmContractV2->pluck('contractable_id')->toArray());
        $contractableIdsList = implode(',', $contractableIds);

        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.department_id', 'f.company_id', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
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
            })
            ->joinSub(function ($q) use ($request) {
                $q->select('c.id', 'cg.name', 'cg.id as customer_group_id')
                    ->from('customers as c')
                    ->join('customer_has_groups as chg', 'c.id', 'chg.customer_id')
                    ->join('customer_groups as cg', 'chg.customer_group_id', '=', 'cg.id')
                    ->whereIn('chg.customer_group_id', $request->customer_group_id);
            }, 'cus', 'cus.id', '=', 'f.customer_id')
        ;

        if (!empty($contractableIdsList)) {
            $settlementContractDetails->whereRaw("f.id IN ($contractableIdsList)");
        }else {
            $settlementContractDetails->whereNull('f.id');
        }

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.department_id', 'f.company_id');

        $contractableIds = array_unique($accountDetailsWrContractV2->pluck('contractable_id')->toArray());
        $contractableIdsList = implode(',', $contractableIds);

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.department_id', 'f.company_id', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            }) ->joinSub(function ($q) use ($request) {
                $q->select('c.id', 'cg.name', 'cg.id as customer_group_id')
                    ->from('customers as c')
                    ->join('customer_has_groups as chg', 'c.id', 'chg.customer_id')
                    ->join('customer_groups as cg', 'chg.customer_group_id', '=', 'cg.id')
                    ->whereIn('chg.customer_group_id', $request->customer_group_id);
            }, 'cus', 'cus.id', '=', 'f.customer_id')
          ;

        if (!empty($contractableIdsList)) {
            $settlementWrContractDetails->whereRaw("f.id IN ($contractableIdsList)");
        }else {
            $settlementWrContractDetails->whereNull('f.id');
        }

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
                ->where('department_id', $d['department_id'])->first();
            if($commissionSaleSettlement) {
                $d['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary, true);
                $d['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
            } else {
                $d['e_settlement_contract_ary'] = [];
                $d['e_commission_sale_settlement'] = 0;
            }
        }
        return $emplementSaleDepartmentCollect;
    }

    // doanh số tiêu chuẩn quyết toán nhan vien
    public static function getCommissionSaleSettlementEmployee($request, $department_ids = null, $employee_ids = null, $customer_ids = null) {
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

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $department_ids, $employee_ids, $customer_ids);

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

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy('f.created_by', 'f.department_id', 'f.company_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('created_by', 'department_id', 'company_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['created_by', 'department_id', 'company_id']);

        return $query->get();
    }

    // doanh số tiêu chuẩn quyết toán nhan vien lọc theo khách hàng
    public static function getCommissionSaleSettlementEmployeeByGroupCustomer($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2) {
        $contractableIds = array_unique($accountDetailsFirmContractV2->pluck('contractable_id')->toArray());
        $contractableIdsList = implode(',', $contractableIds);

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
            })->joinSub(function ($q) use ($request) {
                $q->select('c.id', 'cg.name', 'cg.id as customer_group_id')
                    ->from('customers as c')
                    ->join('customer_has_groups as chg', 'c.id', 'chg.customer_id')
                    ->join('customer_groups as cg', 'chg.customer_group_id', '=', 'cg.id')
                    ->whereIn('chg.customer_group_id', $request->customer_group_id);
            }, 'cus', 'cus.id', '=', 'f.customer_id')
         ;

        if (!empty($contractableIdsList)) {
            $settlementContractDetails->whereRaw("f.id IN ($contractableIdsList)");
        }else {
            $settlementContractDetails->whereNull('f.id');
        }

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.created_by', 'f.department_id', 'f.company_id');

        $contractableIds = array_unique($accountDetailsWrContractV2->pluck('contractable_id')->toArray());
        $contractableIdsList = implode(',', $contractableIds);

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
            })->joinSub(function ($q) use ($request) {
                $q->select('c.id', 'cg.name', 'cg.id as customer_group_id')
                    ->from('customers as c')
                    ->join('customer_has_groups as chg', 'c.id', 'chg.customer_id')
                    ->join('customer_groups as cg', 'chg.customer_group_id', '=', 'cg.id')
                    ->whereIn('chg.customer_group_id', $request->customer_group_id);
            }, 'cus', 'cus.id', '=', 'f.customer_id')
        ;

        if (!empty($contractableIdsList)) {
            $settlementWrContractDetails->whereRaw("f.id IN ($contractableIdsList)");
        }else {
            $settlementWrContractDetails->whereNull('f.id');
        }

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
                ->where('department_id', $e['department_id'])
                ->where('created_by', $e['created_by'])
                ->first();

            if($commissionSaleSettlement) {
                $e['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary);
                $e['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
            } else {
                $e['e_settlement_contract_ary'] = [];
                $e['e_commission_sale_settlement'] = 0;
            }
        }

        return $emplementSaleEmployeeCollect;
    }

    // doanh số tiêu chuẩn quyết toán nhan vien va khach hang
    public static function getCommissionSaleSettlementByEmployeeCustomer($request, $department_ids = null, $employee_ids = null, $customer_ids = null) {
        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.created_by', 'f.customer_id', 'f.department_id', 'f.company_id', 'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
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


        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.created_by', 'f.customer_id', 'f.department_id', 'f.company_id');

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.created_by', 'f.customer_id', 'f.department_id', 'f.company_id', 'sc.approved_time', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            });

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy('f.created_by', 'f.customer_id', 'f.department_id', 'f.company_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('created_by', 'customer_id', 'department_id', 'company_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['created_by', 'customer_id', 'department_id', 'company_id']);

        return $query->get();
    }

    public static function addCommisionSaleSettlementEmployeeCustomer($commissionSaleSettlementEmployee, $emplementSaleEmployeeCollect) {
        foreach ($emplementSaleEmployeeCollect as $e) {
            $commissionSaleSettlement = $commissionSaleSettlementEmployee
                ->where('department_id', $e['department_id'])
                ->where('created_by', $e['created_by'])
                ->where('customer_id', $e['customer_id'])
                ->first();

            if($commissionSaleSettlement) {
                $e['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary);
                $e['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
            } else {
                $e['e_settlement_contract_ary'] = [];
                $e['e_commission_sale_settlement'] = 0;
            }
        }

        return $emplementSaleEmployeeCollect;
    }

    // doanh số tiêu chuẩn quyết toán nhân viên và nhóm khách hàng
    public static function getCommissionSaleSettlementGroupEmployeeCustomer($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2) {
        $contractableIds = array_unique($accountDetailsFirmContractV2->pluck('contractable_id')->toArray());
        $contractableIdsList = implode(',', $contractableIds);

        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.approved_time',
                'cus.customer_group_id',
                DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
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
            })
            ->joinSub(function ($q) use ($request) {
                $q->select('c.id', 'cg.name', 'cg.id as customer_group_id')
                    ->from('customers as c')
                    ->join('customer_has_groups as chg', 'c.id', 'chg.customer_id')
                    ->join('customer_groups as cg', 'chg.customer_group_id', '=', 'cg.id')
                    ->whereIn('chg.customer_group_id', $request->customer_group_id);
            }, 'cus', 'cus.id', '=', 'f.customer_id')
         ;

        if (!empty($contractableIdsList)) {
            $settlementContractDetails->whereRaw("f.id IN ($contractableIdsList)");
        }else {
            $settlementContractDetails->whereNull('f.id');
        }

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails);
        $settlementContractDetails = $settlementContractDetails->groupBy('f.created_by', 'f.department_id', 'cus.customer_group_id');

        $contractableIds = array_unique($accountDetailsWrContractV2->pluck('contractable_id')->toArray());
        $contractableIdsList = implode(',', $contractableIds);
        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.approved_time',
                'cus.customer_group_id',
                DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
                DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            })
            ->joinSub(function ($q) use ($request) {
                $q->select('c.id', 'cg.name', 'cg.id as customer_group_id')
                    ->from('customers as c')
                    ->join('customer_has_groups as chg', 'c.id', 'chg.customer_id')
                    ->join('customer_groups as cg', 'chg.customer_group_id', '=', 'cg.id')
                    ->whereIn('chg.customer_group_id', $request->customer_group_id);

            }, 'cus', 'cus.id', '=', 'f.customer_id')
         ;

        if (!empty($contractableIdsList)) {
            $settlementWrContractDetails->whereRaw("f.id IN ($contractableIdsList)");
        }else {
            $settlementWrContractDetails->whereNull('f.id');
        }

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy('f.created_by', 'f.department_id', 'cus.customer_group_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('created_by', 'department_id', 'customer_group_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['created_by', 'department_id', 'customer_group_id']);

        return $query->get();
    }

    public static function addCommisionSaleSettlementGroupEmployeeCustomer($commissionSaleSettlementEmployee, $emplementSaleEmployeeCollect) {
        foreach ($emplementSaleEmployeeCollect as $e) {
            $commissionSaleSettlement = $commissionSaleSettlementEmployee
                ->where('customer_group_id', $e['customer_group_id'])
                ->where('department_id', $e['department_id'])
                ->where('created_by', $e['created_by'])
                ->first();

            if($commissionSaleSettlement) {
                $e['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary);
                $e['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
            } else {
                $e['e_settlement_contract_ary'] = [];
                $e['e_commission_sale_settlement'] = 0;
            }
        }

        return $emplementSaleEmployeeCollect;
    }

    // doanh số tiêu chuẩn quyết toán nhóm khách hàng
    public static function getCommissionSaleSettlementGroupCustomer($request, $department_ids = null, $employee_ids = null, $customer_ids = null) {
        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.approved_time',
                'f.customer_id',
                'cus.customer_group_id',
                DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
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
            })
            ->joinSub(function ($q) use ($request) {
                $q->select('c.id', 'cg.name', 'cg.id as customer_group_id')
                    ->from('customers as c')
                    ->join('customer_has_groups as chg', 'c.id', 'chg.customer_id')
                    ->join('customer_groups as cg', 'chg.customer_group_id', '=', 'cg.id')
                    ->whereIn('chg.customer_group_id', $request->customer_group_id);

            }, 'cus', 'cus.id', '=', 'f.customer_id')
            ->joinSub(function ($q) use ($request){
                $q->select(['acc.contractable_id'])
                    ->from('account_details as acc')
                    ->where('acc.contractable_type', FirmContract::class)
                    ->whereNotIn('acc.invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
                    ->groupBy('acc.contractable_id');

                if (isset($request->year)) {
                    $q->havingRaw("YEAR(MIN(invoiceable_date_accounting)) = $request->year");
                }

                if (isset($request->from_month)) {
                    $q->havingRaw("MONTH(MIN(invoiceable_date_accounting)) >= $request->from_month");
                }

                if (isset($request->to_month)) {
                    $q->havingRaw("MONTH(MIN(invoiceable_date_accounting)) <= $request->to_month");
                }

            }, 'acc', function ($join) {
                $join->on('acc.contractable_id', '=', 'f.id');
            });

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementContractDetails = $settlementContractDetails->groupBy('cus.customer_group_id');

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.approved_time',
                'f.customer_id',
                'cus.customer_group_id',
                DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
                DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            })
            ->joinSub(function ($q) {
                $q->select('c.id', 'cg.name', 'cg.id as customer_group_id')
                    ->from('customers as c')
                    ->join('customer_has_groups as chg', 'c.id', 'chg.customer_id')
                    ->join('customer_groups as cg', 'chg.customer_group_id', '=', 'cg.id');
            }, 'cus', 'cus.id', '=', 'f.customer_id')
            ->joinSub(function ($q) use ($request){
                $q->select(['acc.contractable_id'])
                    ->from('account_details as acc')
                    ->where('acc.contractable_type', FirmContract::class)
                    ->whereNotIn('acc.invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
                    ->groupBy('acc.contractable_id');

                if (isset($request->year)) {
                    $q->havingRaw("YEAR(MIN(invoiceable_date_accounting)) = $request->year");
                }

                if (isset($request->from_month)) {
                    $q->havingRaw("MONTH(MIN(invoiceable_date_accounting)) >= $request->from_month");
                }

                if (isset($request->to_month)) {
                    $q->havingRaw("MONTH(MIN(invoiceable_date_accounting)) <= $request->to_month");
                }

            }, 'acc', function ($join) {
                $join->on('acc.contractable_id', '=', 'f.id');
            });

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy('cus.customer_group_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('customer_group_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['customer_group_id']);

        return $query->get();
    }

    public static function addCommisionSaleSettlementGroupCustomer($commissionSaleSettlementEmployee, $emplementSaleEmployeeCollect) {
        foreach ($emplementSaleEmployeeCollect as $e) {
            $commissionSaleSettlement = $commissionSaleSettlementEmployee
                ->where('customer_group_id', $e['customer_group_id'])
                ->first();

            if($commissionSaleSettlement) {
                $e['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary);
                $e['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
            } else {
                $e['e_settlement_contract_ary'] = [];
                $e['e_commission_sale_settlement'] = 0;
            }
        }

        return $emplementSaleEmployeeCollect;
    }

    // doanh số tiêu chuẩn quyết toán nhân viên và khách hàng và nhom khach hang
    public static function getCommissionSaleSettlementEmployeeCustomer($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2) {
        $contractableIds = array_unique($accountDetailsFirmContractV2->pluck('contractable_id')->toArray());
        $contractableIdsList = implode(',', $contractableIds);

        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.approved_time',
                'cus.customer_group_id', 'f.customer_id',
                DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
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
            })
            ->joinSub(function ($q) use ($request) {
                $q->select('c.id', 'cg.name', 'cg.id as customer_group_id')
                    ->from('customers as c')
                    ->join('customer_has_groups as chg', 'c.id', 'chg.customer_id')
                    ->join('customer_groups as cg', 'chg.customer_group_id', '=', 'cg.id')
                    ->whereIn('chg.customer_group_id', $request->customer_group_id);

            }, 'cus', 'cus.id', '=', 'f.customer_id')
           ;

        if (!empty($contractableIdsList)) {
            $settlementContractDetails->whereRaw("f.id IN ($contractableIdsList)");
        }else {
            $settlementContractDetails->whereNull('f.id');
        }

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails);
        $settlementContractDetails = $settlementContractDetails->groupBy('f.created_by', 'f.department_id', 'cus.customer_group_id', 'f.customer_id');

        $contractableIds = array_unique($accountDetailsWrContractV2->pluck('contractable_id')->toArray());
        $contractableIdsList = implode(',', $contractableIds);

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.approved_time',
                'cus.customer_group_id', 'f.customer_id',
                DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
                DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            })
            ->joinSub(function ($q) use ($request) {
                $q->select('c.id', 'cg.name', 'cg.id as customer_group_id')
                    ->from('customers as c')
                    ->join('customer_has_groups as chg', 'c.id', 'chg.customer_id')
                    ->join('customer_groups as cg', 'chg.customer_group_id', '=', 'cg.id')
                    ->whereIn('chg.customer_group_id', $request->customer_group_id);

            }, 'cus', 'cus.id', '=', 'f.customer_id')
         ;

        if (!empty($contractableIdsList)) {
            $settlementWrContractDetails->whereRaw("f.id IN ($contractableIdsList)");
        }else {
            $settlementWrContractDetails->whereNull('f.id');
        }


        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy('f.created_by', 'f.department_id', 'cus.customer_group_id', 'f.customer_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('created_by', 'department_id', 'customer_group_id', 'customer_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['created_by', 'department_id', 'customer_group_id', 'customer_id']);

        return $query->get();
    }

    public static function addCommisionSaleSettlementEmmployeeCustomer($commissionSaleSettlementEmployee, $emplementSaleEmployeeCollect) {
        foreach ($emplementSaleEmployeeCollect as $e) {
            $commissionSaleSettlement = $commissionSaleSettlementEmployee
                ->where('customer_group_id', $e['customer_group_id'])
                ->where('department_id', $e['department_id'])
                ->where('customer_id', $e['customer_id'])
                ->where('created_by', $e['created_by'])
                ->first();

            if($commissionSaleSettlement) {
                $e['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary);
                $e['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
            } else {
                $e['e_settlement_contract_ary'] = [];
                $e['e_commission_sale_settlement'] = 0;
            }
        }

        return $emplementSaleEmployeeCollect;
    }

    // doanh số tiêu chuẩn quyết toán theo khách và nhóm khách
    public static function getCommissionSaleSettlementCustomer($request, $department_ids = null, $employee_ids = null, $customer_ids = null) {
        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.approved_time',
                'cus.customer_group_id', 'f.customer_id',
                DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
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
            })
            ->joinSub(function ($q) {
                $q->select('c.id', 'cg.name', 'cg.id as customer_group_id')
                    ->from('customers as c')
                    ->join('customer_has_groups as chg', 'c.id', 'chg.customer_id')
                    ->join('customer_groups as cg', 'chg.customer_group_id', '=', 'cg.id');
            }, 'cus', 'cus.id', '=', 'f.customer_id')
            ->joinSub(function ($q) use ($request){
                $q->select(['acc.contractable_id'])
                    ->from('account_details as acc')
                    ->where('acc.contractable_type', FirmContract::class)
                    ->whereNotIn('acc.invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
                    ->groupBy('acc.contractable_id');

                if (isset($request->year)) {
                    $q->havingRaw("YEAR(MIN(invoiceable_date_accounting)) = $request->year");
                }

                if (isset($request->from_month)) {
                    $q->havingRaw("MONTH(MIN(invoiceable_date_accounting)) >= $request->from_month");
                }

                if (isset($request->to_month)) {
                    $q->havingRaw("MONTH(MIN(invoiceable_date_accounting)) <= $request->to_month");
                }

            }, 'acc', function ($join) {
                $join->on('acc.contractable_id', '=', 'f.id');
            });


        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.customer_id', 'cus.customer_group_id');

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.approved_time',
                'cus.customer_group_id', 'f.customer_id',
                DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
                DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            })
            ->joinSub(function ($q) {
                $q->select('c.id', 'cg.name', 'cg.id as customer_group_id')
                    ->from('customers as c')
                    ->join('customer_has_groups as chg', 'c.id', 'chg.customer_id')
                    ->join('customer_groups as cg', 'chg.customer_group_id', '=', 'cg.id');
            }, 'cus', 'cus.id', '=', 'f.customer_id')
            ->joinSub(function ($q) use ($request){
                $q->select(['acc.contractable_id'])
                    ->from('account_details as acc')
                    ->where('acc.contractable_type', FirmContract::class)
                    ->whereNotIn('acc.invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
                    ->groupBy('acc.contractable_id');

                if (isset($request->year)) {
                    $q->havingRaw("YEAR(MIN(invoiceable_date_accounting)) = $request->year");
                }

                if (isset($request->from_month)) {
                    $q->havingRaw("MONTH(MIN(invoiceable_date_accounting)) >= $request->from_month");
                }

                if (isset($request->to_month)) {
                    $q->havingRaw("MONTH(MIN(invoiceable_date_accounting)) <= $request->to_month");
                }

            }, 'acc', function ($join) {
                $join->on('acc.contractable_id', '=', 'f.id');
            });



        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy('f.customer_id', 'cus.customer_group_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('customer_group_id', 'customer_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['customer_id', 'customer_group_id']);

        return $query->get();
    }

    public static function addCommisionSaleSettlementCustomer($commissionSaleSettlementEmployee, $emplementSaleEmployeeCollect) {
        foreach ($emplementSaleEmployeeCollect as $e) {
            $commissionSaleSettlement = $commissionSaleSettlementEmployee
                ->where('customer_group_id', $e['customer_group_id'])
                ->where('customer_id', $e['customer_id'])
                ->first();

            if($commissionSaleSettlement) {
                $e['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary);
                $e['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
            } else {
                $e['e_settlement_contract_ary'] = [];
                $e['e_commission_sale_settlement'] = 0;
            }
        }

        return $emplementSaleEmployeeCollect;
    }

    // doanh số tiêu chuẩn quyết toán theo phòng ban, khách hàng và nhóm khách
    public static function getCommissionSaleSettlementDepartmentGroupCustomer($request, $department_ids = null, $employee_ids = null, $customer_ids = null) {
        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.approved_time',
                'cus.customer_group_id', 'f.customer_id',
                DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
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
            })
            ->joinSub(function ($q) {
                $q->select('c.id', 'cg.name', 'cg.id as customer_group_id')
                    ->from('customers as c')
                    ->join('customer_has_groups as chg', 'c.id', 'chg.customer_id')
                    ->join('customer_groups as cg', 'chg.customer_group_id', '=', 'cg.id');
            }, 'cus', 'cus.id', '=', 'f.customer_id')
            ->joinSub(function ($q) use ($request){
                $q->select(['acc.contractable_id'])
                    ->from('account_details as acc')
                    ->where('acc.contractable_type', FirmContract::class)
                    ->whereNotIn('acc.invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
                    ->groupBy('acc.contractable_id');

                if (isset($request->year)) {
                    $q->havingRaw("YEAR(MIN(invoiceable_date_accounting)) = $request->year");
                }

                if (isset($request->from_month)) {
                    $q->havingRaw("MONTH(MIN(invoiceable_date_accounting)) >= $request->from_month");
                }

                if (isset($request->to_month)) {
                    $q->havingRaw("MONTH(MIN(invoiceable_date_accounting)) <= $request->to_month");
                }

            }, 'acc', function ($join) {
                $join->on('acc.contractable_id', '=', 'f.id');
            });


        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.department_id', 'f.customer_id', 'cus.customer_group_id');

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.approved_time',
                'cus.customer_group_id', 'f.customer_id',
                DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
                DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            })
            ->joinSub(function ($q) {
                $q->select('c.id', 'cg.name', 'cg.id as customer_group_id')
                    ->from('customers as c')
                    ->join('customer_has_groups as chg', 'c.id', 'chg.customer_id')
                    ->join('customer_groups as cg', 'chg.customer_group_id', '=', 'cg.id');
            }, 'cus', 'cus.id', '=', 'f.customer_id')
            ->joinSub(function ($q) use ($request){
                $q->select(['acc.contractable_id'])
                    ->from('account_details as acc')
                    ->where('acc.contractable_type', FirmContract::class)
                    ->whereNotIn('acc.invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
                    ->groupBy('acc.contractable_id');

                if (isset($request->year)) {
                    $q->havingRaw("YEAR(MIN(invoiceable_date_accounting)) = $request->year");
                }

                if (isset($request->from_month)) {
                    $q->havingRaw("MONTH(MIN(invoiceable_date_accounting)) >= $request->from_month");
                }

                if (isset($request->to_month)) {
                    $q->havingRaw("MONTH(MIN(invoiceable_date_accounting)) <= $request->to_month");
                }

            }, 'acc', function ($join) {
                $join->on('acc.contractable_id', '=', 'f.id');
            });



        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy('f.department_id', 'f.customer_id', 'cus.customer_group_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('department_id', 'customer_group_id', 'customer_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['department_id', 'customer_id', 'customer_group_id']);

        return $query->get();
    }

    public static function addCommisionSaleSettlementDepartmentGroupCustomer($commissionSaleSettlementEmployee, $emplementSaleEmployeeCollect) {
        foreach ($emplementSaleEmployeeCollect as $e) {
            $commissionSaleSettlement = $commissionSaleSettlementEmployee
                ->where('customer_group_id', $e['customer_group_id'])
                ->where('customer_id', $e['customer_id'])
                ->where('department_id', $e['department_id'])
                ->first();

            if($commissionSaleSettlement) {
                $e['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary);
                $e['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
            }
        }

        return $emplementSaleEmployeeCollect;
    }

    // doanh số tiêu chuẩn quyết toán theo phòng ban và nhóm khách
    public static function getCommissionSaleSettlementByDepartmentGroupCustomer($request, $department_ids = null, $employee_ids = null, $customer_ids = null) {
        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.approved_time',
                'cus.customer_group_id', 'f.customer_id',
                DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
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
            })
            ->joinSub(function ($q) use ($request) {
                $q->select('c.id', 'cg.name', 'cg.id as customer_group_id')
                    ->from('customers as c')
                    ->join('customer_has_groups as chg', 'c.id', 'chg.customer_id')
                    ->join('customer_groups as cg', 'chg.customer_group_id', '=', 'cg.id')
                    ->whereIn('chg.customer_group_id', $request->customer_group_id);

            }, 'cus', 'cus.id', '=', 'f.customer_id')
            ->joinSub(function ($q) use ($request){
                $q->select(['acc.contractable_id'])
                    ->from('account_details as acc')
                    ->where('acc.contractable_type', FirmContract::class)
                    ->whereNotIn('acc.invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
                    ->groupBy('acc.contractable_id');

                if (isset($request->year)) {
                    $q->havingRaw("YEAR(MIN(invoiceable_date_accounting)) = $request->year");
                }

                if (isset($request->from_month)) {
                    $q->havingRaw("MONTH(MIN(invoiceable_date_accounting)) >= $request->from_month");
                }

                if (isset($request->to_month)) {
                    $q->havingRaw("MONTH(MIN(invoiceable_date_accounting)) <= $request->to_month");
                }

            }, 'acc', function ($join) {
                $join->on('acc.contractable_id', '=', 'f.id');
            });


        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.department_id', 'cus.customer_group_id');

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.approved_time',
                'cus.customer_group_id', 'f.customer_id',
                DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
                DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            })
            ->joinSub(function ($q) {
                $q->select('c.id', 'cg.name', 'cg.id as customer_group_id')
                    ->from('customers as c')
                    ->join('customer_has_groups as chg', 'c.id', 'chg.customer_id')
                    ->join('customer_groups as cg', 'chg.customer_group_id', '=', 'cg.id');
            }, 'cus', 'cus.id', '=', 'f.customer_id')
            ->joinSub(function ($q) use ($request){
                $q->select(['acc.contractable_id'])
                    ->from('account_details as acc')
                    ->where('acc.contractable_type', FirmContract::class)
                    ->whereNotIn('acc.invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
                    ->groupBy('acc.contractable_id');

                if (isset($request->year)) {
                    $q->havingRaw("YEAR(MIN(invoiceable_date_accounting)) = $request->year");
                }

                if (isset($request->from_month)) {
                    $q->havingRaw("MONTH(MIN(invoiceable_date_accounting)) >= $request->from_month");
                }

                if (isset($request->to_month)) {
                    $q->havingRaw("MONTH(MIN(invoiceable_date_accounting)) <= $request->to_month");
                }

            }, 'acc', function ($join) {
                $join->on('acc.contractable_id', '=', 'f.id');
            });



        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy('f.department_id', 'cus.customer_group_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('department_id', 'customer_group_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['department_id', 'customer_group_id']);

        return $query->get();
    }

    public static function addCommisionSaleSettlementByDepartmentGroupCustomer($commissionSaleSettlementEmployee, $emplementSaleEmployeeCollect) {
        foreach ($emplementSaleEmployeeCollect as $e) {
            $commissionSaleSettlement = $commissionSaleSettlementEmployee
                ->where('customer_group_id', $e['customer_group_id'])
                ->where('department_id', $e['department_id'])
                ->first();

            if($commissionSaleSettlement) {
                $e['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary);
                $e['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
            }else {
                $e['e_settlement_contract_ary'] = [];
                $e['e_commission_sale_settlement'] = 0;
            }
        }

        return $emplementSaleEmployeeCollect;
    }

    // doanh số tiêu chuẩn quyết toán theo nhân viên, khách hàng và nhóm khách
    public static function getCommissionSaleSettlementEmployeeGroupCustomer($request,  $department_ids = null, $employee_ids = null, $customer_ids = null) {
        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.approved_time',
                'cus.customer_group_id', 'f.customer_id',
                DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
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
            })
            ->joinSub(function ($q) use ($request) {
                $q->select('c.id', 'cg.name', 'cg.id as customer_group_id')
                    ->from('customers as c')
                    ->join('customer_has_groups as chg', 'c.id', 'chg.customer_id')
                    ->join('customer_groups as cg', 'chg.customer_group_id', '=', 'cg.id')
                    ->whereIn('chg.customer_group_id', $request->customer_group_id);

            }, 'cus', 'cus.id', '=', 'f.customer_id')
            ->joinSub(function ($q) use ($request){
                $q->select(['acc.contractable_id'])
                    ->from('account_details as acc')
                    ->where('acc.contractable_type', FirmContract::class)
                    ->whereNotIn('acc.invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
                    ->groupBy('acc.contractable_id');

                if (isset($request->year)) {
                    $q->havingRaw("YEAR(MIN(invoiceable_date_accounting)) = $request->year");
                }

                if (isset($request->from_month)) {
                    $q->havingRaw("MONTH(MIN(invoiceable_date_accounting)) >= $request->from_month");
                }

                if (isset($request->to_month)) {
                    $q->havingRaw("MONTH(MIN(invoiceable_date_accounting)) <= $request->to_month");
                }

            }, 'acc', function ($join) {
                $join->on('acc.contractable_id', '=', 'f.id');
            });


        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.created_by', 'f.customer_id', 'f.department_id', 'cus.customer_group_id');

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.approved_time',
                'cus.customer_group_id', 'f.customer_id',
                DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
                DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            })
            ->joinSub(function ($q) {
                $q->select('c.id', 'cg.name', 'cg.id as customer_group_id')
                    ->from('customers as c')
                    ->join('customer_has_groups as chg', 'c.id', 'chg.customer_id')
                    ->join('customer_groups as cg', 'chg.customer_group_id', '=', 'cg.id');
            }, 'cus', 'cus.id', '=', 'f.customer_id')
            ->joinSub(function ($q) use ($request){
                $q->select(['acc.contractable_id'])
                    ->from('account_details as acc')
                    ->where('acc.contractable_type', FirmContract::class)
                    ->whereNotIn('acc.invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
                    ->groupBy('acc.contractable_id');

                if (isset($request->year)) {
                    $q->havingRaw("YEAR(MIN(invoiceable_date_accounting)) = $request->year");
                }

                if (isset($request->from_month)) {
                    $q->havingRaw("MONTH(MIN(invoiceable_date_accounting)) >= $request->from_month");
                }

                if (isset($request->to_month)) {
                    $q->havingRaw("MONTH(MIN(invoiceable_date_accounting)) <= $request->to_month");
                }

            }, 'acc', function ($join) {
                $join->on('acc.contractable_id', '=', 'f.id');
            });


        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy('f.created_by', 'f.customer_id', 'f.department_id', 'cus.customer_group_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('created_by', 'department_id', 'customer_group_id', 'customer_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['created_by', 'customer_id', 'department_id', 'customer_group_id']);

        return $query->get();
    }

    public static function addCommisionSaleSettlementEmployeeGroupCustomer($commissionSaleSettlementEmployee, $emplementSaleEmployeeCollect) {
        foreach ($emplementSaleEmployeeCollect as $e) {
            $commissionSaleSettlement = $commissionSaleSettlementEmployee
                ->where('customer_group_id', $e['customer_group_id'])
                ->where('customer_id', $e['customer_id'])
                ->where('department_id', $e['department_id'])
                ->where('created_by', $e['created_by'])
                ->first();

            if($commissionSaleSettlement) {
                $e['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary);
                $e['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
            } else {
                $e['e_settlement_contract_ary'] = [];
                $e['e_commission_sale_settlement'] = 0;
            }
        }

        return $emplementSaleEmployeeCollect;
    }

    // doanh số tiêu chuẩn quyết toán theo nhân viên và nhóm khách
    public static function getCommissionSaleSettlementByEmployeeGroupCustomer($request, $department_ids = null, $employee_ids = null, $customer_ids = null) {
        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.approved_time',
                'cus.customer_group_id', 'f.customer_id',
                DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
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
            })
            ->joinSub(function ($q) use ($request) {
                $q->select('c.id', 'cg.name', 'cg.id as customer_group_id')
                    ->from('customers as c')
                    ->join('customer_has_groups as chg', 'c.id', 'chg.customer_id')
                    ->join('customer_groups as cg', 'chg.customer_group_id', '=', 'cg.id')

                    ->whereIn('chg.customer_group_id', $request->customer_group_id);
            }, 'cus', 'cus.id', '=', 'f.customer_id')

            ->joinSub(function ($q) use ($request){
                $q->select(['acc.contractable_id'])
                    ->from('account_details as acc')
                    ->where('acc.contractable_type', FirmContract::class)
                    ->whereNotIn('acc.invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
                    ->groupBy('acc.contractable_id');

                if (isset($request->year)) {
                    $q->havingRaw("YEAR(MIN(invoiceable_date_accounting)) = $request->year");
                }

                if (isset($request->from_month)) {
                    $q->havingRaw("MONTH(MIN(invoiceable_date_accounting)) >= $request->from_month");
                }

                if (isset($request->to_month)) {
                    $q->havingRaw("MONTH(MIN(invoiceable_date_accounting)) <= $request->to_month");
                }

            }, 'acc', function ($join) {
                $join->on('acc.contractable_id', '=', 'f.id');
            });

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.created_by', 'f.department_id', 'cus.customer_group_id');

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.approved_time',
                'cus.customer_group_id', 'f.customer_id',
                DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
                DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            })
            ->joinSub(function ($q) {
                $q->select('c.id', 'cg.name', 'cg.id as customer_group_id')
                    ->from('customers as c')
                    ->join('customer_has_groups as chg', 'c.id', 'chg.customer_id')
                    ->join('customer_groups as cg', 'chg.customer_group_id', '=', 'cg.id');
            }, 'cus', 'cus.id', '=', 'f.customer_id')
            ->joinSub(function ($q) use ($request){
                $q->select(['acc.contractable_id'])
                    ->from('account_details as acc')
                    ->where('acc.contractable_type', FirmContract::class)
                    ->whereNotIn('acc.invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, ClosingEntry::class])
                    ->groupBy('acc.contractable_id');

                if (isset($request->year)) {
                    $q->havingRaw("YEAR(MIN(invoiceable_date_accounting)) = $request->year");
                }

                if (isset($request->from_month)) {
                    $q->havingRaw("MONTH(MIN(invoiceable_date_accounting)) >= $request->from_month");
                }

                if (isset($request->to_month)) {
                    $q->havingRaw("MONTH(MIN(invoiceable_date_accounting)) <= $request->to_month");
                }

            }, 'acc', function ($join) {
                $join->on('acc.contractable_id', '=', 'f.id');
            });


        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy('f.created_by', 'f.department_id', 'cus.customer_group_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('created_by', 'department_id', 'customer_group_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['created_by', 'department_id', 'customer_group_id']);

        return $query->get();
    }

    public static function addCommisionSaleSettlementByEmployeeGroupCustomer($commissionSaleSettlementEmployee, $emplementSaleEmployeeCollect) {
        foreach ($emplementSaleEmployeeCollect as $e) {
            $commissionSaleSettlement = $commissionSaleSettlementEmployee
                ->where('customer_group_id', $e['customer_group_id'])
                ->where('department_id', $e['department_id'])
                ->where('created_by', $e['created_by'])
                ->first();

            if($commissionSaleSettlement) {
                $e['e_settlement_contract_ary'] = json_decode($commissionSaleSettlement->e_settlement_contract_ary);
                $e['e_commission_sale_settlement'] = $commissionSaleSettlement->total_commission_sale;
            } else {
                $e['e_settlement_contract_ary'] = [];
                $e['e_commission_sale_settlement'] = 0;
            }
        }

        return $emplementSaleEmployeeCollect;
    }

    public static function searchCommisionSaleSettlement($request, $query, $department_ids = null, $employee_ids = null, $customer_ids = null)
    {
//        if (isset($request->from_month)) {
//            $query->whereMonth('sc.approved_time', '>=', $request->from_month);
//        }
//        if (isset($request->to_month)) {
//            $query->whereMonth('sc.approved_time', '<=', $request->to_month);
//        }
//
//        if (isset($request->year)) {
//            $query->whereYear('sc.approved_time', $request->year);
//        }

//        $query ->where('f.status', FirmContract::CO_HIEU_LUC);

        if($department_ids) {
            $query->whereIn('f.department_id', $department_ids);
        }

        if($employee_ids) {
            $query->whereIn('f.created_by', $employee_ids);
        }

        if($customer_ids) {
            $query->whereIn('f.customer_id', $customer_ids);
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

//        if ($request->customer_group_id) {
//            $query->whereIn('cus.customer_group_id', $request->customer_group_id);
//        }

        return $query;
    }

}

