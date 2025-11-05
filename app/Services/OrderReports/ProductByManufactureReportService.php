<?php

namespace App\Services\OrderReports;

use App\Model\Accounting\Cost;
use App\Model\Order\BuyContract2;
use App\Model\Order\BuyContractProduct2;
use App\Model\Order\BuyContractProductDetail2;
use App\Model\Order\CustomsDeclaration;
use App\Model\Order\FirmWarrantyConfirms\FirmWarrantyConfirmProductCost;
use App\Model\Order\FirmWarrantyConfirms\FirmWarrantyConfirmProductItem;
use App\Model\Order\InlandBuyContractNewProduct;
use App\Model\Order\InlandBuyContractNewProductDetail;
use App\Model\Order\InlandBuyContractProduct;
use App\Model\Order\Invoice2;
use App\Model\Product\Manufacture;
use App\Model\Product\ProductSupplier;
use App\Model\Warehouse\AccountingWarehouse;
use App\Model\Warehouse\House;
use App\Model\Warehouse\OrderImportRequest;
use App\Model\Warehouse\Position;
use App\Model\Warehouse\PositionTransferDetail;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExportDetail;
use App\Model\Warehouse\ProductImport;
use App\Model\Warehouse\ProductImportDetail;
use App\Model\Warehouse\Row;
use App\Model\Warehouse\Space;
use App\Model\Warehouse\Warehouse;
use App\Product;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ProductByManufactureReportService {
    public function getData($request, $user = null) {
        $date_from = $date_to = null;

        if(! $user) $user = auth()->user();

        if($request->date_from) $date_from = Carbon::createFromFormat('d/m/Y' ,$request->date_from)->format('Y-m-d');
        if($request->date_to)  $date_to = Carbon::createFromFormat('d/m/Y' ,$request->date_to)->format('Y-m-d');

        $account_detail_import = DB::table('account_details as ad')->join('product_imports as pi', 'pi.id', 'ad.invoiceable_id')
            ->where('ad.invoiceable_type', ProductImport::class)
            ->whereIn('pi.type', [2,11,15,9,4])
            ->select('ad.invoiceable_date_accounting', 'ad.invoiceable_id');


        $account_detail_export = DB::table('account_details as ad')->join('product_exports as px', 'px.id', 'ad.invoiceable_id')
            ->where('ad.invoiceable_type', ProductExport::class)
            ->whereIn('px.type', [4, 14, 15])
            ->select('ad.invoiceable_date_accounting', 'ad.invoiceable_id');

        $result = Product::fromSub(function ($query) use ($request, $date_from, $date_to, $user) {
            $query->from('stock_positions as sp')
                ->join('stock_position_logs as spl', 'spl.stock_position_id', '=', 'sp.id')
                ->select(['sp.id as id', 'sp.product_id as product_id',
                    DB::raw("SUM(CASE WHEN spl.change > 0 ".($request->date_from ? "AND date(spl.created_at) >= '".$date_from."'" : "").($request->date_to ? " AND date(spl.created_at) <= '".$date_to."'" : "")." THEN spl.change ELSE 0 END) as import_qty"),
                    DB::raw("SUM(CASE WHEN spl.change < 0 ".($request->date_from ? "AND date(spl.created_at) >= '".$date_from."'   " : "").($request->date_to ? " AND date(spl.created_at) <= '".$date_to."'" : "")." THEN spl.change ELSE 0 END) as export_qty"),
                ]);


            $query->where('spl.company_id', $user->info->company_id);

            if (!empty($request->date_from)) {
                $query = $query->addSelect([
                    DB::raw("MAX(CASE WHEN date(spl.created_at) <= '".subDay($date_from)."' THEN spl.id ELSE -1 END) as min_id")
                ]);
            } else {
                $query = $query->addSelect([
                    DB::raw('MIN(spl.id) as min_id')
                ]);

            }

            $query->groupBy([
                'sp.id', 'sp.product_id'
            ]);
        }, 'sub')
            ->leftJoin('stock_position_logs as spl1', function($join) {
                $join->on(DB::raw('spl1.stock_position_id'), '=', 'sub.id')
                    ->on('spl1.id', '=' ,'sub.min_id');
            })
            ->join('products as p', 'p.id', '=', 'sub.product_id')
            ->join('manufactures', 'manufactures.id', '=', 'p.manufacture_id')
            ->leftJoin('origins', 'origins.id', '=', 'p.origin_id')
            ->leftJoin('groups', 'groups.id', '=', 'p.group_id')
            ->leftJoinSub(function ($q) use ($request) {
                $q->from('product_units as pu')
                    ->join('product_unit_prices as pup', 'pup.product_unit_id', '=', 'pu.id')
                    ->join('units', 'units.id', '=', 'pu.unit_id')
                    ->where('pup.price_type_id', '=', 1)
                    ->where('pu.is_base', '=', 1)
                    ->select([
                        'units.name as unit_name',
                        'pu.product_id',
                        'pup.price',
                        'pup.sale_max_percent',
                    ]);
            }, 'product_units', function ($join) {
                $join->on('product_units.product_id', '=', 'p.id');
            })
            ->leftJoinSub(function ($q) use ($request, $date_from, $date_to, $account_detail_import, $user) {
                $q->from('product_imports as pi')
                    ->join('product_import_details as pid', 'pid.parent_id', '=', 'pi.id')
                    ->whereIn('pi.type', [2,11,15,9,4])
                    ->where('pi.company_id',$user->info->company_id)
                    ->select([
                        'pid.product_id',
//                        DB::raw('SUM(CASE WHEN (pi.type = 2 OR pi.type = 11 OR pi.type = 15) THEN pid.import_qty ELSE 0 END) as sum_import_qty_order_1'),
//                        DB::raw('SUM(CASE WHEN (pi.type = 9 OR pi.type = 4) THEN pid.import_qty ELSE 0 END) as sum_import_qty_order_2'),
                    ]);

                if($date_from || $date_to) {
                    $q->joinSub($account_detail_import, 'ad', function ($join) {
                        $join->on('ad.invoiceable_id', '=', 'pi.id' );
                    });
                }

                if($date_from) {
                    $q->whereDate('ad.invoiceable_date_accounting', '>=', $date_from);
                };

                if($date_to) {
                    $q->whereDate('ad.invoiceable_date_accounting', '<=', $date_to);
                };

                if(! $date_from || ! $date_to) {
                    $q->addSelect(DB::raw('0 as sum_import_qty_order_1'));
                    $q->addSelect(DB::raw('0 as sum_import_qty_order_2'));
                } else {
                    $q->addSelect( DB::raw('SUM(CASE WHEN (pi.type = 2 OR pi.type = 11 OR pi.type = 15) THEN pid.import_qty ELSE 0 END) as sum_import_qty_order_1'));
                    $q->addSelect( DB::raw('SUM(CASE WHEN (pi.type = 9 OR pi.type = 4) THEN pid.import_qty ELSE 0 END) as sum_import_qty_order_2'));
                }

                $q->groupBy('pid.product_id');

            }, 'product_imports', function ($join) {
                $join->on('product_imports.product_id', '=', 'p.id');
            })
            ->leftJoinSub(function ($q) use ($request, $date_from, $date_to, $account_detail_export, $user) {
                $q->from('product_exports as px')
                    ->join('product_export_details as pxd', 'pxd.parent_id', '=', 'px.id')
                    ->where('px.company_id',$user->info->company_id)
                    ->whereIn('px.type', [4, 14, 15])
                    ->select([
                        'pxd.product_id',
//                        DB::raw('SUM(CASE WHEN px.type = 4 THEN pxd.export_qty ELSE 0 END) as sum_export_qty_order_1'),
//                        DB::raw('SUM(CASE WHEN (px.type = 14 OR px.type = 15) THEN pxd.export_qty ELSE 0 END) as sum_export_qty_order_2'),
                    ]);

                if($date_from || $date_to) {
                    $q->joinSub($account_detail_export, 'ad', function ($join) {
                        $join->on('ad.invoiceable_id', '=', 'px.id' );
                    });
                }

                if($date_from) {
                    $q->whereDate('ad.invoiceable_date_accounting', '>=', $date_from);
                };

                if($date_to) {
                    $q->whereDate('ad.invoiceable_date_accounting', '<=', $date_to);
                };

                if(! $date_from || ! $date_to) {
                    $q->addSelect(DB::raw('0 as sum_export_qty_order_1'));
                    $q->addSelect(DB::raw('0 as sum_export_qty_order_2'));
                } else {
                    $q->addSelect( DB::raw('SUM(CASE WHEN px.type = 4 THEN pxd.export_qty ELSE 0 END) as sum_export_qty_order_1'));
                    $q->addSelect( DB::raw('SUM(CASE WHEN (px.type = 14 OR px.type = 15) THEN pxd.export_qty ELSE 0 END) as sum_export_qty_order_2'));
                }

                $q->groupBy('pxd.product_id');

            }, 'product_exports', function ($join) {
                $join->on('product_exports.product_id', '=', 'p.id');
            })

            ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
            ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
            ->with([
                'units' => function($q) {
                    $q->leftJoin('units', 'product_units.unit_id', '=', 'units.id')
                        ->orderBy('product_units.unit_coefficient', 'ASC')
                        ->select(['product_units.*', 'units.name']);
                },
            ])

            ->select(['p.id as id', 'p.name as product_name', 'p.code as product_code', 'b.name as brand', 'pm.name as model', 'p.manufacture_id', 'manufactures.name as manufacture',
                'product_imports.sum_import_qty_order_1', 'product_exports.sum_export_qty_order_1', 'product_imports.sum_import_qty_order_2', 'product_exports.sum_export_qty_order_2', 'origins.name as origin', 'p.product_type', 'p.product_cate', 'groups.name as group',
                'product_units.price as base_price', 'product_units.unit_name', 'product_units.sale_max_percent',
                DB::raw('SUM(sub.import_qty) as import_qty'), DB::raw('SUM(sub.export_qty) as export_qty'),
            ]);

        if (!empty($request->date_from)) {
            $result = $result->addSelect([
                DB::raw('SUM(CASE WHEN spl1.qty_after THEN spl1.qty_after ELSE 0 END) as qty_before'),
            ]);
        } else {
            $result = $result->addSelect([
                DB::raw('SUM(spl1.qty_before) as qty_before'),
            ]);
        }

        if($request->manufacture_id) {
            $result = $result->whereIn('manufactures.id', $request->manufacture_id);
        }

        if($request->brand_id) {
            $result = $result->whereIn('p.brand_id', $request->brand_id);
        }

        if($request->group_id) {
            $result = $result->whereIn('p.group_id', $request->group_id);
        }

        if(@$request->product_types) {
            $result = $result->whereIn('p.product_type', $request->product_types);
        }

        if(@$request->product_cates) {
            $result = $result->whereIn('p.product_cate', $request->product_cates);
        }

        $result = $result->groupBy(['p.id', 'p.name', 'p.code', 'b.name', 'pm.name'])
            ->orderBy('p.name', 'ASC');

        if(@$request->check_in_stock) {
            if($request->check_in_stock == 1 ) {
                $result = $result->havingRaw('(qty_before + import_qty + export_qty) > 0');
            }
        }

        if(@$request->check_in_stock) {
            if($request->check_in_stock == 2 ) {
                $result = $result->havingRaw('(qty_before + import_qty + export_qty) <= 0');
            }
        }

        $result = $result->get();

        $manufacture_ids = $result->pluck('manufacture_id')->toArray();

        $manufactures = Manufacture::query()->has('products')
            ->select('id', 'name')
            ->whereIn('id', $manufacture_ids)->get();

        $result = $result->groupBy('manufacture_id');

        $manufactures = $manufactures->map(function ($manu) use ($result) {
            $manu->products = @$result[$manu->id] ?? [];

            return $manu;
        });

        return $manufactures;
    }

}
