<?php
namespace App\Services\Reports;

use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceContractExtendProductService;
use App\Model\Customers\WrServiceContractExtendProductServiceItem;
use App\Model\Customers\WrServiceContractMerchandise;
use App\Model\Customers\WrServiceContractProduct;
use App\Model\Customers\WrServiceContractProductItem;
use App\Model\Customers\WrServiceContractProductService;
use App\Model\Customers\WrSettlement\WrSettlementContractDetail;
use App\Model\Customers\WrSupportAccounting\WrSupportAccounting;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractCost;
use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use App\Model\Sale\Firm\Settlement\FirmSettlementContractDetail;
use App\Model\Sale\Firm\SupportAccounting\FirmSupportAccounting;
use App\Model\Warehouse\ProductImportDetail;
use App\Product;
use App\Services\Sale\Firm\Contract\FirmContractCostService;
use App\Services\Sale\WarrantyRepair\Settlement\WrSettlementContractService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RevenueStandardContractService {

    protected $permissions = [];

    public function __construct($permissions)
    {
        $this->permissions = $permissions;
    }

    public function getDataContract ($request) {
        $firm_contract = FirmContract::query()->where('code', $request->contract_code)->first();
        if ($firm_contract) {
            $contract = [
                'id' => $firm_contract->id,
                'code' => $firm_contract->code,
                'data' => $this->getData($request->contract_code)
            ];
        }


        $wr_service_contract = WrServiceContract::query()->where('code', $request->contract_code)->first();
        if ($wr_service_contract) {
            $contract = [
                'id' => $wr_service_contract->id,
                'code' => $wr_service_contract->code,
                'data' => $this->getData($request->contract_code)
            ];
        }

        list($discount_rate_before_vat, $redundancy_cost) = $this->getDataSupportAccounting($request->contract_code);

        $contract['data'] = $this->createDataSpa($contract['data'], $discount_rate_before_vat, $redundancy_cost);

        return $contract;
    }

    public function getDataAdditionAnnex ($request) {
        $firm_addition_annexs = FirmContract::query()->from('firm_contracts as fc')
        ->select(['fc.*'])
        ->leftJoin('firm_contracts as fc1', 'fc1.id', '=', 'fc.parent_contract_id')
        ->where('fc1.code', $request->contract_code)
        ->where('fc.type', FirmContract::PL_BO_SUNG)->get();
        $addition_annexs = [];
        foreach ($firm_addition_annexs as $firm_addition_annex) {
            $addition = [
                'id' => $firm_addition_annex->id,
                'code' => $firm_addition_annex->code,
                'data' => $this->getData($firm_addition_annex->code)
            ];
            list($discount_rate_before_vat, $redundancy_cost) = $this->getDataSupportAccounting($firm_addition_annex->code);

            $addition['data'] = $this->createDataSpa($addition['data'], $discount_rate_before_vat, $redundancy_cost);
            $addition_annexs[] =  $addition;
        }

        $wr_addition_annexs = WrServiceContract::query()->from('wr_service_contracts as wr_contract')
        ->select(['wr_contract.*'])
        ->leftJoin('wr_service_contracts as wr_contract1', 'wr_contract1.id', '=', 'wr_contract.parent_id')
        ->where('wr_contract1.code', $request->contract_code)
        ->where('wr_contract.type', WrServiceContract::PL_BO_SUNG)
        ->get();
        foreach ($wr_addition_annexs as $wr_addition_annex) {
            $addition = [
                'id' => $wr_addition_annex->id,
                'code' => $wr_addition_annex->code,
                'data' => $this->getData($wr_addition_annex->code)
            ];
            list($discount_rate_before_vat, $redundancy_cost) = $this->getDataSupportAccounting($wr_addition_annex->code);

            $addition['data'] = $this->createDataSpa($addition['data'], $discount_rate_before_vat, $redundancy_cost);
            $addition_annexs[] =  $addition;
        }
        return $addition_annexs;

    }

    public function getDataAnnex ($request) {
        $firm_annexs = FirmContract::query()->from('firm_contracts as fc')
        ->select(['fc.*'])
        ->leftJoin('firm_contracts as fc1', 'fc1.id', '=', 'fc.parent_contract_id')
        ->where('fc1.code', $request->contract_code)
        ->where('fc.type', FirmContract::PL_GIAM)->get();
        $annexs = [];
        foreach ($firm_annexs as $firm_annex) {
            $annex = [
                'id' => $firm_annex->id,
                'code' => $firm_annex->code,
                'data' => $this->getData($firm_annex->code)
            ];
            $parent_contract = FirmContract::query()->where('id', $firm_annex->parent_contract_id)->first();
            $support_accounting = $parent_contract->support_accounting;
            $redundancy_cost = $support_accounting->redundancy_cost / ($support_accounting->before_vat_product + $support_accounting->before_vat_repair_service) * $firm_annex->total_before_vat;



            // tính giảm vượt định mức
            $discount_rate_product = $firm_annex->products->sum(function ($p) {
                return $p->root_qty * $p->price * $p->sale_max_percent / 100;
            });
            $discount_rate_cost = $firm_annex->costs->sum(function ($c) {
                return $c->price * $c->sale_max_percent / 100;
            });
            $discount_product = $firm_annex->products->sum(function ($p) {
                return $p->root_qty * ($p->price_with_extra - $p->allocated_price);
            });
            $discount_cost = $firm_annex->costs->sum(function ($c) {
                if ($c->name != 'Chi phí vận chuyển') {
                    return $c->value_discount;
                } else {
                    return 0;
                }
            });
            $market_cost = $firm_annex->market_costs;
            $discount_rate_before_vat = $discount_rate_product + $discount_rate_cost - $discount_product - $discount_cost - $market_cost;

            $annex['data'] = $this->createDataSpa($annex['data'], $discount_rate_before_vat, $redundancy_cost);
            $annexs[] =  $annex;
        }


        $wr_annexs = WrServiceContract::query()->from('wr_service_contracts as wr_contract')
        ->with(['product_repairs', 'extend_products', 'merchandises'])
        ->select(['wr_contract.*'])
        ->leftJoin('wr_service_contracts as wr_contract1', 'wr_contract1.id', '=', 'wr_contract.parent_id')
        ->where('wr_contract1.code', $request->contract_code)
        ->where('wr_contract.type', WrServiceContract::PL_GIAM)
        ->get();
        foreach ($wr_annexs as $wr_annex) {
            $addition = [
                'id' => $wr_annex->id,
                'code' => $wr_annex->code,
                'data' => $this->getData($wr_annex->code)
            ];
            $parent_contract = WrServiceContract::query()->where('id', $wr_annex->parent_id)->first();
            $support_accounting = $parent_contract->support_accounting;
            // Tính chi phí dự phòng
            $discount_rate = WrSettlementContractService::getQuotaDiscount($wr_annex->product_repairs, $wr_annex->extend_products, $wr_annex->merchandises, [], 'annex');
            $discount_on_contract = $wr_annex->work_repair_discount + $wr_annex->service_repair_discount + $wr_annex->item_repair_discount + $wr_annex->work_maintain_discount + $wr_annex->item_maintain_discount + $wr_annex->merchandise_discount;
            $discount_cost = 0;
            foreach ($wr_annex->costs as $cost) {
                $discount_cost += $cost->discount_value_repair;
            }
            $discount_rate_before_vat = $discount_rate['total'] - ($discount_on_contract + $discount_cost) - $wr_annex->market_cost;
            $redundancy_cost = $support_accounting->contingency_expense_percent / 100 * ($wr_annex->repair_maintain['repair']['amount_after_discount'] + $wr_annex->repair_maintain['maintain']['amount_after_discount'] + $wr_annex->sum_merchandise['amount_after_discount']);
            $addition['data'] = $this->createDataSpa($addition['data'], $discount_rate_before_vat, $redundancy_cost);
            $annexs[] =  $addition;
        }


        return $annexs;
    }

    public function getDataContractReturn ($request) {
        $firm_contract = FirmContract::query()->where('code', $request->contract_code)->first();
        if ($firm_contract) {
            $data = $this->getDataReturn($request->contract_code);
            if (count($data) > 0) {
                $contract = [
                    'id' => $firm_contract->id,
                    'code' => $firm_contract->code,
                    'data' => $this->getDataReturn($request->contract_code)
                ];
                $support_accounting = $firm_contract->support_accounting;
                if ($support_accounting) {
                    $total_amount_return = 0;
                    foreach ($firm_contract->products as $product) {
                        $total_amount_return += min($product->qty, $product->returned_qty) * $product->allocated_price;
                    }
                    // chi phí dự phòng
                    $redundancy_cost = $support_accounting->redundancy_cost / ($support_accounting->before_vat_product + $support_accounting->before_vat_repair_service) * $total_amount_return;

                    // tính giảm vượt định mức
                    $discount_rate_product = $firm_contract->products->sum(function ($p) {
                        return min($p->qty, $p->returned_qty) * $p->price * $p->sale_max_percent / 100;
                    });
                    $discount_product = $firm_contract->products->sum(function ($p) {
                        return min($p->qty, $p->returned_qty) * ($p->price_with_extra - $p->allocated_price);
                    });
                    $market_cost = $firm_contract->total_market_costs / ($support_accounting->before_vat_product + $support_accounting->before_vat_repair_service) ;
                    $discount_rate_before_vat = $discount_rate_product - $discount_product - $market_cost;
                    $contract['data'] = $this->createDataSpa($contract['data'], $discount_rate_before_vat, $redundancy_cost);
                }
            }
        }

        $wr_service_contract = WrServiceContract::query()->where('code', $request->contract_code)->first();
        if ($wr_service_contract) {
            $data = $this->getDataReturn($request->contract_code);
            if (count ($data)) {
                $contract = [
                    'id' => $wr_service_contract->id,
                    'code' => $wr_service_contract->code,
                    'data' => $this->getDataReturn($request->contract_code)
                ];
                $support_accounting = $wr_service_contract->support_accounting;
                if ($support_accounting) {
                    $total_amount_return = 0;
                    $discount_rate = 0;
                    foreach ($wr_service_contract->items as $item) {
                        $total_amount_return += min($item->root_qty - $item->annex_qty, $item->returned_qty) * $item->allocated_price;
                        $discount_rate += min($item->root_qty - $item->annex_qty, $item->returned_qty) * $item->price_list_after_discount * $item->sale_max_percent / 100;
                    }
                    $redundancy_cost = $support_accounting->contingency_expense_percent / 100 * $total_amount_return;
                    $market_cost_percent = $support_accounting->market_cost / ($support_accounting->before_vat_repair + $support_accounting->before_vat_product);
                    $market_cost = $market_cost_percent * $total_amount_return;
                    $discount_rate_before_vat = $discount_rate - $market_cost;
                    $contract['data'] = $this->createDataSpa($contract['data'], $discount_rate_before_vat, $redundancy_cost);
                }
            }
        }

        return $contract ?? null;
    }

    public function getDataSupportAccounting ($contract_code) {

        $firm_sp = FirmSupportAccounting::query()->from('firm_support_accounting as fsa')
        ->leftJoin('firm_contracts as fc', 'fc.id', '=', 'fsa.contractable_id')
        ->where('fc.code', $contract_code)
        ->first();

        $wr_sp = WrSupportAccounting::query()->from('wr_support_accounting as wr_sp')
        ->leftJoin('wr_service_contracts as wr_contract', 'wr_contract.id', '=', 'wr_sp.contractable_id')
        ->where('wr_contract.code', $contract_code)
        ->first();
        $discount_rate_before_vat = $firm_sp->discount_rate_before_vat ?? $wr_sp->discount_rate_before_vat ?? 0;
        $redundancy_cost = $firm_sp->redundancy_cost ?? $wr_sp->contingency_expense ?? 0;
        return [$discount_rate_before_vat, $redundancy_cost];
    }

    public function createDataSpa($data, $discount_rate_before_vat, $redundancy_cost) {
        $item1 = [
            'object_id' => '',
            'object_code' => '',
            'object_name' => 'Giảm vượt định mức',
            'unit_name' => '',
            'qty' => 0,
            'price' => 0,
            'standard_price' => 0,
            'net_price' => 0,
            'price_type_coefficient' => 0,
            'product_type_coefficient' => 0,
            'product_type' => '',
            'revenue_contract' => min($discount_rate_before_vat, 0),
            'revenue_net' => min($discount_rate_before_vat, 0),
            'revenue_standard' => min($discount_rate_before_vat, 0),
            'object_type' => 'spa'
        ];
        $item2 = [
            'object_id' => '',
            'object_code' => '',
            'object_name' => 'Chi phí dự phòng',
            'unit_name' => '',
            'qty' => 0,
            'price' => 0,
            'standard_price' => 0,
            'net_price' => 0,
            'price_type_coefficient' => 0,
            'product_type_coefficient' => 0,
            'product_type' => '',
            'revenue_contract' => $redundancy_cost,
            'revenue_net' => $redundancy_cost,
            'revenue_standard' => $redundancy_cost,
            'object_type' => 'spa'
        ];

        array_push($data, $item1, $item2);

        return $data;
    }

    public function getData($contract_code)
    {

        // hang hoa
        $queryTabProduct = FirmContractTabProduct::query()->from('firm_contract_tab_products as fctp')
        ->select([
            'fctp.product_id as object_id',
            'fctp.code as object_code',
            'fctp.product_name as object_name',
            'fctp.unit_name as unit_name',
            'fctp.root_quantity as qty',
            'fctp.price',
            'fctp.standard_price',
            'fctp.net_price' ,
            'fctp.price_type_coefficient',
            'fctp.product_type_coefficient',
            'p.product_type',
            DB::raw('(fctp.root_quantity * fctp.price) as revenue_contract'),
            DB::raw('(fctp.root_quantity * fctp.net_price) as revenue_net'),
            DB::raw('(fctp.root_quantity * fctp.standard_price) as revenue_standard'),
            DB::raw('"product" as object_type')
        ])
        ->leftJoin('products as p', 'fctp.product_id', '=', 'p.id')
        ->leftJoin('firm_contracts as fc', 'fctp.firm_contract_id', '=', 'fc.id')
        ->where('fc.code', $contract_code)
        ->where('fctp.root_quantity', '>', 0);

        // dich vu hd hang
        $queryService = FirmContractCost::query()->from('firm_contract_costs as fcc')
        ->select([
            'fcc.cost_id as object_id',
            DB::raw('"" as object_code'),
            'fcc.name as object_name',
            DB::raw('"" as unit_name'),
            DB::raw('"1" as qty'),
            'fcc.price',
            'fcc.standard_price',
            'fcc.net_price' ,
            'fcc.price_type_coefficient',
            'fcc.product_type_coefficient',
            DB::raw('"service" as product_type'),
            'fcc.price as revenue_contract',
            'fcc.net_price as revenue_net',
            'fcc.standard_price as revenue_standard',
            DB::raw('"service" as object_type')
        ])
        ->leftJoin('firm_contracts as fc', 'fcc.firm_contract_id', '=', 'fc.id')
        ->where('fcc.revenue_calculation', 1)
        ->where('fc.code', $contract_code);

        // hợp đồng dịch vụ vật tư + hàng bán thêm
        $wr_product_items = WrServiceContractProductItem::query()->from('wr_service_contract_product_items as wr_product_items')
        ->select([
            'wr_product_items.product_id as object_id',
            'p.code as object_code',
            'wr_product_items.product_name as object_name',
            'wr_product_items.unit_name as unit_name',
            'wr_product_items.quantity as qty',
            DB::raw('(wr_product_items.sell_price - (wr_product_items.sell_price * wr_product_items.sale_percent / 100)) as price'),
            'wr_product_items.standard_price',
            'wr_product_items.net_price' ,
            'wr_product_items.price_type_coefficient',
            'wr_product_items.product_type_coefficient',
            'p.product_type',
            DB::raw('(wr_product_items.quantity * (wr_product_items.sell_price - (wr_product_items.sell_price * wr_product_items.sale_percent / 100))) as revenue_contract'),
            DB::raw('(wr_product_items.quantity * wr_product_items.net_price) as revenue_net'),
            DB::raw('(wr_product_items.quantity * wr_product_items.standard_price) as revenue_standard'),
            DB::raw('"product" as object_type')
        ])
        ->leftJoin('wr_service_contracts as wr_contract', 'wr_contract.id', '=', 'wr_product_items.wr_service_contract_id')
        ->leftJoin('products as p', 'p.id', '=', 'wr_product_items.product_id')
        ->where('wr_contract.code', $contract_code)
        ->where('wr_product_items.quantity', '>', 0);

        $wr_extend_products = WrServiceContractExtendProductServiceItem::query()->from('wr_service_contract_extend_product_service_items as extend_item')
        ->select([
            'extend_item.product_id as object_id',
            'p.code as object_code',
            'p.name as object_name',
            'u.name as unit_name',
            'extend_item.qty as qty',
            DB::raw('(extend_item.price - (extend_item.price * extend_item.sale_percent / 100)) as price'),
            'extend_item.standard_price',
            'extend_item.net_price' ,
            'extend_item.price_type_coefficient',
            'extend_item.product_type_coefficient',
            'p.product_type',
            DB::raw('(extend_item.qty * (extend_item.price - (extend_item.price * extend_item.sale_percent / 100))) as revenue_contract'),
            DB::raw('(extend_item.qty * extend_item.net_price) as revenue_net'),
            DB::raw('(extend_item.qty * extend_item.standard_price) as revenue_standard'),
            DB::raw('"product" as object_type')
        ])
        ->leftJoin('wr_service_contracts as wr_contract', 'wr_contract.id', '=', 'extend_item.wr_service_contract_id')
        ->leftJoin('products as p', 'p.id', '=', 'extend_item.product_id')
        ->leftJoin('units as u', 'u.id', '=', 'extend_item.unit_id')
        ->where('wr_contract.code', $contract_code)
        ->where('extend_item.qty', '>', 0);

        $wr_merchandise = WrServiceContractMerchandise::query()->from('wr_service_contract_merchandises as mer')
        ->select([
            'mer.product_id as object_id',
            'p.code as object_code',
            'mer.product_name as object_name',
            'u.name as unit_name',
            'mer.qty as qty',
            'mer.price as price',
            'mer.standard_price',
            'mer.net_price' ,
            'mer.price_type_coefficient',
            'mer.product_type_coefficient',
            'p.product_type',
            DB::raw('(mer.qty * mer.price) as revenue_contract'),
            DB::raw('(mer.qty * mer.net_price) as revenue_net'),
            DB::raw('(mer.qty * mer.standard_price) as revenue_standard'),
            DB::raw('"product" as object_type')
        ])
        ->leftJoin('units as u', 'u.id', '=', 'mer.unit_id')
        ->leftJoin('wr_service_contracts as wr_contract', 'wr_contract.id', '=', 'mer.wr_service_contract_id')
        ->leftJoin('products as p', 'p.id', '=', 'mer.product_id')
        ->where('wr_contract.code', $contract_code)
        ->where('mer.qty', '>', 0);

        // dich vu hop dong dich vu
        $wr_product = WrServiceContractProduct::query()->from('wr_service_contract_products as wr_products')
        ->select([
            'wr_products.product_id as object_id',
            'p.code as object_code',
            'wr_products.product_name as object_name',
            DB::raw('"" as unit_name'),
            'wr_products.engineering_work_qty as qty',
            'wr_products.price_after_discount as price',
            'wr_products.standard_price',
            'wr_products.net_price' ,
            'wr_products.price_type_coefficient',
            'wr_products.product_type_coefficient',
            'p.product_type',
            DB::raw('(wr_products.engineering_work_qty * wr_products.price_after_discount) as revenue_contract'),
            DB::raw('(wr_products.engineering_work_qty * wr_products.net_price) as revenue_net'),
            DB::raw('(wr_products.engineering_work_qty * wr_products.standard_price) as revenue_standard'),
            DB::raw('"product" as object_type')
        ])
        ->leftJoin('wr_service_contracts as wr_contract', 'wr_contract.id', '=', 'wr_products.wr_service_contract_id')
        ->leftJoin('products as p', 'p.id', '=', 'wr_products.product_id')
        ->where('wr_products.engineering_work_qty', '>', 0)
        ->where('wr_contract.code', $contract_code);

        $wr_product_service = WrServiceContractProductService::query()->from('wr_service_contract_product_services as wr_product_service')
        ->select([
            'wr_product_service.cost_id as object_id',
            DB::raw('"" as object_code'),
            'wr_product_service.cost_name as object_name',
            DB::raw('"" as unit_name'),
            'wr_product_service.quantity as qty',
            DB::raw('(wr_product_service.sell_price - (wr_product_service.sell_price * wr_product_service.sale_percent / 100)) as price'),
            'wr_product_service.standard_price',
            'wr_product_service.net_price' ,
            'wr_product_service.price_type_coefficient',
            'wr_product_service.product_type_coefficient',
            DB::raw('"service" as product_type'),
            DB::raw('wr_product_service.quantity * (wr_product_service.sell_price - (wr_product_service.sell_price * wr_product_service.sale_percent / 100)) as revenue_contract'),
            DB::raw('wr_product_service.quantity * wr_product_service.net_price as revenue_net'),
            DB::raw('wr_product_service.quantity * wr_product_service.standard_price as revenue_standard'),
            DB::raw('"service" as object_type')
        ])
        ->leftJoin('wr_service_contracts as wr_contract', 'wr_contract.id', '=', 'wr_product_service.wr_service_contract_id')
        ->where('wr_contract.code', $contract_code)
        ->where('wr_product_service.quantity', '>', 0);

        $wr_extend_service = WrServiceContractExtendProductService::query()->from('wr_service_contract_extend_product_services as extend_service')
        ->select([
            'extend_service.service_id as object_id',
            DB::raw('"" as object_code'),
            'extend_service.service_name as object_name',
            DB::raw('"" as unit_name'),
            'extend_service.quantity as qty',
            DB::raw('(extend_service.price - (extend_service.price * extend_service.sale_percent / 100)) as price'),
            'extend_service.standard_price',
            'extend_service.net_price' ,
            'extend_service.price_type_coefficient',
            'extend_service.product_type_coefficient',
            DB::raw('"service" as product_type'),
            DB::raw('((extend_service.price - (extend_service.price * extend_service.sale_percent / 100)) * extend_service.quantity) as revenue_contract'),
            DB::raw('(extend_service.net_price * extend_service.quantity) as revenue_net'),
            DB::raw('(extend_service.standard_price * extend_service.quantity) as revenue_standard'),
            DB::raw('"service" as object_type')
        ])
        ->leftJoin('wr_service_contracts as wr_contract', 'wr_contract.id', '=', 'extend_service.wr_service_contract_id')
        ->where('wr_contract.code', $contract_code)
        ->where('extend_service.quantity', '>', 0);

        return $queryTabProduct
        ->union($queryService)
        ->union($wr_product_items)
        ->union($wr_merchandise)
        ->union($wr_extend_products)
        ->union($wr_product)
        ->union($wr_product_service)
        ->union($wr_extend_service)
        ->get()->toArray();
    }

    public function getDataReturn($contract_code)
    {
        // hang hoa
        $queryTabProduct = FirmContractTabProduct::query()->from('firm_contract_tab_products as fctp')
        ->select([
            'fctp.product_id as object_id',
            'fctp.code as object_code',
            'fctp.product_name as object_name',
            'fctp.unit_name as unit_name',
            'fctp.returned_qty as qty',
            'fctp.price',
            'fctp.standard_price',
            'fctp.net_price' ,
            'fctp.price_type_coefficient',
            'fctp.product_type_coefficient',
            'p.product_type',
            DB::raw('(fctp.returned_qty * fctp.price) as revenue_contract'),
            DB::raw('(fctp.returned_qty * fctp.net_price) as revenue_net'),
            DB::raw('(fctp.returned_qty * fctp.standard_price) as revenue_standard'),
            DB::raw('"product" as object_type')
        ])
        ->leftJoin('products as p', 'fctp.product_id', '=', 'p.id')
        ->leftJoin('firm_contracts as fc', 'fctp.firm_contract_id', '=', 'fc.id')
        ->where('fc.code', $contract_code)
        ->where('fctp.returned_qty', '>', 0);

        // hợp đồng dịch vụ vật tư + hàng bán thêm
        $wr_product_items = WrServiceContractProductItem::query()->from('wr_service_contract_product_items as wr_product_items')
        ->select([
            'wr_product_items.product_id as object_id',
            'p.code as object_code',
            'wr_product_items.product_name as object_name',
            'wr_product_items.unit_name as unit_name',
            'wr_product_items.returned_qty as qty',
            DB::raw('(wr_product_items.sell_price - (wr_product_items.sell_price * wr_product_items.sale_percent / 100)) as price'),
            'wr_product_items.standard_price',
            'wr_product_items.net_price' ,
            'wr_product_items.price_type_coefficient',
            'wr_product_items.product_type_coefficient',
            'p.product_type',
            DB::raw('(wr_product_items.returned_qty * (wr_product_items.sell_price - (wr_product_items.sell_price * wr_product_items.sale_percent / 100))) as revenue_contract'),
            DB::raw('(wr_product_items.returned_qty * wr_product_items.net_price) as revenue_net'),
            DB::raw('(wr_product_items.returned_qty * wr_product_items.standard_price) as revenue_standard'),
            DB::raw('"product" as object_type')
        ])
        ->leftJoin('wr_service_contracts as wr_contract', 'wr_contract.id', '=', 'wr_product_items.wr_service_contract_id')
        ->leftJoin('products as p', 'p.id', '=', 'wr_product_items.product_id')
        ->where('wr_contract.code', $contract_code)
        ->where('wr_product_items.returned_qty', '>', 0);

        $wr_extend_products = WrServiceContractExtendProductServiceItem::query()->from('wr_service_contract_extend_product_service_items as extend_item')
        ->select([
            'extend_item.product_id as object_id',
            'p.code as object_code',
            'p.name as object_name',
            'u.name as unit_name',
            'extend_item.returned_qty as qty',
            DB::raw('(extend_item.price - (extend_item.price * extend_item.sale_percent / 100)) as price'),
            'extend_item.standard_price',
            'extend_item.net_price' ,
            'extend_item.price_type_coefficient',
            'extend_item.product_type_coefficient',
            'p.product_type',
            DB::raw('(extend_item.returned_qty * (extend_item.price - (extend_item.price * extend_item.sale_percent / 100))) as revenue_contract'),
            DB::raw('(extend_item.returned_qty * extend_item.net_price) as revenue_net'),
            DB::raw('(extend_item.returned_qty * extend_item.standard_price) as revenue_standard'),
            DB::raw('"product" as object_type')
        ])
        ->leftJoin('wr_service_contracts as wr_contract', 'wr_contract.id', '=', 'extend_item.wr_service_contract_id')
        ->leftJoin('products as p', 'p.id', '=', 'extend_item.product_id')
        ->leftJoin('units as u', 'u.id', '=', 'extend_item.unit_id')
        ->where('wr_contract.code', $contract_code)
        ->where('extend_item.returned_qty', '>', 0);

        $wr_merchandise = WrServiceContractMerchandise::query()->from('wr_service_contract_merchandises as mer')
        ->select([
            'mer.product_id as object_id',
            'p.code as object_code',
            'mer.product_name as object_name',
            'u.name as unit_name',
            'mer.returned_qty as qty',
            'mer.price as price',
            'mer.standard_price',
            'mer.net_price' ,
            'mer.price_type_coefficient',
            'mer.product_type_coefficient',
            'p.product_type',
            DB::raw('(mer.returned_qty * mer.price) as revenue_contract'),
            DB::raw('(mer.returned_qty * mer.net_price) as revenue_net'),
            DB::raw('(mer.returned_qty * mer.standard_price) as revenue_standard'),
            DB::raw('"product" as object_type')
        ])
        ->leftJoin('units as u', 'u.id', '=', 'mer.unit_id')
        ->leftJoin('wr_service_contracts as wr_contract', 'wr_contract.id', '=', 'mer.wr_service_contract_id')
        ->leftJoin('products as p', 'p.id', '=', 'mer.product_id')
        ->where('wr_contract.code', $contract_code)
        ->where('mer.returned_qty', '>', 0);


        return $queryTabProduct
        ->union($wr_product_items)
        ->union($wr_merchandise)
        ->union($wr_extend_products)
        ->get()->toArray();
    }

    public function render($collections, $orders)
    {
        $departments = [];
        foreach ($collections as $collection) {
            $price_after_extra = $collection->price + $collection->value_extra;
            $discount_of_price = 0;
            if ($price_after_extra > 0) {
                if ($collection->object_type == 'product') {
                    $discount_value = $price_after_extra - $collection->allocated_price;
                } else {
                    $discount_value = $collection->discount_value;
                }
                $discount_of_price = ($collection->price / $price_after_extra) * ($discount_value);
            }
            $sell_price = $collection->price - $discount_of_price;

            if ($collection->object_type == 'product') {
                $net_price = $collection->price - ($collection->price * ($collection->sale_max_percent ?? 0) / 100);
                $import_price = $collection->import_price ?? 0;
                if ($import_price == 0) $import_price = $collection->cost_price ?? 0;
            } else {
                $net_price = $collection->price - ($collection->price * ($collection->sale_max_percent ?? 0) / 100);
                $import_price = $collection->price * ($collection->rate_value_capital ?? 0) / 100;
            }

            $amount_price_contract = $price_after_extra * $collection->qty;
            $amount_sell_price = $sell_price * $collection->qty;
            $amount_net_price = $net_price * $collection->qty;
            $amount_import_price = $import_price * $collection->qty;
            $diff = ($sell_price - $net_price) * $collection->qty;
            $profit_loss = ($sell_price - $import_price) * $collection->qty;



            if (!isset($departments[$collection->department_id])) {
                $order = $orders[$collection->department_id];
                $departments[$collection->department_id] = [
                    'index' => $order['index'] ?? 0,
                    'department_id' => $collection->department_id,
                    'department_name' => $collection->department_name,
                    'employees' => []
                ];
            }

            $department = $departments[$collection->department_id];
            $department = $this->setDefaultAmount($department);
            $department['amount_price_contract'] += $amount_price_contract;
            $department['amount_sell_price'] += $amount_sell_price;
            $department['amount_net_price'] += $amount_net_price;
            $department['amount_import_price'] += $amount_import_price;
            $department['diff'] += $diff;
            $department['profit_loss'] += $profit_loss;

            if (!isset($department['employees'][$collection->employee_id])) {
                $order = $orders[$collection->department_id]['employees'][$collection->employee_id];
                $department['employees'][$collection->employee_id] = [
                    'index' => $order['index'] ?? 0,
                    'employee_id' => $collection->employee_id,
                    'employee_name' => $collection->employee_name,
                    'employee_code' => $collection->employee_code,
                    'contracts' => []
                ];
            }
            $departments[$collection->department_id] = $department;

            $employee = $department['employees'][$collection->employee_id];
            $employee = $this->setDefaultAmount($employee);
            $employee['amount_price_contract'] += $amount_price_contract;
            $employee['amount_sell_price'] += $amount_sell_price;
            $employee['amount_net_price'] += $amount_net_price;
            $employee['amount_import_price'] += $amount_import_price;
            $employee['diff'] += $diff;
            $employee['profit_loss'] += $profit_loss;

            if (!isset($employee['contracts'][$collection->contract_id])) {
                $order = $orders[$collection->department_id]['employees'][$collection->employee_id]['contracts'][$collection->contract_id];
                $employee['contracts'][$collection->contract_id] = [
                    'index' => $order['index'] ?? 0,
                    'extend' => false,
                    'contract_id' => $collection->contract_id,
                    'contract_code' => $collection->contract_code,
                    'customer_name' => $collection->customer_name,
                    'customer_code' => $collection->customer_code,
                    'products' => []
                ];
            }

            $departments[$collection->department_id]['employees'][$collection->employee_id] = $employee;

            $contract = $employee['contracts'][$collection->contract_id];
            $contract = $this->setDefaultAmount($contract);
            $contract['amount_price_contract'] += $amount_price_contract;
            $contract['amount_sell_price'] += $amount_sell_price;
            $contract['amount_net_price'] += $amount_net_price;
            $contract['amount_import_price'] += $amount_import_price;
            $contract['diff'] += $diff;
            $contract['profit_loss'] += $profit_loss;

            $departments[$collection->department_id]['employees'][$collection->employee_id]['contracts'][$collection->contract_id] = $contract;
            $order = $orders[$collection->department_id]['employees'][$collection->employee_id]['contracts'][$collection->contract_id]['products'][$collection->product_id];
            $product = [
                'index' => $order['index'] ?? 0,
                'name' => $collection->name,
                'code' => $collection->code,
                'unit_name' => $collection->unit_name,
                'qty' => $collection->qty,
                'price_contract' => $price_after_extra,
                'sell_price' => $sell_price,
                'net_price' => $net_price,
                'import_price' => $import_price,
                'amount_price_contract' => $amount_price_contract,
                'amount_sell_price' => $amount_sell_price,
                'amount_net_price' => $amount_net_price,
                'amount_import_price' => $amount_import_price,
                'diff' => $diff,
                'profit_loss' => $profit_loss,
            ];
            $departments[$collection->department_id]['employees'][$collection->employee_id]['contracts'][$collection->contract_id]['products'][] = $product;
        }

        foreach ($departments as $key => $department) {
            foreach ($department['employees'] as $key1 => $employee) {
                $departments[$key]['employees'][$key1]['contracts'] = array_values($employee['contracts']);
            }
            $departments[$key]['employees'] = array_values($departments[$key]['employees']);
        }

        return collect(array_values($departments));
    }

    public function getTotal($request, $collections)
    {
        $summary = $this->setDefaultAmount([]);
        $orders = [];
        foreach ($collections as $key => $collection) {
            if (!isset($orders[$collection->department_id])) {
                $orders[$collection->department_id] = ['index' => count($orders) + 1, 'employees' => []];
            };
            $employees = $orders[$collection->department_id]['employees'];
            if (!isset($employees[$collection->employee_id])) {
                $employees[$collection->employee_id] = ['index' => count($employees) + 1, 'contracts' => []];
            }
            $orders[$collection->department_id]['employees'] = $employees;
            $contracts = $employees[$collection->employee_id]['contracts'];
            if (!isset($contracts[$collection->contract_id])) {
                $contracts[$collection->contract_id] = ['index' => count($contracts) + 1, 'products' => []];
            }
            $orders[$collection->department_id]['employees'][$collection->employee_id]['contracts'] = $contracts;
            $products = $contracts[$collection->contract_id]['products'];
            if (!isset($products[$collection->product_id])) {
                $products[$collection->product_id] = ['index' => count($products) + 1];
            }
            $orders[$collection->department_id]['employees'][$collection->employee_id]['contracts'][$collection->contract_id]['products'] = $products;

            $discount_of_price = 0;
            $price_after_extra = $collection->price + $collection->value_extra;
            if ($price_after_extra > 0) {
                if ($collection->object_type == 'product') {
                    $discount_value = $price_after_extra - $collection->allocated_price;
                } else {
                    $discount_value = $collection->discount_value;
                }
                $discount_of_price = ($collection->price / $price_after_extra) * ($discount_value);
            }

            $sell_price = $collection->price - $discount_of_price;
            if ($collection->object_type == 'product') {
                $net_price = $collection->price - ($collection->price * ($collection->sale_max_percent ?? 0) / 100);
                $import_price = $collection->import_price ?? 0;
                if ($import_price == 0) $import_price = $collection->cost_price ?? 0;
            } else {
                $net_price = $collection->price - ($collection->price * ($collection->sale_max_percent ?? 0) / 100);
                $import_price = $collection->price * ($collection->rate_value_capital ?? 0) / 100;
            }

            $amount_price_contract = $price_after_extra * $collection->qty;
            $amount_sell_price = $sell_price * $collection->qty;
            $amount_net_price = $net_price * $collection->qty;
            $amount_import_price = $import_price * $collection->qty;
            $diff = ($sell_price - $net_price) * $collection->qty;
            $profit_loss = ($sell_price - $import_price) * $collection->qty;

            if ($request->target == 1) {
                if ($profit_loss < 0) {
                    $collections->forget($key);
                    continue;
                }
            }

            if ($request->target == 2) {
                if ($profit_loss > 0) {
                    $collections->forget($key);
                    continue;
                }
            }

            $summary['amount_price_contract'] += $amount_price_contract;
            $summary['amount_sell_price'] += $amount_sell_price;
            $summary['amount_net_price'] += $amount_net_price;
            $summary['amount_import_price'] += $amount_import_price;
            $summary['diff'] += $diff;
            $summary['profit_loss'] += $profit_loss;
        }

        return [$summary, $orders, $collections];
    }

    public function setDefaultAmount($object)
    {
        $arr = [
            'amount_price_contract',
            'amount_sell_price',
            'amount_net_price',
            'amount_import_price',
            'diff',
            'profit_loss'
        ];
        foreach ($arr as $key) {
            if (!isset($object[$key])) {
                $object[$key] = 0;
            }
        }
        return $object;
    }

    public static function getTable($data)
    {
        // dd($data);
        $types = Product::PRODUCT_TYPES;
        $types['service'] = 'Dịch vụ';
        $rows = '';
        if (isset($data['contract'])) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>1</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" colspan="10"><b>'. str_replace('&', ' &amp; ', $data['contract']['code']). '</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (self::getTotalRevenueContract($data['contract']['data']) != 0 ? formatCurrency(self::getTotalRevenueContract($data['contract']['data'])) : '-') .'</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (self::getTotalRevenueNet($data['contract']['data']) != 0 ? formatCurrency(self::getTotalRevenueNet($data['contract']['data'])) : '-') .'</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (self::getTotalRevenueStandard($data['contract']['data']) != 0 ? formatCurrency(self::getTotalRevenueStandard($data['contract']['data'])) : '-') .'</b></td>';
            $rows .= '</tr>';
            if (isset($data['contract']['data']) && count($data['contract']['data']) > 0) {
                foreach ($data['contract']['data'] as $index => $item) {
                    $rows .= '<tr>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">1.'. ($index + 1) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. str_replace('&', ' &amp; ', $item['object_name'] ) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. str_replace('&', ' &amp; ', $item['object_code'] ) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. str_replace('&', ' &amp; ', $item['unit_name'] ) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'.( $item['product_type'] != '' ? str_replace('&', ' &amp; ', $types[$item['product_type']] ) : '' ).'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. ($item['price'] != 0 ? formatCurrency($item['price']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. ($item['net_price'] != 0 ? formatCurrency($item['net_price']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. ($item['price_type_coefficient'] != 0 ? formatCurrency($item['price_type_coefficient']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. ($item['product_type_coefficient'] != 0 ? formatCurrency($item['product_type_coefficient']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. ($item['standard_price'] != 0 ? formatCurrency($item['standard_price']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. ($item['qty'] != 0 ? formatCurrency($item['qty']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. (self::getAmount($item['revenue_contract'])) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. (self::getAmount($item['revenue_net'])) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. (self::getAmount($item['revenue_standard'])) .'</td>';
                    $rows .= '</tr>';
                }
            }
        }

        if (isset($data['addition_annexs']) && count($data['addition_annexs']) > 0) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>2</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" colspan="13"><b>PL bổ sung</b></td>';
            $rows .= '</tr>';

            foreach ($data['addition_annexs'] as $key => $contract) {
                $rows .= '<tr>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>2.'. ($key + 1) .'</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" colspan="10"><b>'. str_replace('&', ' &amp; ', $contract['code']). '</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (self::getTotalRevenueContract($contract['data']) != 0 ? formatCurrency(self::getTotalRevenueContract($contract['data'])) : '-') .'</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (self::getTotalRevenueNet($contract['data']) != 0 ? formatCurrency(self::getTotalRevenueNet($contract['data'])) : '-') .'</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (self::getTotalRevenueStandard($contract['data']) != 0 ? formatCurrency(self::getTotalRevenueStandard($contract['data'])) : '-') .'</b></td>';
                $rows .= '</tr>';

                foreach ($contract['data'] as $index => $item) {
                    $rows .= '<tr>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">2.'. ($key + 1) .'.'. ($index + 1) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. str_replace('&', ' &amp; ', $item['object_name'] ) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. str_replace('&', ' &amp; ', $item['object_code'] ) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. str_replace('&', ' &amp; ', $item['unit_name'] ) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'.( $item['product_type'] != '' ? str_replace('&', ' &amp; ', $types[$item['product_type']] ) : '' ).'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. ($item['price'] != 0 ? formatCurrency($item['price']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. ($item['net_price'] != 0 ? formatCurrency($item['net_price']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. ($item['price_type_coefficient'] != 0 ? formatCurrency($item['price_type_coefficient']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. ($item['product_type_coefficient'] != 0 ? formatCurrency($item['product_type_coefficient']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. ($item['standard_price'] != 0 ? formatCurrency($item['standard_price']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. ($item['qty'] != 0 ? formatCurrency($item['qty']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. (self::getAmount($item['revenue_contract'])) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. (self::getAmount($item['revenue_net'])) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. (self::getAmount($item['revenue_standard'])) .'</td>';
                    $rows .= '</tr>';
                }
            }
        }

        if (isset($data['annexs']) && count($data['annexs']) > 0) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>3</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" colspan="13"><b>PL giảm</b></td>';
            $rows .= '</tr>';
            foreach ($data['annexs'] as $key => $contract) {
                $rows .= '<tr>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>3.'. ($key + 1) .'</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" colspan="10"><b>'. str_replace('&', ' &amp; ', $contract['code']). '</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (self::getTotalRevenueContract($contract['data']) != 0 ? formatCurrency(self::getTotalRevenueContract($contract['data'])) : '-') .'</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (self::getTotalRevenueNet($contract['data']) != 0 ? formatCurrency(self::getTotalRevenueNet($contract['data'])) : '-') .'</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (self::getTotalRevenueStandard($contract['data']) != 0 ? formatCurrency(self::getTotalRevenueStandard($contract['data'])) : '-') .'</b></td>';
                $rows .= '</tr>';
                foreach ($contract['data'] as $index => $item) {
                    $rows .= '<tr>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">3.'. ($key + 1) .'.'. ($index + 1) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. str_replace('&', ' &amp; ', $item['object_name'] ) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. str_replace('&', ' &amp; ', $item['object_code'] ) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. str_replace('&', ' &amp; ', $item['unit_name'] ) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'.( $item['product_type'] != '' ? str_replace('&', ' &amp; ', $types[$item['product_type']] ) : '' ).'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. ($item['price'] != 0 ? formatCurrency($item['price']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. ($item['net_price'] != 0 ? formatCurrency($item['net_price']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. ($item['price_type_coefficient'] != 0 ? formatCurrency($item['price_type_coefficient']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. ($item['product_type_coefficient'] != 0 ? formatCurrency($item['product_type_coefficient']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. ($item['standard_price'] != 0 ? formatCurrency($item['standard_price']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. ($item['qty'] != 0 ? formatCurrency($item['qty']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. (self::getAmount($item['revenue_contract'])) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. (self::getAmount($item['revenue_net'])) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. (self::getAmount($item['revenue_standard'])) .'</td>';
                    $rows .= '</tr>';
                }
            }
        }

        if (isset($data['returns']) && count($data['returns']) > 0) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>4</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" colspan="13"><b>Nhập trả lại</b></td>';
            $rows .= '</tr>';
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>4.1</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" colspan="10"><b>'. str_replace('&', ' &amp; ', $data['returns']['code']). '</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (self::getTotalRevenueContract($data['returns']['data']) != 0 ? formatCurrency(self::getTotalRevenueContract($data['returns']['data'])) : '-') .'</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (self::getTotalRevenueNet($data['returns']['data']) != 0 ? formatCurrency(self::getTotalRevenueNet($data['returns']['data'])) : '-') .'</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (self::getTotalRevenueStandard($data['returns']['data']) != 0 ? formatCurrency(self::getTotalRevenueStandard($data['returns']['data'])) : '-') .'</b></td>';
            $rows .= '</tr>';
            foreach ($data['returns']['data'] as $index => $item) {
                $rows .= '<tr>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">4.1'. ($index + 1) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. str_replace('&', ' &amp; ', $item['object_name'] ) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. str_replace('&', ' &amp; ', $item['object_code'] ) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. str_replace('&', ' &amp; ', $item['unit_name'] ) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'.( $item['product_type'] != '' ? str_replace('&', ' &amp; ', $types[$item['product_type']] ) : '' ).'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. ($item['price'] != 0 ? formatCurrency($item['price']) : '-') .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. ($item['net_price'] != 0 ? formatCurrency($item['net_price']) : '-') .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. ($item['price_type_coefficient'] != 0 ? formatCurrency($item['price_type_coefficient']) : '-') .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. ($item['product_type_coefficient'] != 0 ? formatCurrency($item['product_type_coefficient']) : '-') .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. ($item['standard_price'] != 0 ? formatCurrency($item['standard_price']) : '-') .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. ($item['qty'] != 0 ? formatCurrency($item['qty']) : '-') .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. (self::getAmount($item['revenue_contract'])) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. (self::getAmount($item['revenue_net'])) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right;'.($item['object_type'] == 'spa' ? 'color: #e74c3c' : '').'">'. (self::getAmount($item['revenue_standard'])) .'</td>';
                $rows .= '</tr>';
            }
        }

        $sum_revenue_contract = self::getTotalRevenueContract($data['contract']['data'] ?? []) + self::getTotalRevenueContract($data['returns']['data'] ?? []);

        $sum_revenue_contract += collect($data['addition_annexs'])->reduce(function($acc, $cur) {
            return $acc + self::getTotalRevenueContract($cur['data'] ?? []);
        }, 0);

        $sum_revenue_contract += collect($data['annexs'])->reduce(function($acc, $cur) {
            return $acc + self::getTotalRevenueContract($cur['data'] ?? []);
        }, 0);

        $sum_revenue_net = self::getTotalRevenueNet($data['contract']['data'] ?? []) + self::getTotalRevenueNet($data['returns']['data'] ?? []);

        $sum_revenue_net += collect($data['addition_annexs'])->reduce(function($acc, $cur) {
            return $acc + self::getTotalRevenueNet($cur['data'] ?? []);
        }, 0);

        $sum_revenue_net += collect($data['annexs'])->reduce(function($acc, $cur) {
            return $acc + self::getTotalRevenueNet($cur['data'] ?? []);
        }, 0);

        $sum_revenue_standard = self::getTotalRevenueStandard($data['contract']['data'] ?? []) + self::getTotalRevenueStandard($data['returns']['data'] ?? []);

        $sum_revenue_standard += collect($data['addition_annexs'])->reduce(function($acc, $cur) {
            return $acc + self::getTotalRevenueStandard($cur['data'] ?? []);
        }, 0);

        $sum_revenue_standard += collect($data['annexs'])->reduce(function($acc, $cur) {
            return $acc + self::getTotalRevenueStandard($cur['data'] ?? []);
        }, 0);

        $result = '<table style="width: 100%; table-layout: auto; font-size: 13px;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 50px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 320px"><b>Tên hàng/Dịch vụ</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 180px"><b>Mã hàng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 90px"><b>ĐVT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 180px"><b>Tính chất hàng hóa</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 90px"><b>Đơn giá bán</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 90px"><b>Đơn giá net</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 50px"><b>Hệ số quy đổi giá bán</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 50px"><b>Hệ số quy đổi tính chất hàng hóa</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 90px"><b>Đơn giá tính DS tiêu chuẩn</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 50px"><b>Số lượng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 90px"><b>Doanh số theo hợp đồng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 90px"><b>Doanh số net</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 90px"><b>Doanh số tiêu chuẩn</b></td>
                </tr>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center" colspan="11"><b>TỔNG CỘNG</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($sum_revenue_contract) != 0 ? formatCurrency($sum_revenue_contract) : '-') .'</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($sum_revenue_net) != 0 ? formatCurrency($sum_revenue_net) : '-') .'</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($sum_revenue_standard) != 0 ? formatCurrency($sum_revenue_standard) : '-') .'</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public static function getTotalRevenueContract($data)
    {
        $data = collect($data);
        return $data->reduce(function($acc, $cur) {
            if ($cur['object_name'] == 'Chi phí dự phòng') {
                return $acc - ($cur['revenue_contract']);
            }
            return $acc + ($cur['revenue_contract']);
        }, 0);

    }

    public static function getTotalRevenueNet($data)
    {
        $data = collect($data);
        return $data->reduce(function($acc, $cur) {
            if ($cur['object_name'] == 'Chi phí dự phòng') {
                return $acc - ($cur['revenue_net']);
            }
            return $acc + ($cur['revenue_net']);
        }, 0);
    }

    public static function getTotalRevenueStandard($data)
    {
        $data = collect($data);
        return $data->reduce(function($acc, $cur) {
            if ($cur['object_name'] == 'Chi phí dự phòng') {
                return $acc - ($cur['revenue_standard']);
            }
            return $acc + ($cur['revenue_standard']);
        }, 0);
    }

    public static function getAmount($amount)
    {
        if (!isset($amount) || $amount == 0) return '-';
        if ($amount < 0) {
            return '(' . number_format(abs($amount)) . ')';
        }

        return number_format(abs($amount));
    }
}
