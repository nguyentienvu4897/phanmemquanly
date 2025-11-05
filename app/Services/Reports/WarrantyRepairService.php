<?php
namespace App\Services\Reports;

use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\BillCommissionSettlementQuarter;
use App\Model\Accounting\ClosingEntry;
use App\Model\Accounting\Work;
use App\Model\Common\Company;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceContractExtendProduct;
use App\Model\Customers\WrServiceContractExtendProductService;
use App\Model\Customers\WrServiceContractExtendProductServiceItem;
use App\Model\Customers\WrServiceContractProduct;
use App\Model\Customers\WrServiceContractProductItem;
use App\Model\Customers\WrServiceContractProductService;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\Sale\EquipmentOld;
use App\Model\Sale\ExternalEquipment;
use App\Model\Sale\Firm\Contract\FirmContract;
use Illuminate\Support\Facades\DB;

class WarrantyRepairService
{

    public function getData($request, $permissions = [], $type = '')
    {
        // warranty_repair
        $query_products = WrServiceContractProduct::from('wr_service_contract_products as wp')->where('wp.assign_qty', '>', 0)->whereNotNull('wp.serial')->groupBy('wp.id');

        $query_products = $query_products->leftJoin('products as p', 'p.id', '=', 'wp.product_id')
            ->leftJoin('groups as pg', 'pg.id', '=', 'p.group_id')
            ->leftJoin('brands as pb', 'pb.id', '=', 'p.brand_id')
            ->leftJoin('manufactures as pm', 'pm.id', '=', 'p.manufacture_id')
            ->leftJoin('wr_service_contracts as wr', 'wr.id', '=', 'wp.wr_service_contract_id')
            ->leftJoin('customers as c', 'c.id', '=', 'wr.customer_id')
            ->join('customer_has_groups as chg', 'c.id', '=', 'chg.customer_id')
            ->join('customer_groups as cg', 'cg.id', '=', 'chg.customer_group_id')
            ->leftJoin('provinces as cp', 'cp.id', '=', 'c.province_id' );

        $sub_query_item = WrServiceContractProductItem::query()
            ->select(
                'wr_service_contract_id',
                'wr_service_contract_product_id',
                DB::raw('SUM(amount_after_extra) as amount_after_extra'),
                DB::raw('SUM(amount_after_discount) as amount_after_discount'),
                )
            ->groupBy('wr_service_contract_product_id');

        $sub_query_service = WrServiceContractProductService::query()
            ->select(
                'wr_service_contract_id',
                'wr_service_contract_product_id',
                DB::raw('SUM(amount_after_extra) as amount_after_extra'),
                DB::raw('SUM(amount_after_discount) as amount_after_discount'),
                )
            ->groupBy('wr_service_contract_product_id');

        $sub_union = $sub_query_item->unionAll($sub_query_service);

        $query_products = $query_products->leftJoinSub($sub_union, 'wr_item', function ($join) {
            $join->on('wr_item.wr_service_contract_product_id', '=', 'wp.id');
        });

        $query_products = $query_products->select(
                'p.name as product_name',
                'p.code as product_code',
                'pg.id as product_group_id',
                'pg.name as product_group_name',
                'pb.id as brand_id',
                'pb.name as brand_name',
                'pm.id as manufacture_id',
                'pm.name as manufacture_name',
                'c.id as customer_id',
                'c.fullname as customer_name',
                'c.mobile as customer_mobile',
                'cg.id as customer_group_id',
                'cg.name as customer_group_name',
                'cp.id as customer_province_id',
                'cp.name as customer_province_name',
                'wr.company_id as company_id',
                'wr.department_id as department_id',
                'wr.created_by as employee_id',
                'wr.updated_at as updated_at',
                'wr.code as code',
                'wp.product_id as product_id',
                'wp.product_no_sale_name as product_no_sale_name',
                'wp.type as product_type',
                'wp.serial as product_serial',
                DB::raw('"warranty_repair" as type'),
                DB::raw("
                    (SUM(CASE WHEN wp.handle_type = 0
                    THEN wp.assign_qty
                    ELSE 0 END)) as warranty_qty"),
                DB::raw("
                    (SUM(CASE WHEN wp.handle_type = 0
                    THEN wp.amount_after_extra
                    ELSE 0 END)
                    + COALESCE(SUM(CASE WHEN wp.handle_type = 0
                    THEN wr_item.amount_after_extra
                    ELSE 0 END), 0)) as warranty_amount_after_extra"),
                DB::raw("
                    (SUM(CASE WHEN wp.handle_type = 1
                    THEN wp.assign_qty
                    ELSE 0 END)) as repair_qty"),
                DB::raw("
                    (SUM(CASE WHEN wp.handle_type = 1
                    THEN wp.amount_after_discount
                    ELSE 0 END)
                    + COALESCE(SUM(CASE WHEN wp.handle_type = 1
                    THEN wr_item.amount_after_discount
                    ELSE 0 END), 0)) as repair_amount_after_discount"),
                DB::raw("0 as extend_qty"),
                DB::raw("0 as extend_amount_after_discount"),
            );

        // extend_products
        $query_extends = WrServiceContractExtendProduct::from('wr_service_contract_extend_products as wep')
            ->whereNotNull('wep.serial')
            ->whereExists(function($q) {
                $q->from('wr_service_contract_extend_product_services as wep_service')
                    ->whereRaw('wep.id = wep_service.wr_service_contract_extend_product_id')
                    ->where('assign_qty', '>', 0);
            })->groupBy('wep.id');
        $query_extends = $query_extends->leftJoin('products as p', 'p.id', '=', 'wep.product_id')
            ->leftJoin('groups as pg', 'pg.id', '=', 'p.group_id')
            ->leftJoin('brands as pb', 'pb.id', '=', 'p.brand_id')
            ->leftJoin('manufactures as pm', 'pm.id', '=', 'p.manufacture_id')
            ->leftJoin('wr_service_contracts as wr', 'wr.id', '=', 'wep.wr_service_contract_id')
            ->leftJoin('customers as c', 'c.id', '=', 'wr.customer_id')
            ->join('customer_has_groups as chg', 'c.id', '=', 'chg.customer_id')
            ->join('customer_groups as cg', 'cg.id', '=', 'chg.customer_group_id')
            ->leftJoin('provinces as cp', 'cp.id', '=', 'c.province_id' );

        $sub_query_extend_item = WrServiceContractExtendProductServiceItem::query()
        ->select(
            'wr_service_contract_id',
            'wr_service_contract_extend_product_service_id',
            DB::raw('SUM(amount_after_extra) as item_amount_after_extra'),
            DB::raw('SUM(amount_after_discount) as item_amount_after_discount'),
        );

        $sub_query_extend_service = WrServiceContractExtendProductService::from('wr_service_contract_extend_product_services as wr_s')
            ->leftJoinSub($sub_query_extend_item, 'wep_item', function ($join) {
                $join->on('wep_item.wr_service_contract_extend_product_service_id', '=', 'wr_s.id');
            })
            ->select(
                'wr_s.id',
                'wr_s.wr_service_contract_id',
                'wr_s.wr_service_contract_extend_product_id',
                'wr_s.amount_after_extra',
                'wr_s.amount_after_discount',
                DB::raw("SUM(item_amount_after_extra) as service_amount_after_extra"),
                DB::raw("SUM(item_amount_after_discount) as service_amount_after_discount"),
                )
            ->groupBy('wr_service_contract_extend_product_id');

        $query_extends = $query_extends->leftJoinSub($sub_query_extend_service, 'wep_service', function ($join) {
            $join->on('wep_service.wr_service_contract_extend_product_id', '=', 'wep.id');
        });

        $query_extends = $query_extends->select(
            'p.name as product_name',
            'p.code as product_code',
            'pg.id as product_group_id',
            'pg.name as product_group_name',
            'pb.id as brand_id',
            'pb.name as brand_name',
            'pm.id as manufacture_id',
            'pm.name as manufacture_name',
            'c.id as customer_id',
            'c.fullname as customer_name',
            'c.mobile as customer_mobile',
            'cg.id as customer_group_id',
            'cg.name as customer_group_name',
            'cp.id as customer_province_id',
            'cp.name as customer_province_name',
            'wr.company_id as company_id',
            'wr.department_id as department_id',
            'wr.created_by as employee_id',
            'wr.updated_at as updated_at',
            'wr.code as code',
            'wep.product_id as product_id',
            DB::raw('"extend_product" as type'),
            DB::raw("'' as product_no_sale_name"),
            'wep.type as product_type',
            'wep.serial as product_serial',
            DB::raw("SUM(0) as warranty_qty"),
            DB::raw("SUM(0) as warranty_amount_after_extra"),
            DB::raw("SUM(0) as repair_qty"),
            DB::raw("SUM(0) as repair_amount_after_discount"),
            DB::raw("1 as extend_qty"),
            DB::raw("SUM(wep_service.amount_after_discount) as extend_amount_after_discount"),
        );

        // dd($query_extends->limit(10)->get());

        $query = $query_products->union($query_extends)->groupBy('product_serial')->get();
        // $query = $query_products->union($query_extends)->get();
        // dd($query->where('extend_qty', '>', 0));
        if (!empty($request->date_from)) {
            $query = $query->where('updated_at', '>=', $request->date_from);
        }
        if (!empty($request->date_to)) {
            $query = $query->where('updated_at', '<', addDay($request->date_to));
            // dd($request->date_from, $request->date_to, $query);
        }


        $user = auth()->user();
        if (isset($permissions['is_all_company']) && $permissions['is_all_company']) {
        } else if (isset($permissions['is_company']) && $permissions['is_company']) {
            $query = $query->where('company_id', $user->info->company_id);
        } else if (isset($permissions['is_department']) && $permissions['is_department']) {
            $query = $query->where('department_id', $user->info->department_id);
        } else if (isset($permissions['is_part']) && $permissions['is_part']) {
            $query = $query->where('part_id', $user->info->part_id);
        } else {
            $query = $query->where('employee_id', $user->id);
        }

        if ($request->company_id || $request->department_id || $request->part_id) {
            if ($request->company_id) {
                $query = $query->where('company_id', $request->company_id);
            }
            if ($request->department_id) {
                $query = $query->where('department_id', $request->department_id);
            }
            if ($request->part_id) {
                $query = $query->where('part_id', $request->part_id);
            }
        }
        if ($request->employee_id) {
            $query = $query->where('employee_id', $request->employee_id);
        }
        if ($request->customer_id) {
            $query = $query->where('customer_id', $request->customer_id);
        }
        if ($request->province_ids) {
            $query = $query->whereIn('customer_province_id', $request->province_ids);
        }
        if ($request->customer_groups) {
            $query = $query->whereIn('customer_group_id', $request->customer_groups);
        }
        if ($request->manufacture_ids) {
            $query = $query->whereIn('manufacture_id', $request->manufacture_ids);
        }
        if ($request->brand_ids) {
            $query = $query->whereIn('brand_id', $request->brand_ids);
        }
        if ($request->group_ids) {
            $query = $query->whereIn('product_group_id', $request->group_ids);
        }
        if ($request->product) {
            $query = $query->where('product_id', $request->product['id']);
        }

        $groupedCollection = collect();
        if ($request->type == 1) {
            foreach ($query as $item) {
                $groupQuery = clone $query;
                $groupQuery = $groupQuery->where('manufacture_id', $item->manufacture_id);
                $group = $groupedCollection->firstWhere('group_id', $item->manufacture_id);
                if ($group) {
                    $group['products'] = $groupQuery->values();
                } else {
                    $newGroup = [
                        'group_id' => $item->manufacture_id,
                        'group_name' => $item->manufacture_name,
                        'products' => $groupQuery->values(),
                    ];
                    $groupedCollection->push($newGroup);
                }
            }
        }
        if ($request->type == 2) {
            foreach ($query as $item) {
                $groupQuery = clone $query;
                $groupQuery = $groupQuery->where('brand_id', $item->brand_id);
                $group = $groupedCollection->firstWhere('group_id', $item->brand_id);
                if ($group) {
                    $group['products'] = $groupQuery->values();
                } else {
                    $newGroup = [
                        'group_id' => $item->brand_id,
                        'group_name' => $item->brand_name,
                        'products' => $groupQuery->values(),
                    ];
                    $groupedCollection->push($newGroup);
                }
            }
        }
        if ($request->type == 3) {
            foreach ($query as $item) {
                $groupQuery = clone $query;
                $groupQuery = $groupQuery->where('product_group_id', $item->product_group_id);
                $group = $groupedCollection->firstWhere('group_id', $item->product_group_id);
                if ($group) {
                    $group['products'] = $groupQuery->values();
                } else {
                    $newGroup = [
                        'group_id' => $item->product_group_id,
                        'group_name' => $item->product_group_name,
                        'products' => $groupQuery->values(),
                    ];
                    $groupedCollection->push($newGroup);
                }
            }
        }
        if ($request->type == 4) {
            foreach ($query as $item) {
                $groupQuery = clone $query;
                $groupQuery = $groupQuery->where('customer_province_id', $item->customer_province_id);
                $group = $groupedCollection->firstWhere('group_id', $item->customer_province_id);
                if ($group) {
                    $group['products'] = $groupQuery->values();
                } else {
                    $newGroup = [
                        'group_id' => $item->customer_province_id,
                        'group_name' => $item->customer_province_name,
                        'products' => $groupQuery->values(),
                    ];
                    $groupedCollection->push($newGroup);
                }
            }
        }
        if ($request->type == 5) {
            foreach ($query as $item) {
                $groupQuery = clone $query;
                $groupQuery = $groupQuery->where('customer_group_id', $item->customer_group_id);
                $group = $groupedCollection->firstWhere('group_id', $item->customer_group_id);
                if ($group) {
                    $group['products'] = $groupQuery->values();
                } else {
                    $newGroup = [
                        'group_id' => $item->customer_group_id,
                        'group_name' => $item->customer_group_name,
                        'products' => $groupQuery->values(),
                    ];
                    $groupedCollection->push($newGroup);
                }
            }
        }
        if ($request->type == 6) {
            foreach ($query as $item) {
                $groupQuery = clone $query;
                $groupQuery = $groupQuery->where('customer_id', $item->customer_id);
                $group = $groupedCollection->firstWhere('group_id', $item->customer_id);
                if ($group) {
                    $group['products'] = $groupQuery->values();
                } else {
                    $newGroup = [
                        'group_id' => $item->customer_id,
                        'group_name' => $item->customer_name,
                        'products' => $groupQuery->values(),
                    ];
                    $groupedCollection->push($newGroup);
                }
            }
        }

        return $groupedCollection;
    }

    public function getDataByCustomer($request, $permissions = [], $type = '')
    {
        // warranty_repair
        $query_products = WrServiceContractProduct::from('wr_service_contract_products as wp')->where('wp.assign_qty', '>', 0)->whereNotNull('wp.serial')->groupBy('wp.id');

        $query_products = $query_products->leftJoin('wr_service_contracts as wr', 'wr.id', '=', 'wp.wr_service_contract_id');

        $sub_query_item = WrServiceContractProductItem::query()
            ->select(
                'wr_service_contract_id',
                'wr_service_contract_product_id',
                DB::raw('SUM(amount_after_extra) as amount_after_extra'),
                DB::raw('SUM(amount_after_discount) as amount_after_discount'),
                )
            ->groupBy('wr_service_contract_product_id');

        $sub_query_service = WrServiceContractProductService::query()
            ->select(
                'wr_service_contract_id',
                'wr_service_contract_product_id',
                DB::raw('SUM(amount_after_extra) as amount_after_extra'),
                DB::raw('SUM(amount_after_discount) as amount_after_discount'),
                )
            ->groupBy('wr_service_contract_product_id');

        $sub_union = $sub_query_item->unionAll($sub_query_service);

        $query_products = $query_products->leftJoinSub($sub_union, 'wr_item', function ($join) {
            $join->on('wr_item.wr_service_contract_product_id', '=', 'wp.id');
        });

        $query_products = $query_products->select(
                'wp.product_id as product_id',
                'wp.product_name as product_name',
                'wp.type as product_type',
                'wp.serial as product_serial',
                'wr.customer_id as customer_id',
                'wr.customer_name as customer_name',
                'wr.customer_code as customer_code',
                'wr.company_id as company_id',
                'wr.department_id as department_id',
                'wr.created_by as employee_id',
                'wr.created_at as created_at',
                DB::raw('"warranty_repair" as type'),
                DB::raw("
                    (SUM(CASE WHEN wp.handle_type = 1
                    THEN wp.assign_qty
                    ELSE 0 END)) as repair_qty"),
                DB::raw("
                    (SUM(CASE WHEN wp.handle_type = 1
                    THEN wp.amount_after_discount
                    ELSE 0 END)
                    + COALESCE(SUM(wr_item.amount_after_discount), 0)) as repair_amount_after_discount "),
                DB::raw("SUM(0) as extend_qty"),
                DB::raw("SUM(0) as extend_amount_after_discount"),
            );

        // extend_products
        $query_extends = WrServiceContractExtendProduct::from('wr_service_contract_extend_products as wep')
            ->whereNotNull('wep.serial')
            ->whereExists(function($q) {
                $q->from('wr_service_contract_extend_product_services as wep_service')
                    ->whereRaw('wep.id = wep_service.wr_service_contract_extend_product_id')
                    ->where('assign_qty', '>', 0);
            })->groupBy('wep.id');
        $query_extends = $query_extends->leftJoin('wr_service_contracts as wr', 'wr.id', '=', 'wep.wr_service_contract_id');

        $sub_query_extend_item = WrServiceContractExtendProductServiceItem::query()
        ->select(
            'wr_service_contract_id',
            'wr_service_contract_extend_product_service_id',
            DB::raw('SUM(amount_after_extra) as item_amount_after_extra'),
            DB::raw('SUM(amount_after_discount) as item_amount_after_discount'),
        );

        $sub_query_extend_service = WrServiceContractExtendProductService::from('wr_service_contract_extend_product_services as wr_s')
            ->leftJoinSub($sub_query_extend_item, 'wep_item', function ($join) {
                $join->on('wep_item.wr_service_contract_extend_product_service_id', '=', 'wr_s.id');
            })
            ->select(
                'wr_s.id',
                'wr_s.wr_service_contract_id',
                'wr_s.wr_service_contract_extend_product_id',
                'wr_s.amount_after_extra',
                'wr_s.amount_after_discount',
                DB::raw("SUM(item_amount_after_extra) as service_amount_after_extra"),
                DB::raw("SUM(item_amount_after_discount) as service_amount_after_discount"),
                )
            ->groupBy('wr_service_contract_extend_product_id');

        $query_extends = $query_extends->leftJoinSub($sub_query_extend_service, 'wep_service', function ($join) {
            $join->on('wep_service.wr_service_contract_extend_product_id', '=', 'wep.id');
        });

        $query_extends = $query_extends->select(
            'wep.product_id as product_id',
            'wep.product_name as product_name',
            'wep.type as product_type',
            'wep.serial as product_serial',
            'wr.customer_id as customer_id',
            'wr.customer_name as customer_name',
            'wr.customer_code as customer_code',
            'wr.company_id as company_id',
            'wr.department_id as department_id',
            'wr.created_by as employee_id',
            'wr.created_at as created_at',
            DB::raw('"extend_product" as type'),
            DB::raw("SUM(0) as repair_qty"),
            DB::raw("SUM(0) as repair_amount_after_discount"),
            DB::raw("SUM(1) as extend_qty"),
            DB::raw("SUM(wep_service.amount_after_discount) as extend_amount_after_discount"),
        );

        $query = $query_products->union($query_extends)->get();

        if (!empty($request->date_from)) {
            $query = $query->where('created_at', '>=', $request->date_from);
        }
        if (!empty($request->date_to)) {
            $query = $query->where('created_at', '<=', $request->date_to);
        }

        $user = auth()->user();
        if (isset($permissions['is_all_company']) && $permissions['is_all_company']) {
        } else if (isset($permissions['is_company']) && $permissions['is_company']) {
            $query = $query->where('wr.company_id', $user->info->company_id);
        } else if (isset($permissions['is_department']) && $permissions['is_department']) {
            $query = $query->where('wr.department_id', $user->info->department_id);
        } else if (isset($permissions['is_part']) && $permissions['is_part']) {
            $query = $query->where('wr.part_id', $user->info->part_id);
        } else {
            $query = $query->where('employee_id', $user->id);
        }

        if ($request->company_id || $request->department_id || $request->part_id) {
            if ($request->company_id) {
                $query = $query->where('wr.company_id', $request->company_id);
            }
            if ($request->department_id) {
                $query = $query->where('wr.department_id', $request->department_id);
            }
            if ($request->part_id) {
                $query = $query->where('wr.part_id', $request->part_id);
            }
        }

        $groupedCollection = collect();
        if (!empty($request->customer_id)) {
            $query = $query->where('customer_id', $request->customer_id);

            foreach ($query as $item) {
                $group = $groupedCollection->firstWhere('group_id', $item->customer_id);
                if ($group) {
                    $group['products'] = $query->values();
                } else {
                    $newGroup = [
                        'group_id' => $item->customer_id,
                        'group_name' => $item->customer_name,
                        'group_code' => $item->customer_code,
                        'products' => $query->values(),
                    ];
                    $groupedCollection->push($newGroup);
                }
            }
        }

        return $groupedCollection;
    }

    public function render($data, $type)
    {
        $newCollection = collect();
        foreach ($data as $index => $group) {
            $warranty_qty = 0;
            $repair_qty = 0;
            $extend_qty = 0;
            $warranty_amount_after_extra = 0;
            $repair_amount_after_discount = 0;
            $extend_amount_after_discount = 0;
            $products = [];
            $product_index = 1;
            foreach ($group['products'] as $key => $product) {
                if ($product->type == 'warranty_repair') {
                    $existingProduct = collect($products)->where('product_id', $product->product_id)->where('product_serial', $product->product_serial)->where('type', 'warranty_repair')->first();
                } else {
                    $existingProduct = collect($products)->where('product_id', $product->product_id)->where('product_serial', $product->product_serial)->where('type', 'extend_product')->first();
                }

                if ($existingProduct) {
                    if ($existingProduct->product_serial == $product->product_serial) {
                        $existingProduct->warranty_qty = $product->warranty_qty;
                        $existingProduct->repair_qty = $product->repair_qty;
                        $existingProduct->extend_qty = $product->extend_qty;
                    } else {
                        $existingProduct->warranty_qty += $product->warranty_qty ?? 0;
                        $existingProduct->repair_qty += $product->repair_qty ?? 0;
                        $existingProduct->extend_qty += $product->extend_qty ?? 0;
                    }

                    $existingProduct->warranty_amount_after_extra += $product->warranty_amount_after_extra ?? 0;
                    $existingProduct->repair_amount_after_discount += $product->repair_amount_after_discount ?? 0;
                    $existingProduct->extend_amount_after_discount += $product->extend_amount_after_discount ?? 0;
                } else {
                    $newProduct = clone $product;
                    $newProduct['index'] = ($index + 1) .'.'. ($product_index);
                    if ($product['product_type'] == 'tpc') {
                        $oldEquipment = EquipmentOld::where(['customer_id'=>$product->customer_id, 'product_id'=>$product->product_id])->first();
                        $newProduct['qty'] = $oldEquipment->qty ?? 1;
                        $newProduct['product_type'] = 'Tân Phát';
                    } else {
                        if ($product->product_no_sale_name == null) {
                            $externalEquipment = ExternalEquipment::where(['customer_id'=>$product->customer_id, 'product_id'=>$product->product_id])->first();
                        } else {
                            $externalEquipment = ExternalEquipment::where(['customer_id'=>$product->customer_id, 'product_no_sale_name'=>$product->product_no_sale_name])->first();
                        }
                        $newProduct['qty'] = isset($externalEquipment) ? $externalEquipment->qty : 1;
                        $newProduct['product_type'] = 'Khác';
                    }

                    $product_index++;
                    $products[] = $newProduct;
                }
            }
            if ($type != 'by_customer') {
                $pro = [];
                foreach ($products as $key => $product) {
                    $exist = collect($pro)->firstWhere('product_id', $product->product_id);
                    if ($exist) {
                        $exist->warranty_qty += $product->warranty_qty ?? 0;
                        $exist->repair_qty += $product->repair_qty ?? 0;
                        $exist->extend_qty += $product->extend_qty ?? 0;
                        $exist->warranty_amount_after_extra += $product->warranty_amount_after_extra ?? 0;
                        $exist->repair_amount_after_discount += $product->repair_amount_after_discount ?? 0;
                        $exist->extend_amount_after_discount += $product->extend_amount_after_discount ?? 0;
                        $exist->product_serial = $exist->product_serial .', '.$product->product_serial;
                    } else {
                        $newProduct = clone $product;
                        $pro[] = $newProduct;
                    }
                }
                $group['products'] = collect($pro);
            }else{
                $group['products'] = collect($products);
            }

            $warranty_qty = $group['products']->sum(function ($item) {
                return $item['warranty_qty'] ?? 0;
            });

            $repair_qty = $group['products']->sum(function ($item) {
                return $item['repair_qty'] ?? 0;
            });

            $extend_qty = $group['products']->sum(function ($item) {
                return $item['extend_qty'] ?? 0;
            });

            $warranty_amount_after_extra = $group['products']->sum(function ($item) {
                return $item['warranty_amount_after_extra'] ?? 0;
            });

            $repair_amount_after_discount = $group['products']->sum(function ($item) {
                return $item['repair_amount_after_discount'] ?? 0;
            });

            $extend_amount_after_discount = $group['products']->sum(function ($item) {
                return $item['extend_amount_after_discount'] ?? 0;
            });

            $newGroup = [
                'index' => $index + 1,
                'group_id' => $group['group_id'],
                'group_name' => $group['group_name'],
                'group_code' => $group['group_code'] ?? '',
                'warranty_qty' => $warranty_qty,
                'repair_qty' => $repair_qty,
                'extend_qty' => $extend_qty,
                'count_products' => count($group['products']),
                'warranty_amount_after_extra' => $warranty_amount_after_extra,
                'repair_amount_after_discount' => $repair_amount_after_discount,
                'extend_amount_after_discount' => $extend_amount_after_discount,
                'products' => $group['products'],
            ];

            $newCollection->push($newGroup);
        }
        if ($type == 'total') {
            $warranty_qty = $newCollection->reduce(function ($acc, $cur) {
                $sum = $cur['products']->reduce(function ($acc1, $cur1) {
                    return $acc1 + ($cur1['warranty_qty'] ?? 0);
                }, 0);
                return $acc + $sum;
            }, 0);
            $repair_qty = $newCollection->reduce(function ($acc, $cur) {
                $sum = $cur['products']->reduce(function ($acc1, $cur1) {
                    return $acc1 + ($cur1['repair_qty'] ?? 0);
                }, 0);
                return $acc + $sum;
            }, 0);
            $extend_qty = $newCollection->reduce(function ($acc, $cur) {
                $sum = $cur['products']->reduce(function ($acc1, $cur1) {
                    return $acc1 + ($cur1['extend_qty'] ?? 0);
                }, 0);
                return $acc + $sum;
            }, 0);
            $warranty_amount_after_extra = $newCollection->reduce(function ($acc, $cur) {
                $sum = $cur['products']->reduce(function ($acc1, $cur1) {
                    return $acc1 + ($cur1['warranty_amount_after_extra'] ?? 0);
                }, 0);
                return $acc + $sum;
            }, 0);
            $repair_amount_after_discount = $newCollection->reduce(function ($acc, $cur) {
                $sum = $cur['products']->reduce(function ($acc1, $cur1) {
                    return $acc1 + ($cur1['repair_amount_after_discount'] ?? 0);
                }, 0);
                return $acc + $sum;
            }, 0);
            $extend_amount_after_discount = $newCollection->reduce(function ($acc, $cur) {
                $sum = $cur['products']->reduce(function ($acc1, $cur1) {
                    return $acc1 + ($cur1['extend_amount_after_discount'] ?? 0);
                }, 0);
                return $acc + $sum;
            }, 0);
            $newCollection = [
                'warranty_qty' => $warranty_qty,
                'repair_qty' => $repair_qty,
                'extend_qty' => $extend_qty,
                'warranty_amount_after_extra' => $warranty_amount_after_extra,
                'repair_amount_after_discount' => $repair_amount_after_discount,
                'extend_amount_after_discount' => $extend_amount_after_discount,
            ];
        }

        return $newCollection;
    }

    public function getTable($data, $type)
    {
        $rows = '';
        foreach ($data['data'] as $index => $group) {
            $rows .= '<tr style="font-size:18px;">';
            $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;" colspan="3"><b>'. str_replace('&', ' &amp; ', $group['group_name']). '</b></td>';
            if ($type == 6) {
                $rows .= '<td style="border: 1px solid black; text-align: right"><b></b></td>';
            }
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($group['warranty_qty'] != 0 ? formatCurrency($group['warranty_qty']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($group['warranty_amount_after_extra'] != 0 ? formatCurrency($group['warranty_amount_after_extra']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($group['repair_qty'] != 0 ? formatCurrency($group['repair_qty']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($group['repair_amount_after_discount'] != 0 ? formatCurrency($group['repair_amount_after_discount']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($group['extend_qty'] != 0 ? formatCurrency($group['extend_qty']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($group['extend_amount_after_discount'] != 0 ? formatCurrency($group['extend_amount_after_discount']) : '-') .'</b></td>';
            $rows .= '</tr>';
            foreach ($group['products'] as $productIndex => $product) {
                $rows .= '<tr style="font-size:15px;">';
                $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($index + 1).'.'. ($productIndex + 1) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $product['product_name'] ).'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $product['product_code'] ).'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $product['manufacture_name'] ).'</td>';
                if ($type == 6) {
                    $rows .= '<td style="border: 1px solid black; text-align: right;">'.($product['qty'] != 0 ? formatCurrency($product['qty']) : '-').'</td>';
                }
                $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($product['warranty_qty'] != 0 ? formatCurrency($product['warranty_qty']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($product['warranty_amount_after_extra'] != 0 ? formatCurrency($product['warranty_amount_after_extra']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($product['repair_qty'] != 0 ? formatCurrency($product['repair_qty']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($product['repair_amount_after_discount'] != 0 ? formatCurrency($product['repair_amount_after_discount']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($product['extend_qty'] != 0 ? formatCurrency($product['extend_qty']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($product['extend_amount_after_discount'] != 0 ? formatCurrency($product['extend_amount_after_discount']) : '-') .'</td>';
                $rows .= '</tr>';
            }
        }

        $title_more = '';
        $colspan_total = 4;
        if ($type == 6) {
            $colspan_total = 5;
            $title_more .= '<td style="border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>SL hàng</b></td>';
        }

        $result = '<table style="width: 100%; table-layout: auto;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 50px" rowspan="2"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 420px" rowspan="2"><b>Tên hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>Mã hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>Hãng sản xuất</b></td>
                    '.$title_more.'
                    <td style="border: 1px solid black; text-align: center; width: 190px" colspan="2"><b>Bảo hành</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 190px" colspan="2"><b>Sửa chữa</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 190px" colspan="2"><b>Bảo dưỡng</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Giá trị</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Giá trị</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Giá trị</b></td>
                </tr>
                <tr style="font-size:18px;">
                    <td style="border: 1px solid black; text-align: center" colspan="'.$colspan_total.'"><b>TỔNG CỘNG</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['warranty_qty']) != 0 ? formatCurrency($data['total']['warranty_qty']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['warranty_amount_after_extra']) != 0 ? formatCurrency($data['total']['warranty_amount_after_extra']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['repair_qty']) != 0 ? formatCurrency($data['total']['repair_qty']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['repair_amount_after_discount']) != 0 ? formatCurrency($data['total']['repair_amount_after_discount']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['extend_qty']) != 0 ? formatCurrency($data['total']['extend_qty']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['extend_amount_after_discount']) != 0 ? formatCurrency($data['total']['extend_amount_after_discount']) : '-') .'</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public function getTableByCustomer($data)
    {
        $rows = '';
        foreach ($data['data'] as $index => $group) {
            $rows .= '<tr style="font-size:18px;">';
            $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;" colspan="3"><b>'. str_replace('&', ' &amp; ', $group['group_name']). '</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($group['repair_qty'] != 0 ? formatCurrency($group['repair_qty']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($group['repair_amount_after_discount'] != 0 ? formatCurrency($group['repair_amount_after_discount']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($group['extend_qty'] != 0 ? formatCurrency($group['extend_qty']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($group['extend_amount_after_discount'] != 0 ? formatCurrency($group['extend_amount_after_discount']) : '-') .'</b></td>';
            $rows .= '</tr>';
            foreach ($group['products'] as $productIndex => $product) {
                $rows .= '<tr style="font-size:15px;">';
                $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($index + 1).'.'. ($productIndex + 1) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $product['product_name'] ).'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $product['product_type'] ).'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $product['product_serial'] ).'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($product['repair_qty'] != 0 ? formatCurrency($product['repair_qty']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($product['repair_amount_after_discount'] != 0 ? formatCurrency($product['repair_amount_after_discount']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($product['extend_qty'] != 0 ? formatCurrency($product['extend_qty']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($product['extend_amount_after_discount'] != 0 ? formatCurrency($product['extend_amount_after_discount']) : '-') .'</td>';
                $rows .= '</tr>';
            }
        }

        $result = '<table style="width: 100%; table-layout: auto;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 50px" rowspan="2"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 420px" rowspan="2"><b>Tên hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>NCC</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>Serial dịch vụ</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 190px" colspan="2"><b>Sửa chữa</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 190px" colspan="2"><b>Bảo dưỡng</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Giá trị</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Giá trị</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

}
