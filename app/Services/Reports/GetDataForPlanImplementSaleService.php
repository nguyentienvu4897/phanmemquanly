<?php

namespace App\Services\Reports;

use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceContractExtendProductService;
use App\Model\Customers\WrServiceContractExtendProductServiceItem;
use App\Model\Customers\WrServiceContractMerchandise;
use App\Model\Customers\WrServiceContractProduct;
use App\Model\Customers\WrServiceContractProductItem;
use App\Model\Customers\WrServiceContractProductService;
use App\Model\Sale\Firm\Contract\FirmContract;
use Illuminate\Support\Facades\DB;

class GetDataForPlanImplementSaleService
{
    public static function getAnnexDataForFirmContract($firm_contract_ids = []) {
        $addition_annex = DB::table('firm_contracts as fc')
            ->whereIn('type', [2])
            ->joinSub(function ($q) use ($firm_contract_ids) {
                $q->select(['fctp.firm_contract_id',
                    DB::raw('SUM(fctp.root_quantity * fctp.price) as revenue_contract'),
                    DB::raw('SUM(fctp.root_quantity * fctp.standard_price) as revenue_standard'),
                ])
                    ->from('firm_contract_tab_products as fctp');

                if(count($firm_contract_ids)) {
                    $q->whereRaw("firm_contract_id in (".implode(',',$firm_contract_ids).")");
                }

                $q->groupBy('fctp.firm_contract_id');

            }, 'fctp', function ($join) {
                $join->on('fc.id', '=', 'fctp.firm_contract_id');
            })
            ->join('firm_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
            ->leftJoinSub(function ($q) use ($firm_contract_ids){
                $q->select(['fcc.firm_contract_id',
                    DB::raw('SUM(fcc.price) as revenue_contract'),
                    DB::raw('SUM(fcc.standard_price) as revenue_standard')
                ])
                    ->from('firm_contract_costs as fcc')
                    ->where('fcc.revenue_calculation', 1);

                if(count($firm_contract_ids)) {
                    $q->whereRaw("firm_contract_id in (".implode(',',$firm_contract_ids).")");
                }

                $q->groupBy('fcc.firm_contract_id');
            }, 'fcc', function ($join) {
                $join->on('fc.id', '=', 'fcc.firm_contract_id');
            })->select([
                'parent_contract_id',
                DB::raw('SUM(fctp.revenue_contract +  COALESCE(fcc.revenue_contract, 0) + (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) - fs.redundancy_cost ) as revenue_contract'),
                DB::raw('SUM(fctp.revenue_standard +  COALESCE(fcc.revenue_standard, 0)  + (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) - fs.redundancy_cost ) as revenue_standard'),
            ])->groupBy('parent_contract_id');

        $annex = DB::table('firm_contracts as fc')
            ->whereIn('type', [3])
            ->joinSub(function ($q) use ($firm_contract_ids){
                $q->select(['fctp.firm_contract_id',
                    DB::raw('SUM(fctp.root_quantity * fctp.price) as revenue_contract'),
                    DB::raw('SUM(fctp.root_quantity * fctp.standard_price) as revenue_standard'),
                ])
                    ->from('firm_contract_tab_products as fctp');

                if(count($firm_contract_ids)) {
                    $q->whereRaw("firm_contract_id in (".implode(',',$firm_contract_ids).")");
                }

                $q->groupBy('fctp.firm_contract_id');
            }, 'fctp', function ($join) {
                $join->on('fc.id', '=', 'fctp.firm_contract_id');
            })
            ->join('firm_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
            ->leftJoinSub(function ($q) use ($firm_contract_ids){
                $q->select(['fcc.firm_contract_id',
                    DB::raw('SUM(fcc.price) as revenue_contract'),
                    DB::raw('SUM(fcc.standard_price) as revenue_standard')
                ])
                    ->from('firm_contract_costs as fcc');
                if(count($firm_contract_ids)) {
                    $q->whereRaw("firm_contract_id in (".implode(',',$firm_contract_ids).")");
                }

                $q->where('fcc.revenue_calculation', 1)
                    ->groupBy('fcc.firm_contract_id');
            }, 'fcc', function ($join) {
                $join->on('fc.id', '=', 'fcc.firm_contract_id');
            })->select([
                'parent_contract_id',
                DB::raw('SUM(fctp.revenue_contract +  COALESCE(fcc.revenue_contract, 0) + (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) - fs.redundancy_cost) as revenue_contract'),
                DB::raw('SUM(fctp.revenue_standard +  COALESCE(fcc.revenue_standard, 0) + (CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END) - fs.redundancy_cost) as revenue_standard'),
            ])->groupBy('parent_contract_id');

        return [$addition_annex, $annex];
    }
    public static function getAnnexDataForWrContract($queryRevenueContract) {

        $addition_annex =  DB::table('wr_service_contracts as fc')
            ->whereIn('type', [3])
            ->leftJoinSub($queryRevenueContract, 'd', function ($join) {
                $join->on('fc.id', '=', 'd.wr_contract_id');
            })
            ->join('wr_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
            ->select([
                'parent_id',
                DB::raw('SUM(d.revenue_contract) + SUM((CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END)) - SUM(fs.contingency_expense) as revenue_contract'),
                DB::raw('SUM(d.revenue_standard) + SUM((CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END)) - SUM(fs.contingency_expense) as revenue_standard'),

            ])->groupBy('parent_id');

        $annex = DB::table('wr_service_contracts as fc')
            ->whereIn('type', [4])
            ->leftJoinSub($queryRevenueContract, 'd', function ($join) {
                $join->on('fc.id', '=', 'd.wr_contract_id');
            })
            ->join('wr_support_accounting as fs', 'fc.id', '=', 'fs.contractable_id')
            ->select([
                'parent_id',
                DB::raw('SUM(d.revenue_contract) + SUM((CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END)) - SUM(fs.contingency_expense) as revenue_contract'),
                DB::raw('SUM(d.revenue_standard) + SUM((CASE WHEN fs.discount_rate_before_vat > 0 THEN 0 ELSE fs.discount_rate_before_vat END)) - SUM(fs.contingency_expense) as revenue_standard'),

            ])->groupBy('parent_id');

        return [$addition_annex, $annex];
    }
    public static function getRevenueContract($wr_contract_ids = []) {
        $wr_product_items = WrServiceContractProductItem::query()->from('wr_service_contract_product_items as wr_product_items')
            ->select([
                'wr_contract.id as wr_contract_id',
                'wr_product_items.product_id as object_id',
                DB::raw('(wr_product_items.quantity * (wr_product_items.sell_price - (wr_product_items.sell_price * wr_product_items.sale_percent / 100))) as revenue_contract'),
                DB::raw('(wr_product_items.quantity * wr_product_items.net_price) as revenue_net'),
                DB::raw('(wr_product_items.quantity * wr_product_items.standard_price) as revenue_standard'),
            ])
            ->leftJoin('wr_service_contracts as wr_contract', 'wr_contract.id', '=', 'wr_product_items.wr_service_contract_id')
            ->whereIn("wr_contract.id", $wr_contract_ids)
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
            ->whereIn("wr_contract.id", $wr_contract_ids)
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
            ->whereIn("wr_contract.id", $wr_contract_ids)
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
            ->whereIn("wr_contract.id", $wr_contract_ids)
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
            ->whereIn("wr_contract.id", $wr_contract_ids)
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
            ->whereIn("wr_contract.id", $wr_contract_ids)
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
    public static function getCommissionSaleSettlementMonthProvince($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions = []) {
        $contractableIds = array_unique($accountDetailsFirmContractV2);
        $settlementContractDetails = DB::table('firm_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'c.province_id' ,'sc.date_accounting', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
                DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary'),
                DB::raw('YEAR(sc.date_accounting) AS year'),
                DB::raw('MONTH(sc.date_accounting) AS month'),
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
        
        if ($contractableIds) {
            //$settlementContractDetails->whereIn("f.id", $contractableIds);
            $settlementContractDetails->join('temp_contract_ids as tci', 'f.id', '=', 'tci.id'); // Sử dụng bảng tạm

        } else {
            $settlementContractDetails->whereNull('f.id');
        }

        if ($request->province_ids) {
            $settlementContractDetails->whereIn("c.province_id", $request->province_ids);
        }

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $permissions);

        $settlementContractDetails = $settlementContractDetails->groupBy(
            DB::raw('YEAR(sc.date_accounting)'),
            DB::raw('MONTH(sc.date_accounting)'),
            'c.province_id');
        
        $contractableIds = array_unique($accountDetailsWrContractV2);
        $settlementWrContractDetails = DB::table('wr_service_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'c.province_id', 'sc.date_accounting', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
                DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary'),
                DB::raw('YEAR(sc.date_accounting) AS year'),
                DB::raw('MONTH(sc.date_accounting) AS month'),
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
        
        if ($contractableIds) {
            $settlementWrContractDetails->join('temp_wr_contract2_ids as tci', 'f.id', '=', 'tci.id'); // Sử dụng bảng tạm
            //$settlementWrContractDetails->whereIn("f.id", $contractableIds);
        }else {
            $settlementWrContractDetails->whereNull('f.id');
        }

        if ($request->province_ids) {
            $settlementWrContractDetails->whereIn("c.province_id", $request->province_ids);
        }

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $permissions);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy(
            DB::raw('YEAR(sc.date_accounting)'),
            DB::raw('MONTH(sc.date_accounting)'), 'c.province_id');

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
     public static function getCommissionSaleSettlementMonthProvinceCompany($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2) {
        $contractableIds = array_unique($accountDetailsFirmContractV2);
        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'c.province_id' ,'sc.date_accounting', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
                DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary'),
                DB::raw('YEAR(sc.date_accounting) AS year'),
                DB::raw('MONTH(sc.date_accounting) AS month'),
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

            if ($contractableIds) {
                //$settlementContractDetails->whereIn("f.id", $contractableIds);
                $settlementContractDetails->join('temp_contract_ids as tci', 'f.id', '=', 'tci.id'); // Sử dụng bảng tạm
    
            } else {
                $settlementContractDetails->whereNull('f.id');
            }
        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails);

        $settlementContractDetails = $settlementContractDetails->groupBy(
            DB::raw('YEAR(sc.date_accounting)'),
            DB::raw('MONTH(sc.date_accounting)'),
            'f.department_id', 'c.province_id');
        $contractableIds = array_unique($accountDetailsWrContractV2);
        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'c.province_id', 'sc.date_accounting', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
                DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary'),
                DB::raw('YEAR(sc.date_accounting) AS year'),
                DB::raw('MONTH(sc.date_accounting) AS month'),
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
        
        if ($contractableIds) {
            $settlementWrContractDetails->join('temp_wr_contract2_ids as tci', 'f.id', '=', 'tci.id'); // Sử dụng bảng tạm
            //$settlementWrContractDetails->whereIn("f.id", $contractableIds);
        }else {
            $settlementWrContractDetails->whereNull('f.id');
        }
        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy(
            DB::raw('YEAR(sc.date_accounting)'),
            DB::raw('MONTH(sc.date_accounting)'), 'f.department_id', 'c.province_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('company_id', 'year', 'month', 'department_id', 'province_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['year', 'month', 'department_id', 'province_id']);

        return $query->get();
    }

    // doanh số tiêu chuẩn quyết toán theo tháng, khu vực, phòng ban
    public static function getCommissionSaleSettlementMonthProvinceDepartment($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions = []) {
        $contractableIds = array_unique($accountDetailsFirmContractV2);
        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'c.province_id' ,'sc.date_accounting', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
                DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary'),
                DB::raw('YEAR(sc.date_accounting) AS year'),
                DB::raw('MONTH(sc.date_accounting) AS month'),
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
            if ($contractableIds) {
                //$settlementContractDetails->whereIn("f.id", $contractableIds);
                $settlementContractDetails->join('temp_contract_ids as tci', 'f.id', '=', 'tci.id'); // Sử dụng bảng tạm
    
            } else {
                $settlementContractDetails->whereNull('f.id');
            }

            if ($request->province_ids) {
                $settlementContractDetails->whereIn("c.province_id", $request->province_ids);
            }

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $permissions);

        $settlementContractDetails = $settlementContractDetails->groupBy(
            DB::raw('YEAR(sc.date_accounting)'),
            DB::raw('MONTH(sc.date_accounting)'),
            'f.department_id', 'c.province_id');

        $contractableIds = array_unique($accountDetailsWrContractV2);
        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'c.province_id', 'sc.date_accounting', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
                DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary'),
                DB::raw('YEAR(sc.date_accounting) AS year'),
                DB::raw('MONTH(sc.date_accounting) AS month'),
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
        if ($contractableIds) {
            $settlementWrContractDetails->join('temp_wr_contract2_ids as tci', 'f.id', '=', 'tci.id'); // Sử dụng bảng tạm
            //$settlementWrContractDetails->whereIn("f.id", $contractableIds);
        } else {
            $settlementWrContractDetails->whereNull('f.id');
        }

        if ($request->province_ids) {
            $settlementWrContractDetails->whereIn("c.province_id", $request->province_ids);
        }

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $permissions);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy(
            DB::raw('YEAR(sc.date_accounting)'),
            DB::raw('MONTH(sc.date_accounting)'), 'f.department_id', 'c.province_id');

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
    public static function getCommissionSaleSettlementMonthProvinceDepartmentEmployee($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions = []) {
        $contractableIds = array_unique($accountDetailsFirmContractV2);
        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'c.province_id' ,'sc.date_accounting', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
                DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary'),
                DB::raw('YEAR(sc.date_accounting) AS year'),
                DB::raw('MONTH(sc.date_accounting) AS month'),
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

            if ($contractableIds) {
                //$settlementContractDetails->whereIn("f.id", $contractableIds);
                $settlementContractDetails->join('temp_contract_ids as tci', 'f.id', '=', 'tci.id'); // Sử dụng bảng tạm
    
            } else {
                $settlementContractDetails->whereNull('f.id');
            }

            if ($request->province_ids) {
                $settlementContractDetails->whereIn("c.province_id", $request->province_ids);
            }

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $permissions);

        $settlementContractDetails = $settlementContractDetails->groupBy(
            DB::raw('YEAR(sc.date_accounting)'),
            DB::raw('MONTH(sc.date_accounting)'), 'f.created_by', 'f.department_id', 'c.province_id');
        
        $contractableIds = array_unique($accountDetailsWrContractV2);
        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'c.province_id', 'sc.date_accounting', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
                DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary'),
                DB::raw('YEAR(sc.date_accounting) AS year'),
                DB::raw('MONTH(sc.date_accounting) AS month'),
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

        if ($contractableIds) {
            $settlementWrContractDetails->join('temp_wr_contract2_ids as tci', 'f.id', '=', 'tci.id'); // Sử dụng bảng tạm
            //$settlementWrContractDetails->whereIn("f.id", $contractableIds);
        } else {
            $settlementWrContractDetails->whereNull('f.id');
        }

        if ($request->province_ids) {
            $settlementWrContractDetails->whereIn("c.province_id", $request->province_ids);
        }
        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $permissions);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy(
            DB::raw('YEAR(sc.date_accounting)'),
            DB::raw('MONTH(sc.date_accounting)'), 'f.created_by', 'f.department_id', 'c.province_id');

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
    public static function getCommissionSaleSettlementProvince($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions) {
        $contractableIds = array_unique($accountDetailsFirmContractV2);
        $contractableIdsList = implode(',', $contractableIds);
        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['c.province_id', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'), DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')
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

        if (!empty($contractableIdsList)) {
            //$settlementContractDetails->whereIn("f.id", $contractableIds);
            $settlementContractDetails->join('temp_contract_ids as tci', 'f.id', '=', 'tci.id');
        }else {
            $settlementContractDetails->whereNull('f.id');
        }

        if ($request->province_ids) {
            $settlementContractDetails->whereIn("c.province_id", $request->province_ids);
        }

       $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $permissions);

        $settlementContractDetails = $settlementContractDetails->groupBy('c.province_id');

        $contractableIds = array_unique($accountDetailsWrContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['c.province_id', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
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

        if (!empty($contractableIdsList)) {
            $settlementWrContractDetails->join('temp_wr_contract2_ids as tci', 'f.id', '=', 'tci.id'); // Sử dụng bảng tạm
            //$settlementWrContractDetails->whereRaw("f.id IN ($contractableIdsList)");
        }else {
            $settlementWrContractDetails->whereNull('f.id');
        }
        if ($request->province_ids) {
            $settlementWrContractDetails->whereIn("c.province_id", $request->province_ids);
        }
        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $permissions);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy('c.province_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('province_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['province_id']);

        return $query->get();
    }

    // doanh số tiêu chuẩn quyết toán theo khu vực
    public static function getOldCommissionSaleSettlementProvince($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $department_ids = null, $employee_ids = null, $customer_ids = null) {
        $contractableIds = array_unique($accountDetailsFirmContractV2);
        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'c.province_id' ,'sc.date_accounting', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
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

            if ($contractableIds) {
                //$settlementContractDetails->whereIn("f.id", $contractableIds);
                $settlementContractDetails->join('temp_contract_ids as tci', 'f.id', '=', 'tci.id'); // Sử dụng bảng tạm
    
            } else {
                $settlementContractDetails->whereNull('f.id');
            }

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $department_ids, $employee_ids, $customer_ids);

        $settlementContractDetails = $settlementContractDetails->groupBy('c.province_id');
        
        $contractableIds = array_unique($accountDetailsWrContractV2);
        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'c.province_id', 'sc.date_accounting', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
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

        if ($contractableIds) {
            $settlementWrContractDetails->join('temp_wr_contract2_ids as tci', 'f.id', '=', 'tci.id'); // Sử dụng bảng tạm
            //$settlementWrContractDetails->whereIn("f.id", $contractableIds);
        }else {
            $settlementWrContractDetails->whereNull('f.id');
        }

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
    public static function getCommissionSaleSettlementByCompanyProvince($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions = []) {
        $contractableIds = array_unique($accountDetailsFirmContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'c.province_id' , 'sc.date_accounting', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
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

        if (!empty($contractableIdsList)) {
            $settlementContractDetails->join('temp_contract_ids as tci', 'f.id', '=', 'tci.id');
            //$settlementContractDetails->whereRaw("f.id IN ($contractableIdsList)");
        }else {
            $settlementContractDetails->whereNull('f.id');
        }

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $permissions);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.company_id', 'c.province_id');

        $contractableIds = array_unique($accountDetailsWrContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'c.province_id', 'sc.date_accounting', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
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

        if (!empty($contractableIdsList)) {
            $settlementWrContractDetails->join('temp_wr_contract2_ids as wtci2', 'f.id', '=', 'wtci2.id');
            //$settlementWrContractDetails->whereRaw("f.id IN ($contractableIdsList)");
        }else {
            $settlementWrContractDetails->whereNull('f.id');
        }

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $permissions);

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
    public static function getCommissionSaleSettlementByDepartmentProvince($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions = []) {
        $contractableIds = array_unique($accountDetailsFirmContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'c.province_id' , 'sc.date_accounting', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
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

        if (!empty($contractableIdsList)) {
            $settlementContractDetails->join('temp_contract_ids as tci', 'f.id', '=', 'tci.id');
            //$settlementContractDetails->whereRaw("f.id IN ($contractableIdsList)");
        }else {
            $settlementContractDetails->whereNull('f.id');
        }

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $permissions);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.department_id','f.company_id', 'c.province_id');

        $contractableIds = array_unique($accountDetailsWrContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'c.province_id', 'sc.date_accounting', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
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

        if (!empty($contractableIdsList)) {
            $settlementWrContractDetails->join('temp_wr_contract2_ids as wtci2', 'f.id', '=', 'wtci2.id'); 
           // $settlementWrContractDetails->whereRaw("f.id IN ($contractableIdsList)");
        }else {
            $settlementWrContractDetails->whereNull('f.id');
        }

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $permissions);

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
    public static function getCommissionSaleSettlementByEmployeeProvince($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions = []) {
        $contractableIds = array_unique($accountDetailsFirmContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'c.province_id' , 'sc.date_accounting', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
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

        if (!empty($contractableIdsList)) {
            $settlementContractDetails->join('temp_contract_ids as tci', 'f.id', '=', 'tci.id'); 
            //$settlementContractDetails->whereRaw("f.id IN ($contractableIdsList)");
        }else {
            $settlementContractDetails->whereNull('f.id');
        }

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $permissions);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.created_by','f.department_id','f.company_id', 'c.province_id');

        $contractableIds = array_unique($accountDetailsWrContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'c.province_id', 'sc.date_accounting', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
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

        if (!empty($contractableIdsList)) {
            $settlementWrContractDetails->join('temp_wr_contract2_ids as wtci2', 'f.id', '=', 'wtci2.id');
            //$settlementWrContractDetails->whereRaw("f.id IN ($contractableIdsList)");
        }else {
            $settlementWrContractDetails->whereNull('f.id');
        }

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $permissions);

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
    public static function getCommissionSaleSettlementCompany($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions = []) {
        $contractableIds = array_unique($accountDetailsFirmContractV2);

        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'sc.date_accounting', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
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

        if ($contractableIds) {
            //$settlementContractDetails->whereIn("f.id", $contractableIds);
            $settlementContractDetails->join('temp_contract_ids as tci', 'f.id', '=', 'tci.id'); // Sử dụng bảng tạm

        } else {
            $settlementContractDetails->whereNull('f.id');
        }

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $permissions);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.company_id');

        $contractableIds = array_unique($accountDetailsWrContractV2);

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'sc.date_accounting', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            });

        if ($contractableIds) {
            $settlementWrContractDetails->join('temp_wr_contract2_ids as wtci2', 'f.id', '=', 'wtci2.id'); // Sử dụng bảng tạm
            //$settlementWrContractDetails->whereIn("f.id", $contractableIds);
        }else {
            $settlementWrContractDetails->whereNull('f.id');
        }

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $permissions);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy('f.company_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('company_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['company_id']);

        return $query->get();
    }

    public static function addCommisionSaleSettlementCompany($commissionSaleSettlementDepartment, &$emplementSaleDepartmentCollect) {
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
    public static function getCommissionSaleSettlementDepartment($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions = []) {
        $contractableIds = array_unique($accountDetailsFirmContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'sc.date_accounting', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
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

        if (!empty($contractableIdsList)) {
            $settlementContractDetails->join('temp_contract_ids as tci', 'f.id', '=', 'tci.id');
        }else {
            $settlementContractDetails->whereNull('f.id');
        }

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $permissions);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.department_id', 'f.company_id');

        $contractableIds = array_unique($accountDetailsWrContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.department_id', 'f.company_id', 'sc.date_accounting', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            });


        if (!empty($contractableIdsList)) {
            $settlementWrContractDetails->join('temp_wr_contract2_ids as wtci2', 'f.id', '=', 'wtci2.id');
           // $settlementWrContractDetails->whereRaw("f.id IN ($contractableIdsList)");
        }else {
            $settlementWrContractDetails->whereNull('f.id');
        }

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $permissions);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy('f.department_id', 'f.company_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('department_id', 'company_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['department_id', 'company_id']);

        return $query->get();
    }

    // doanh số tiêu chuẩn quyết toán phòng ban lọc theo nhóm khách
    public static function getCommissionSaleSettlementDepartmentByGroupCustomer($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions = []) {
        $contractableIds = array_unique($accountDetailsFirmContractV2);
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
            $settlementContractDetails->join('temp_contract_ids as tci', 'f.id', '=', 'tci.id'); // Sử dụng bảng tạm
        }else {
            $settlementContractDetails->whereNull('f.id');
        }

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $permissions);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.department_id', 'f.company_id');

        $contractableIds = array_unique($accountDetailsWrContractV2);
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
            $settlementWrContractDetails->join('temp_wr_contract2_ids as wtci2', 'f.id', '=', 'wtci2.id'); // Sử dụng bảng tạm
        }else {
            $settlementWrContractDetails->whereNull('f.id');
        }

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $permissions);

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
    public static function getCommissionSaleSettlementEmployee($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions = []) {
        $contractableIds = array_unique($accountDetailsFirmContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.date_accounting', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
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

        if (!empty($contractableIdsList)) {
            $settlementContractDetails->join('temp_contract_ids as tci', 'f.id', '=', 'tci.id');
        }else {
            $settlementContractDetails->whereNull('f.id');
        }

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $permissions);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.created_by', 'f.department_id', 'f.company_id');

        $contractableIds = array_unique($accountDetailsWrContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.date_accounting', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            });

        if (!empty($contractableIdsList)) {
            $settlementWrContractDetails->join('temp_wr_contract2_ids as wtci2', 'f.id', '=', 'wtci2.id');
        }else {
            $settlementWrContractDetails->whereNull('f.id');
        }

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $permissions);

        $settlementWrContractDetails = $settlementWrContractDetails->groupBy('f.created_by', 'f.department_id', 'f.company_id');

        $all = $settlementContractDetails->unionAll($settlementWrContractDetails);

        $query = DB::query()->fromSub($all, 'p_pn')
            ->select('created_by', 'department_id', 'company_id', DB::raw('SUM(total_commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(e_settlement_contract_ary) as e_settlement_contract_ary'))
            ->groupBy(['created_by', 'department_id', 'company_id']);

        return $query->get();
    }

    // doanh số tiêu chuẩn quyết toán nhan vien lọc theo khách hàng
    public static function getCommissionSaleSettlementEmployeeByGroupCustomer($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions = []) {
        $contractableIds = array_unique($accountDetailsFirmContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.date_accounting', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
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
            $settlementContractDetails->join('temp_contract_ids as tci', 'f.id', '=', 'tci.id');
        }else {
            $settlementContractDetails->whereNull('f.id');
        }

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $permissions);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.created_by', 'f.department_id', 'f.company_id');

        $contractableIds = array_unique($accountDetailsWrContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.date_accounting', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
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
            $settlementWrContractDetails->join('temp_wr_contract2_ids as wtci2', 'f.id', '=', 'wtci2.id');
        }else {
            $settlementWrContractDetails->whereNull('f.id');
        }

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $permissions);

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
    public static function getCommissionSaleSettlementByEmployeeCustomer($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions = []) {
        $contractableIds = array_unique($accountDetailsFirmContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.created_by', 'f.customer_id', 'f.department_id', 'f.company_id', 'sc.date_accounting', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),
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

        if (!empty($contractableIdsList)) {
            $settlementContractDetails->whereRaw("f.id IN ($contractableIdsList)");
        }else {
            $settlementContractDetails->whereNull('f.id');
        }

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $permissions);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.created_by', 'f.customer_id', 'f.department_id', 'f.company_id');

        $contractableIds = array_unique($accountDetailsWrContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.created_by', 'f.customer_id', 'f.department_id', 'f.company_id', 'sc.date_accounting', DB::raw('SUM(fscd.commission_sale) as total_commission_sale'),DB::raw('JSON_ARRAYAGG(fscd.settlement_contract_id) as e_settlement_contract_ary')])
            ->join('settlement_contracts as sc', function ($join) {
                $join->on('f.id', '=', 'sc.contractable_id')
                    ->where('sc.contractable_type', WrServiceContract::class)
                    ->where('sc.status', 5);
            })
            ->join('wr_settlement_contract_details as fscd', function ($join) {
                $join->on('sc.id', '=', 'fscd.settlement_contract_id')
                    ->where('fscd.type', 2);
            });

        if (!empty($contractableIdsList)) {
            $settlementWrContractDetails->join('temp_wr_contract2_ids as wtci2', 'f.id', '=', 'wtci2.id');
            //$settlementWrContractDetails->whereRaw("f.id IN ($contractableIdsList)");
        }else {
            $settlementWrContractDetails->whereNull('f.id');
        }

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $permissions);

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
    public static function getCommissionSaleSettlementGroupEmployeeCustomer($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions = []) {
        $contractableIds = array_unique($accountDetailsFirmContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.date_accounting',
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
            $settlementContractDetails->join('temp_contract_ids as tci', 'f.id', '=', 'tci.id');
        }else {
            $settlementContractDetails->whereNull('f.id');
        }

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $permissions);
        $settlementContractDetails = $settlementContractDetails->groupBy('f.created_by', 'f.department_id', 'cus.customer_group_id');

        $contractableIds = array_unique($accountDetailsWrContractV2);
        $contractableIdsList = implode(',', $contractableIds);
        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.date_accounting',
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
            $settlementWrContractDetails->join('temp_wr_contract2_ids as wtci2', 'f.id', '=', 'wtci2.id');
        }else {
            $settlementWrContractDetails->whereNull('f.id');
        }

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $permissions);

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
    public static function getCommissionSaleSettlementGroupCustomer($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions = []) {
        $contractableIds = array_unique($accountDetailsFirmContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.date_accounting',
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

            }, 'cus', 'cus.id', '=', 'f.customer_id');

        if (!empty($contractableIdsList)) {
            //$settlementContractDetails->whereRaw("f.id IN ($contractableIdsList)");
            $settlementContractDetails->join('temp_contract_ids as tci', 'f.id', '=', 'tci.id'); // Sử dụng bảng tạm
        }else {
            $settlementContractDetails->whereNull('f.id');
        }

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $permissions);

        $settlementContractDetails = $settlementContractDetails->groupBy('cus.customer_group_id');

        $contractableIds = array_unique($accountDetailsWrContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.date_accounting',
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
            }, 'cus', 'cus.id', '=', 'f.customer_id');

        if (!empty($contractableIdsList)) {
            $settlementWrContractDetails->join('temp_wr_contract2_ids as wtci2', 'f.id', '=', 'wtci2.id'); // Sử dụng bảng tạm
            //$settlementWrContractDetails->whereRaw("f.id IN ($contractableIdsList)");
        }else {
            $settlementWrContractDetails->whereNull('f.id');
        }

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $permissions);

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
    public static function getCommissionSaleSettlementEmployeeCustomer($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions = []) {
        $contractableIds = array_unique($accountDetailsFirmContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.date_accounting',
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
            $settlementContractDetails->join('temp_contract_ids as tci', 'f.id', '=', 'tci.id');
        }else {
            $settlementContractDetails->whereNull('f.id');
        }

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $permissions);
        $settlementContractDetails = $settlementContractDetails->groupBy('f.created_by', 'f.department_id', 'cus.customer_group_id', 'f.customer_id');

        $contractableIds = array_unique($accountDetailsWrContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.date_accounting',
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
            $settlementWrContractDetails->join('temp_wr_contract2_ids as wtci2', 'f.id', '=', 'wtci2.id');
        }else {
            $settlementWrContractDetails->whereNull('f.id');
        }

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $permissions);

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
    public static function getCommissionSaleSettlementCustomer($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions = []) {
        $contractableIds = array_unique($accountDetailsFirmContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.date_accounting',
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
            }, 'cus', 'cus.id', '=', 'f.customer_id');

        if (!empty($contractableIdsList)) {
            $settlementContractDetails->whereRaw("f.id IN ($contractableIdsList)");
        }else {
            $settlementContractDetails->whereNull('f.id');
        }

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $permissions);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.customer_id', 'cus.customer_group_id');

        $contractableIds = array_unique($accountDetailsWrContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.date_accounting',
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
            }, 'cus', 'cus.id', '=', 'f.customer_id');

        if (!empty($contractableIdsList)) {
            $settlementWrContractDetails->whereRaw("f.id IN ($contractableIdsList)");
        }else {
            $settlementWrContractDetails->whereNull('f.id');
        }

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $permissions);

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
    public static function getCommissionSaleSettlementDepartmentGroupCustomer($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions = []) {
        $contractableIds = array_unique($accountDetailsFirmContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.date_accounting',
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
            }, 'cus', 'cus.id', '=', 'f.customer_id');

            if (!empty($contractableIdsList)) {
                //$settlementContractDetails->whereRaw("f.id IN ($contractableIdsList)");
                $settlementContractDetails->join('temp_contract_ids as tci', 'f.id', '=', 'tci.id');
            }else {
                $settlementContractDetails->whereNull('f.id');
            }

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $permissions);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.department_id', 'f.customer_id', 'cus.customer_group_id');

        $contractableIds = array_unique($accountDetailsWrContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.date_accounting',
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
            }, 'cus', 'cus.id', '=', 'f.customer_id');

            if (!empty($contractableIdsList)) {
                $settlementWrContractDetails->join('temp_wr_contract2_ids as wtci2', 'f.id', '=', 'wtci2.id');
                //$settlementWrContractDetails->whereRaw("f.id IN ($contractableIdsList)");
            } else {
                $settlementWrContractDetails->whereNull('f.id');
            }

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $permissions);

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
            } else {
                $e['e_settlement_contract_ary'] = [];
                $e['e_commission_sale_settlement'] = 0;
            }
        }

        return $emplementSaleEmployeeCollect;
    }

    // doanh số tiêu chuẩn quyết toán theo phòng ban và nhóm khách
    public static function getCommissionSaleSettlementByDepartmentGroupCustomer($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions = []) {
        $contractableIds = array_unique($accountDetailsFirmContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.date_accounting',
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

            }, 'cus', 'cus.id', '=', 'f.customer_id');

        if (!empty($contractableIdsList)) {
            $settlementContractDetails->join('temp_contract_ids as tci', 'f.id', '=', 'tci.id');
            // $settlementContractDetails->whereRaw("f.id IN ($contractableIdsList)");
        }else {
            $settlementContractDetails->whereNull('f.id');
        }

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $permissions);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.department_id', 'cus.customer_group_id');

        $contractableIds = array_unique($accountDetailsWrContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.date_accounting',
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
            }, 'cus', 'cus.id', '=', 'f.customer_id');

        if (!empty($contractableIdsList)) {
           // $settlementWrContractDetails->whereRaw("f.id IN ($contractableIdsList)");
            $settlementWrContractDetails->join('temp_wr_contract2_ids as wtci2', 'f.id', '=', 'wtci2.id');
        }else {
            $settlementWrContractDetails->whereNull('f.id');
        }

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $permissions);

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
    public static function getCommissionSaleSettlementEmployeeGroupCustomer($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions = []) {
        $contractableIds = array_unique($accountDetailsFirmContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.date_accounting',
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

            }, 'cus', 'cus.id', '=', 'f.customer_id');

        if (!empty($contractableIdsList)) {
            //$settlementContractDetails->whereRaw("f.id IN ($contractableIdsList)");
            $settlementContractDetails->join('temp_contract_ids as tci', 'f.id', '=', 'tci.id');
        }else {
            $settlementContractDetails->whereNull('f.id');
        }

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $permissions);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.created_by', 'f.customer_id', 'f.department_id', 'cus.customer_group_id');

        $contractableIds = array_unique($accountDetailsWrContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.date_accounting',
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
            }, 'cus', 'cus.id', '=', 'f.customer_id');


        if (!empty($contractableIdsList)) {
            $settlementWrContractDetails->join('temp_wr_contract2_ids as wtci2', 'f.id', '=', 'wtci2.id');
            //$settlementWrContractDetails->whereRaw("f.id IN ($contractableIdsList)");
        }else {
            $settlementWrContractDetails->whereNull('f.id');
        }

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $permissions);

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
    public static function getCommissionSaleSettlementByEmployeeGroupCustomer($request, $accountDetailsFirmContractV2, $accountDetailsWrContractV2, $permissions) {
        $contractableIds = array_unique($accountDetailsFirmContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementContractDetails = FirmContract::query()->from('firm_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.date_accounting',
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
            }, 'cus', 'cus.id', '=', 'f.customer_id');

        if (!empty($contractableIdsList)) {
            $settlementContractDetails->join('temp_contract_ids as tci', 'f.id', '=', 'tci.id');
            //$settlementContractDetails->whereRaw("f.id IN ($contractableIdsList)");
        }else {
            $settlementContractDetails->whereNull('f.id');
        }

        $settlementContractDetails = self::searchCommisionSaleSettlement($request, $settlementContractDetails, $permissions);

        $settlementContractDetails = $settlementContractDetails->groupBy('f.created_by', 'f.department_id', 'cus.customer_group_id');

        $contractableIds = array_unique($accountDetailsWrContractV2);
        $contractableIdsList = implode(',', $contractableIds);

        $settlementWrContractDetails = WrServiceContract::query()->from('wr_service_contracts as f')
            ->select(['f.created_by', 'f.department_id', 'f.company_id', 'sc.date_accounting',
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
            }, 'cus', 'cus.id', '=', 'f.customer_id');

        if (!empty($contractableIdsList)) {
            $settlementWrContractDetails->join('temp_wr_contract2_ids as wtci2', 'f.id', '=', 'wtci2.id');
            //$settlementWrContractDetails->whereRaw("f.id IN ($contractableIdsList)");
        }else {
            $settlementWrContractDetails->whereNull('f.id');
        }

        $settlementWrContractDetails = self::searchCommisionSaleSettlement($request, $settlementWrContractDetails, $permissions);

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

    public static function searchCommisionSaleSettlement($request, $query, $permissions = [],$department_ids = null, $employee_ids = null, $customer_ids = null)
    {
        if ($permissions) {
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
        }
        if (isset($request->from_month)) {
            $query->whereMonth('sc.date_accounting', '>=', $request->from_month);
        }
        if (isset($request->to_month)) {
            $query->whereMonth('sc.date_accounting', '<=', $request->to_month);
        }

        if (isset($request->year)) {
            $query->whereYear('sc.date_accounting', $request->year);
        }

        if($department_ids) {
            $query->whereIn('f.department_id', $department_ids);
        }

        if($employee_ids) {
            $query->whereIn('f.created_by', $employee_ids);
        }

        if($customer_ids) {
            $query->whereIn('f.customer_id', $customer_ids);
        }

        if (!empty($request->company_id)) {
            $query->where('f.company_id', $request->company_id);
        }

        if (!empty($request->department_id)) {
            $query->where('f.department_id', $request->department_id);
        }

        if (!empty($request->part_id)) {
            $query->where('f.part_id', $request->part_id);
        }

        if (!empty($request->employee_id)) {
            $query->where('f.created_by', $request->employee_id);
        }

        if($request->customers ?? '') {
            $query->whereIn('f.customer_id', $request->customers);
        }

        if ($request->customer_group_id) {
            $query->whereIn('cus.customer_group_id', $request->customer_group_id);
        }

        return $query;
    }

}

