<?php

namespace App\Services\OrderReports;

use App\Model\Accounting\Cost;
use App\Model\Assign\AssignEmployeeBallot;
use App\Model\Assign\AssignEmployeeManufacture;
use App\Model\Common\Company;
use App\Model\Order\BuyContract2;
use App\Model\Order\BuyContractProduct2;
use App\Model\Order\BuyContractProductDetail2;
use App\Model\Order\CustomsDeclaration;
use App\Model\Order\FirmWarrantyConfirms\FirmWarrantyConfirmProductCost;
use App\Model\Order\FirmWarrantyConfirms\FirmWarrantyConfirmProductItem;
use App\Model\Order\InlandBuyContractNew;
use App\Model\Order\InlandBuyContractNewProduct;
use App\Model\Order\InlandBuyContractNewProductDetail;
use App\Model\Order\InlandBuyContractProduct;
use App\Model\Order\InlandOrderRequestNew;
use App\Model\Order\InlandOrderRequestNewProduct;
use App\Model\Order\InlandOrderRequestNewProductDetail;
use App\Model\Order\InlandOrderRequestProductDetail;
use App\Model\Order\InlandOrderSummaryNew;
use App\Model\Order\InlandOrderSummaryNewProduct;
use App\Model\Order\InlandProductArrivedNew;
use App\Model\Order\InlandPurchaseInvoice;
use App\Model\Order\Invoice2;
use App\Model\Order\OrderRequest2;
use App\Model\Order\OrderRequestProduct2;
use App\Model\Order\OrderRequestProductDetail2;
use App\Model\Order\OrderStockProgress;
use App\Model\Order\OrderSummary2;
use App\Model\Order\OrderSummaryProduct2;
use App\Model\Order\ProductArrivedNotify;
use App\Model\Order\PurchaseInvoice;
use App\Model\Order\RootOrderRequest;
use App\Model\Order\RootOrderRequestProductDetail;
use App\Model\Product\Manufacture;
use App\Model\Product\ProductSupplier;
use App\Model\Warehouse\AccountingWarehouse;
use App\Model\Warehouse\ExportModel;
use App\Model\Warehouse\House;
use App\Model\Warehouse\OrderImportRequest;
use App\Model\Warehouse\Position;
use App\Model\Warehouse\PositionTransferDetail;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExportDetail;
use App\Model\Warehouse\ProductImport;
use App\Model\Warehouse\ProductImportDetail;
use App\Model\Warehouse\ProductImportRequest;
use App\Model\Warehouse\ProductImportRequestDetail;
use App\Model\Warehouse\Row;
use App\Model\Warehouse\Space;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\WarehouseImport;
use App\Model\Warehouse\WarehouseImportRequest;
use App\Product;
use DateTime;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class StockTransferReportService {

    public function getData($request, $permissions = null, $accounting_warehouse_ids) {
        // Lấy nhập xuất tồn kho theo các năm
        $from_date = $request->from_date;
        $to_date =  $request->to_date;
        $startOfYear = Carbon::now()->startOfYear()->format('Y-m-d');
        $endOfYear = Carbon::now()->endOfYear()->format('Y-m-d');

        $year_stocks = [];
        if ($request->year_stock) {
            foreach ($request->year_stock as $year) {
                $year_stocks[$year] = [
                    'startOfYear' => Carbon::create($year, 1, 1)->format('Y-m-d'),
                    'endOfYear' => Carbon::create($year, 12, 31)->format('Y-m-d')
                ];
            }
        }

        $companies = Company::find($request->company_id);
        $promo_warehouse_ids = $companies->promo_warehouse_ids;
        $acc_com_warehouses = AccountingWarehouse::where('company_id', $request->company_id)->pluck('id', 'name')->toArray();

        foreach ($promo_warehouse_ids as $k => $w) {
            if (!in_array($w, $acc_com_warehouses)) {
                unset($promo_warehouse_ids[$k]);
            }
        }

        $all_warehouses = Warehouse::query()->select(['id', DB::raw('CONCAT(code, " - ", name) as full_name'), 'status', 'company_id', 'name', 'code']);
        if (auth()->user()->can('Xem báo cáo luân chuyển hàng hóa theo tổng công ty')) {
        } elseif (auth()->user()->can('Xem báo cáo luân chuyển hàng hóa theo công ty')) {
            $all_warehouses = $all_warehouses->where('company_id', auth()->user()->info->company_id);
        }
        if ($request->company_id) {
            $all_warehouses = $all_warehouses->where('company_id', $request->company_id);
        }

        $all_warehouses = $all_warehouses->where('status', 1)->get();

        $warehouseId = [];
        $acc_warehouses = [];
        foreach ($all_warehouses as $w) {
            $warehouseId[] = $w->id;
        }

        if ($warehouseId) {
            $accounting_warehouses = AccountingWarehouse::getByWarehouseCompany($warehouseId);
            $grouped = $accounting_warehouses ? collect($accounting_warehouses->toArray())->groupBy(['id', 'code']) : [];
            foreach ($grouped as $group) {
                foreach ($group as $item) {
                    $acc_warehouses[] = $item[0]['id'];
                }
            }
        }

         // Get hàng NK có PI đã được duyệt
         $rootOrderRequestId = PurchaseInvoice::from('purchase_invoices as pi')
            ->join('purchase_invoice_products as pip', 'pip.purchase_invoice_id', '=', 'pi.id')
            ->join('purchase_invoice_product_deliveries as pipd', 'pipd.purchase_invoice_product_id', '=', 'pip.id')
            ->join('purchase_invoice_product_delivery_customers as pipdc', 'pipdc.pi_product_delivery_id', '=', 'pipd.id')
            ->join('order_request2', 'order_request2.id', '=', 'pipdc.order_request2_id')
            ->where('pi.status', '=', 1)
            ->groupBy('order_request2.root_order_request_id')
            ->pluck('order_request2.root_order_request_id')
            ->toArray();

        $rootInlandOrderRequestId = InlandPurchaseInvoice::from('inland_purchase_invoices as pi')
         ->join('inland_purchase_invoice_products as pip', 'pip.inland_purchase_invoice_id', '=', 'pi.id')
            ->join('inland_purchase_invoice_product_deliveries as pipd', 'pipd.inland_purchase_invoice_product_id', '=', 'pip.id')
            ->join('inland_purchase_invoice_product_delivery_customers as pipdc', 'pipdc.inland_pi_product_delivery_id', '=', 'pipd.id')
            ->join('inland_order_request_news', 'inland_order_request_news.id', '=', 'pipdc.inland_order_request_new_id')
            ->where('pi.status', '=', 1)
            ->groupBy('inland_order_request_news.root_order_request_id')
            ->pluck('inland_order_request_news.root_order_request_id')
            ->toArray();

        $inlandOrderRequestIds = ProductArrivedNotify::from('product_arrived_notifies as parn')
            ->join('inland_buy_contracts as ibc', 'ibc.id', '=', 'parn.inland_buy_contract_id')
            ->join('inland_contract_has_buyer_groups as ibc_bg', 'ibc_bg.inland_buy_contract_id', '=', 'ibc.id')
            ->join('inland_order_request_product_buyer_groups as iorpb', 'iorpb.buyer_id', '=', 'ibc_bg.buyer_group_id')
            ->join('inland_order_requests as ior', 'ior.id', '=', 'iorpb.parent_id')
            ->groupBy('ior.id')
            ->where('parn.status', 1)
            ->pluck('ior.id')
            ->toArray();

        if ($request->brand_employee_id || $request->buy_employee_id) {
            // Lấy người phụ trách đại diện hang
            $assignBrandBallotBrands = AssignEmployeeBallot::query()->fromSub(function ($query) use ($request) {
                $query->from('assign_employee_ballots')
                        ->join('assign_employee_brands as aeb', 'aeb.assign_employee_ballot_id', '=', 'assign_employee_ballots.id')
                        ->join('assign_employee_manufactures as aem', 'aeb.id', '=', 'aem.assign_employee_brand_id')
                        ->where('assign_employee_ballots.status', AssignEmployeeBallot::DA_DUYET)
                        ->whereNotNull('aem.brand_employee_id')
                        ->whereRaw('assign_employee_ballots.approved_time = (
                            SELECT MAX(aeb2.approved_time)
                            FROM assign_employee_ballots AS aeb2
                            JOIN assign_employee_brands AS aeb_sub ON aeb2.id = aeb_sub.assign_employee_ballot_id
                            JOIN assign_employee_manufactures AS aem_sub ON aeb_sub.id = aem_sub.assign_employee_brand_id
                            WHERE aem_sub.brand_id = aem.brand_id
                            AND aem_sub.manufactures_id = aem.manufactures_id
                        )')
                        ->select('assign_employee_ballots.department_in_charge_id', 'aem.brand_id', 'aem.manufactures_id', 'aem.brand_employee_id', 'aem.brand_employee_name');
            }, 'assign_brand')
                ->leftJoinSub(function ($q) {
                    $q->from('employees as e1')
                        ->leftJoin('employee_infos as ei', 'ei.id', '=', 'e1.employee_info_id')
                        ->select('e1.id', 'ei.fullname', 'ei.telephone');
                }, 'e1', function ($join) {
                    $join->on('assign_brand.brand_employee_id', '=', 'e1.id');
                })
                ->select('brand_id', 'manufactures_id', 'fullname', 'brand_employee_id');
            if ($request->brand_employee_id) {
                $assignBrandBallotBrands = $assignBrandBallotBrands->where('assign_brand.brand_employee_id', $request->brand_employee_id);
            }

            
             // Lấy người phụ trách mua hàng
            $assignBrandBuyBallotBrands = AssignEmployeeBallot::query()->fromSub(function ($query) use ($request) {
                $query->from('assign_employee_ballots')
                    ->join('assign_employee_brands as aeb', 'aeb.assign_employee_ballot_id', '=', 'assign_employee_ballots.id')
                    ->join('assign_employee_manufactures as aem', 'aeb.id', '=', 'aem.assign_employee_brand_id')
                    ->where('assign_employee_ballots.status', AssignEmployeeBallot::DA_DUYET)
                    ->whereNotNull('aem.buy_employee_id')
                    // ->whereRaw('assign_employee_ballots.approved_time = (
                    //     SELECT MAX(aeb2.approved_time)
                    //     FROM assign_employee_ballots AS aeb2
                    //     JOIN assign_employee_brands AS aeb_sub ON aeb2.id = aeb_sub.assign_employee_ballot_id
                    //     JOIN assign_employee_manufactures AS aem_sub ON aeb_sub.id = aem_sub.assign_employee_brand_id
                    //     WHERE aem_sub.brand_id = aem.brand_id
                    //     AND aem_sub.manufactures_id = aem.manufactures_id
                    // )')
                    ->select('assign_employee_ballots.department_in_charge_id', 'aem.brand_id', 'aem.manufactures_id', 'aem.buy_employee_id', 'aem.buy_employee_name');
            }, 'assign_buy')
                ->leftJoinSub(function ($q) {
                    $q->from('employees as e1')
                        ->leftJoin('employee_infos as ei', 'ei.id', '=', 'e1.employee_info_id')
                        ->select('e1.id', 'ei.fullname', 'ei.telephone');
                }, 'e1', function ($join) {
                    $join->on('assign_buy.buy_employee_id', '=', 'e1.id');
                })
                ->select('brand_id', 'manufactures_id', 'fullname', 'buy_employee_id');
            
            if ($request->buy_employee_id) {
                $assignBrandBuyBallotBrands = $assignBrandBuyBallotBrands->where('assign_buy.buy_employee_id', $request->buy_employee_id);
            }

            $product = Product::fromSub(function($query) use ($permissions, $request, $assignBrandBallotBrands, $assignBrandBuyBallotBrands) {
                $query->from('products as p')
                ->join('groups as g', 'g.id', '=', 'p.group_id')
                ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
                ->leftJoin('manufactures as mf', 'mf.id', '=', 'p.manufacture_id')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->leftJoinSub($assignBrandBallotBrands, 'assign_brand', function ($join) {
                    $join->on('p.brand_id', '=', 'assign_brand.brand_id')
                        ->on('p.manufacture_id', '=', 'assign_brand.manufactures_id');
                })
                ->leftJoinSub($assignBrandBuyBallotBrands, 'assign_buy', function ($join) {
                    $join->on('p.brand_id', '=', 'assign_buy.brand_id')
                        ->on('p.manufacture_id', '=', 'assign_buy.manufactures_id');
                })
                ->leftJoinSub(function ($q) {
                    $q->from('product_units')
                        ->leftJoin('units', 'product_units.unit_id', '=', 'units.id')
                        ->where('is_base', 1)
                        ->orderBy('product_units.unit_coefficient', 'ASC')
                        ->select(['product_units.product_id', 'units.name']);
                }, 'product_units', function ($join) {
                    $join->on('product_units.product_id', '=', 'p.id');
                })
                ->where('p.status', 1)
                ->select([
                    'g.id as g_id',
                    'p.id as id',
                    'g.name as name',
                    'p.product_type',
                    'p.product_cate',
                    'p.name as product_name', 
                    'p.code as product_code',
                    'b.id as brand_id',
                    'b.name as brand',
                    'pm.name as model',
                    'mf.name as manufacture',
                    'mf.id as manufacture_id',
                    'product_units.name as unit_name',
                    'assign_brand.fullname as brand_fullname',
                    'assign_brand.brand_employee_id',
                    'assign_buy.fullname as buy_fullname',
                    'assign_buy.buy_employee_id',
                ]);
    
                if ($request->brand_employee_id) {
                    $query = $query->where('assign_brand.brand_employee_id', $request->brand_employee_id);
                }
                if ($request->buy_employee_id) {
                    $query = $query->where('assign_buy.buy_employee_id', $request->buy_employee_id);
                }
                $query = self::filter($query, $permissions, $request);
            }, 'p')
            ->groupBy('p.id');
        } else {
            $product = Product::fromSub(function($query) use ($permissions, $request) {
                $query->from('products as p')
                ->join('groups as g', 'g.id', '=', 'p.group_id')
                ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
                ->leftJoin('manufactures as mf', 'mf.id', '=', 'p.manufacture_id')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->leftJoinSub(function ($q) {
                    $q->from('product_units')
                        ->leftJoin('units', 'product_units.unit_id', '=', 'units.id')
                        ->where('is_base', 1)
                        ->orderBy('product_units.unit_coefficient', 'ASC')
                        ->select(['product_units.product_id', 'units.name']);
                }, 'product_units', function ($join) {
                    $join->on('product_units.product_id', '=', 'p.id');
                })
                ->where('p.status', 1)
                ->select([
                    'g.id as g_id',
                    'p.id as id',
                    'g.name as name',
                    'p.product_type',
                    'p.product_cate',
                    'p.name as product_name', 
                    'p.code as product_code',
                    'b.id as brand_id',
                    'b.name as brand',
                    'pm.name as model',
                    'mf.name as manufacture',
                    'mf.id as manufacture_id',
                    'product_units.name as unit_name',
                    DB::raw('1 as brand_fullname'),
                    DB::raw('1 as brand_employee_id'),
                    DB::raw('1 as buy_fullname'),
                    DB::raw('1 as buy_employee_id'),
                ]);
                $query = self::filter($query, $permissions, $request);
            }, 'p');
        }
        
        $currentYear = Carbon::now()->year;
        $stockSubquery = DB::table(DB::raw("(SELECT asl.id, asl.qty_after, ast.product_id, 
                    ROW_NUMBER() OVER (PARTITION BY ast.product_id ORDER BY asl.id DESC) as rn
                FROM accounting_stock_logs asl
                LEFT JOIN accounting_stocks ast ON ast.id = asl.accounting_stock_id
                WHERE ast.accounting_warehouse_id IN (" . implode(',', $accounting_warehouse_ids ?? ['']) . ")
                AND asl.created_at <= '$startOfYear') as sub"))
            ->select('qty_after', 'product_id')
            ->where('sub.rn', '=', 1);

        // Lấy tồn kho thời điểm hiện tại
        $product_tnxt = Product::query()
        ->from('products as p')
        ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
        ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
        ->leftJoin('groups as g', 'g.id', '=', 'p.group_id')
        ->leftJoinSub(function($q) use ($request,$accounting_warehouse_ids, $startOfYear, $endOfYear) {
            $q->from('accounting_stocks as ast')
                ->join('accounting_stock_logs as asl', 'asl.accounting_stock_id', '=', 'ast.id')
                ->select(['ast.product_id as product_id',
                    DB::raw('SUM(CASE WHEN asl.change > 0 THEN asl.change ELSE 0 END) as import_qty'),
                    DB::raw('SUM(CASE WHEN asl.change < 0 THEN asl.change ELSE 0 END) as export_qty'),
                ])
                ->where('asl.change', '!=', 0)
                ->whereIn('ast.accounting_warehouse_id', $accounting_warehouse_ids);

            if (!empty($request->product_id)) {
                $q->where('ast.product_id', $request->product_id);
            }

            $q->where('asl.created_at', '>=', $startOfYear)
                ->where('asl.created_at', '<', addDay($endOfYear))
                ->where('asl.company_id', '=', $request->company_id);
            $q->groupBy([
                'ast.product_id'
            ]);
        }, 'sub', 'p.id', '=', 'sub.product_id')
        ->leftJoinSub($stockSubquery, 'stock', function ($join) {
            $join->on('stock.product_id', '=', 'p.id');
        })
        ->leftJoinSub(function ($q) use ($request, $startOfYear, $endOfYear) {
            $q->fromSub(function($q1) use ($request, $startOfYear, $endOfYear) {
                $q1->from('product_imports as pi')
                    ->select([
                        'pid.product_id',
                    DB::raw('SUM(pid.import_qty) as pid_import_qty'),
                    ])
                    ->join('product_import_details as pid', 'pid.parent_id', '=', 'pi.id')
                    ->whereIn('pi.type', [2,11,12,13,15])
                    ->where('pi.company_id', $request->company_id)
                    ->where('pi.status', 1)
                    ->whereDate('pi.approved_time', '>=', $startOfYear)
                    ->whereDate('pi.approved_time', '<=', $endOfYear)
                    ->groupBy('pid.product_id');
                
                if (!empty($request->product_id)) {
                    $q1->where('pid.product_id', $request->product_id);
                }
            }, 'pi')
            ->leftJoinSub(function($q2) use ($request, $startOfYear, $endOfYear) {
                $q2->from('product_exports as px')
                    ->join('product_export_details as pxd', 'pxd.parent_id', '=', 'px.id')
                    ->whereIn('px.type', [4])
                    ->where('px.company_id', $request->company_id)
                    ->whereDate('px.approved_time', '>=', $startOfYear)
                    ->whereDate('px.approved_time', '<=', $endOfYear)
                    ->select([
                        'pxd.product_id',
                        DB::raw('SUM(pxd.export_qty) as pxd_export_qty'),
                    ])
                    ->groupBy('pxd.product_id');

                    if (!empty($request->product_id)) {
                        $q2->where('pxd.product_id', $request->product_id);
                    }
            }, 'px', 'px.product_id', '=', 'pi.product_id')
            ->select('pi.product_id',DB::raw('COALESCE(pid_import_qty, 0) - COALESCE(pxd_export_qty, 0) as import'));

            }, 'product_imports', function ($join) {
                $join->on('product_imports.product_id', '=', 'p.id');
            })
        ->leftJoinSub(function ($q) use ($request, $accounting_warehouse_ids, $startOfYear, $endOfYear) {
            $q->from('products as p')
            ->leftJoinSub(function($q1) use ($request, $accounting_warehouse_ids, $startOfYear, $endOfYear) {
                $q1->from('product_exports as px')
                    ->join('product_export_details as pxd', 'pxd.parent_id', '=', 'px.id')
                    ->whereIn('px.type', [8,11,13,14,15,17])
                    ->where('px.company_id', $request->company_id)
                    ->whereDate('px.approved_time', '>=', $startOfYear)
                    ->whereDate('px.approved_time', '<=', $endOfYear)
                    ->select([
                        'pxd.product_id',
                        DB::raw('SUM(pxd.export_qty) as pxd_export_qty'),
                    ])
                    ->groupBy('pxd.product_id');

                    if (!empty($request->product_id)) {
                        $q1->where('pxd.product_id', $request->product_id);
                    }
            }, 'px', 'px.product_id', '=', 'p.id')
            ->leftJoinSub(function($q3) use ($request, $startOfYear, $endOfYear) {
                $q3->from('borrow_sells as br')
                    ->select([
                        'brp.product_id',
                        DB::raw('SUM(brpd.qty) as hm_qty'),
                    ])
                    ->join('borrow_sell_products as brp', 'brp.parent_id', '=', 'br.id')
                    ->join('borrow_sell_product_details as brpd', 'brpd.parent_id', '=', 'brp.id')

                    ->where('br.type', 1)
                    ->whereExists(function ($query) use ($request) {
                        $query->select(DB::raw(1))
                            ->from('employees')
                            ->whereRaw('br.created_by = employees.id')
                            ->whereExists(function ($subQuery) use ($request) {
                                $subQuery->select(DB::raw(1))
                                    ->from('employee_infos')
                                    ->whereRaw('employees.employee_info_id = employee_infos.id')
                                    ->where('employee_infos.company_id', $request->company_id);
                            });
                    })
                   // ->where('br.company_id', $request->company_id)
                    ->where('br.status', 1)
                    ->whereDate('br.created_at', '>=', $startOfYear)
                    ->whereDate('br.created_at', '<=', $endOfYear)
                    ->groupBy('brp.product_id');
                
                if (!empty($request->product_id)) {
                    $q3->where('brp.product_id', $request->product_id);
                }
            }, 'br', 'br.product_id', '=', 'p.id')
            ->leftJoinSub(function($q2) use ($request, $accounting_warehouse_ids, $startOfYear, $endOfYear) {
                $q2->from('product_imports as pi')
                    ->select([
                        'pid.product_id',
                       DB::raw('SUM(pid.import_qty) as pid_import_qty'),
                    ])
                    ->join('product_import_details as pid', 'pid.parent_id', '=', 'pi.id')
                    ->whereIn('pi.type', [4, 9])
                    ->where('pi.company_id', $request->company_id)
                    ->where('pi.status', 1)
                    ->whereDate('pi.approved_time', '>=', $startOfYear)
                    ->whereDate('pi.approved_time', '<=', $endOfYear)
                    ->groupBy('pid.product_id');
                
                if (!empty($request->product_id)) {
                    $q2->where('pid.product_id', $request->product_id);
                }
            }, 'pi', 'pi.product_id', '=', 'p.id')
            ->select('p.id as product_id', DB::raw('COALESCE(pxd_export_qty, 0) + COALESCE(hm_qty, 0) - COALESCE(pid_import_qty, 0) as export'));

        }, 'product_exports', function ($join) {
            $join->on('product_exports.product_id', '=', 'p.id');
        })
        ->select([
            'p.id as id',
            DB::raw('sub.import_qty as import_qty_' . $currentYear), 
            DB::raw('sub.export_qty as export_qty_'  . $currentYear),
            DB::raw('stock.qty_after as qty_before_'  . $currentYear),
            DB::raw('product_exports.export as export_'  . $currentYear),
            DB::raw('product_imports.import as import_'  . $currentYear),
            DB::raw('(COALESCE(sub.import_qty, 0) + COALESCE(sub.export_qty, 0) + COALESCE(stock.qty_after, 0)) as qty_after_' . $currentYear)
        ]);

        $product_tnxt = self::filter($product_tnxt, $permissions, $request);

        $product_tnxt = $product_tnxt->groupBy(['p.id', 'p.name', 'p.code', 'b.name', 'pm.name']);

        // Lấy tồn kho thời điểm quá khứ
        $tnxt_queries = [];
        foreach ($year_stocks as $key => $time) {
            $startOfYear = $time['startOfYear'];
            $endOfYear = $time['endOfYear'];
            $stockSubquery = DB::table(DB::raw("(SELECT asl.id, asl.qty_after, ast.product_id, 
                    ROW_NUMBER() OVER (PARTITION BY ast.product_id ORDER BY asl.id DESC) as rn
                FROM accounting_stock_logs asl
                LEFT JOIN accounting_stocks ast ON ast.id = asl.accounting_stock_id
                WHERE ast.accounting_warehouse_id IN (" . implode(',', $accounting_warehouse_ids ?? ['']) . ")
                AND asl.created_at <= '$startOfYear') as sub"))
            ->select('qty_after', 'product_id')
            ->where('sub.rn', '=', 1);
            $tnxt_queries[$key] = Product::query()
                ->from('products as p')
                ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->leftJoin('groups as g', 'g.id', '=', 'p.group_id')
                ->leftJoinSub(function($q) use ($request,$accounting_warehouse_ids, $startOfYear, $endOfYear) {
                    $q->from('accounting_stocks as ast')
                    ->join('accounting_stock_logs as asl', 'asl.accounting_stock_id', '=', 'ast.id')
                    ->select(['ast.product_id as product_id',
                        DB::raw('SUM(CASE WHEN asl.change > 0 THEN asl.change ELSE 0 END) as import_qty'),
                        DB::raw('SUM(CASE WHEN asl.change < 0 THEN asl.change ELSE 0 END) as export_qty'),
                    ])
                    ->where('asl.change', '!=', 0)
                    ->whereIn('ast.accounting_warehouse_id', $accounting_warehouse_ids);

                    if (!empty($request->product_id)) {
                        $q->where('ast.product_id', $request->product_id);
                    }

                    $q->where('asl.created_at', '>=', $startOfYear)
                        ->where('asl.created_at', '<', addDay($endOfYear))
                        ->where('asl.company_id', '=', $request->company_id);
                    $q->groupBy([
                        'ast.product_id'
                    ]);
                }, 'sub', 'p.id', '=', 'sub.product_id')
                ->leftJoinSub($stockSubquery, 'stock', function ($join) {
                    $join->on('stock.product_id', '=', 'p.id');
                })
                ->leftJoinSub(function ($q) use ($request, $startOfYear, $endOfYear) {
                    $q->fromSub(function($q1) use ($request, $startOfYear, $endOfYear) {
                        $q1->from('product_imports as pi')
                            ->select([
                                'pid.product_id',
                            DB::raw('SUM(pid.import_qty) as pid_import_qty'),
                            ])
                            ->join('product_import_details as pid', 'pid.parent_id', '=', 'pi.id')
                            ->whereIn('pi.type', [2,11,12,13,15])
                            ->where('pi.company_id', $request->company_id)
                            ->where('pi.status', 1)
                            ->whereDate('pi.approved_time', '>=', $startOfYear)
                            ->whereDate('pi.approved_time', '<=', $endOfYear)
                            ->groupBy('pid.product_id');
                        
                        if (!empty($request->product_id)) {
                            $q1->where('pid.product_id', $request->product_id);
                        }
                    }, 'pi')
                    ->leftJoinSub(function($q2) use ($request, $startOfYear, $endOfYear) {
                        $q2->from('product_exports as px')
                            ->join('product_export_details as pxd', 'pxd.parent_id', '=', 'px.id')
                            ->whereIn('px.type', [4])
                            ->where('px.company_id', $request->company_id)
                            ->whereDate('px.approved_time', '>=', $startOfYear)
                            ->whereDate('px.approved_time', '<=', $endOfYear)
                            ->select([
                                'pxd.product_id',
                                DB::raw('SUM(pxd.export_qty) as pxd_export_qty'),
                            ])
                            ->groupBy('pxd.product_id');
        
                            if (!empty($request->product_id)) {
                                $q2->where('pxd.product_id', $request->product_id);
                            }
                    }, 'px', 'px.product_id', '=', 'pi.product_id')
                    ->select('pi.product_id',DB::raw('COALESCE(pid_import_qty, 0) - COALESCE(pxd_export_qty, 0) as import'));
        
                }, 'product_imports', function ($join) {
                    $join->on('product_imports.product_id', '=', 'p.id');
                })
                ->leftJoinSub(function ($q) use ($request, $startOfYear, $endOfYear) {
                    $q->from('products as p')
                    ->leftJoinSub(function($q1) use ($request, $startOfYear, $endOfYear) {
                        $q1->from('product_exports as px')
                            ->join('product_export_details as pxd', 'pxd.parent_id', '=', 'px.id')
                            ->whereIn('px.type', [8,11,13,14,15,17])
                            ->where('px.company_id', $request->company_id)
                            ->whereDate('px.approved_time', '>=', $startOfYear)
                            ->whereDate('px.approved_time', '<=', $endOfYear)
                            ->select([
                                'pxd.product_id',
                                DB::raw('SUM(pxd.export_qty) as pxd_export_qty'),
                            ])
                            ->groupBy('pxd.product_id');
        
                            if (!empty($request->product_id)) {
                                $q1->where('pxd.product_id', $request->product_id);
                            }
                    }, 'px', 'px.product_id', '=', 'p.id')
                    ->leftJoinSub(function($q3) use ($request, $startOfYear, $endOfYear) {
                        $q3->from('borrow_sells as br')
                            ->select([
                                'brp.product_id',
                                DB::raw('SUM(brpd.qty) as hm_qty'),
                            ])
                            ->join('borrow_sell_products as brp', 'brp.parent_id', '=', 'br.id')
                            ->join('borrow_sell_product_details as brpd', 'brpd.parent_id', '=', 'brp.id')
        
                            ->where('br.type', 1)
                            ->whereExists(function ($query) use ($request) {
                                $query->select(DB::raw(1))
                                    ->from('employees')
                                    ->whereRaw('br.created_by = employees.id')
                                    ->whereExists(function ($subQuery) use ($request) {
                                        $subQuery->select(DB::raw(1))
                                            ->from('employee_infos')
                                            ->whereRaw('employees.employee_info_id = employee_infos.id')
                                            ->where('employee_infos.company_id', $request->company_id);
                                    });
                            })
                           // ->where('br.company_id', $request->company_id)
                            ->where('br.status', 1)
                            ->whereDate('br.created_at', '>=', $startOfYear)
                            ->whereDate('br.created_at', '<=', $endOfYear)
                            ->groupBy('brp.product_id');
                        
                        if (!empty($request->product_id)) {
                            $q3->where('brp.product_id', $request->product_id);
                        }
                    }, 'br', 'br.product_id', '=', 'p.id')
                    ->leftJoinSub(function($q2) use ($request, $startOfYear, $endOfYear) {
                        $q2->from('product_imports as pi')
                            ->select([
                                'pid.product_id',
                               DB::raw('SUM(pid.import_qty) as pid_import_qty'),
                            ])
                            ->join('product_import_details as pid', 'pid.parent_id', '=', 'pi.id')
                            ->whereIn('pi.type', [4, 9])
                            ->where('pi.company_id', $request->company_id)
                            ->where('pi.status', 1)
                            ->whereDate('pi.approved_time', '>=', $startOfYear)
                            ->whereDate('pi.approved_time', '<=', $endOfYear)
                            ->groupBy('pid.product_id');
                        
                        if (!empty($request->product_id)) {
                            $q2->where('pid.product_id', $request->product_id);
                        }
                    }, 'pi', 'pi.product_id', '=', 'p.id')
                    ->select('p.id as product_id',DB::raw('COALESCE(pxd_export_qty, 0) + COALESCE(hm_qty, 0) - COALESCE(pid_import_qty, 0) as export'));
        
                }, 'product_exports', function ($join) {
                    $join->on('product_exports.product_id', '=', 'p.id');
                })
                ->select([
                    'p.id as id',
                    DB::raw('SUM(sub.import_qty) as import_qty_' . $key), 
                    DB::raw('SUM(sub.export_qty) as export_qty_' . $key),
                    DB::raw('stock.qty_after as qty_before_'  . $key),
                    DB::raw('product_exports.export as export_'  . $key),
                    DB::raw('product_imports.import as import_'  . $key),
                    DB::raw('(COALESCE(sub.import_qty, 0) + COALESCE(sub.export_qty, 0) + COALESCE(stock.qty_after, 0)) as qty_after_' . $key)
                    //DB::raw('SUM(sub.qty_before) as qty_before_' .  $key),
                    //DB::raw('(SUM(sub.import_qty) + SUM(sub.export_qty) +SUM(sub.qty_before)) as qty_after_' . $key)
                ]);
        
            $tnxt_queries[$key] = self::filter($tnxt_queries[$key], $permissions, $request);
    
            $tnxt_queries[$key] = $tnxt_queries[$key]->groupBy(['p.id', 'p.name', 'p.code', 'b.name', 'pm.name']);
        }

        // Kết hợp tất cả dữ liệu tồn kho với sản phẩm
        $finalQuery = Product::fromSub(function ($query) use ($product, $currentYear, $product_tnxt, $year_stocks, $tnxt_queries) {
            $query->fromSub($product, 'p')
                ->leftJoinSub($product_tnxt, 'current_stock', function ($join) {
                    $join->on('p.id', '=', 'current_stock.id');
                });
            // Thêm các bảng tồn kho năm trước
            foreach ($year_stocks as $key => $time) {
                $query->leftJoinSub($tnxt_queries[$key], "stock_$key", function ($join) use ($key) {
                    $join->on('p.id', '=', "stock_$key.id");
                });
            }
            $query->select([
                'p.g_id',
                'p.id',
                'p.name',
                'p.product_name',
                'p.product_code',
                'p.product_type',
                'p.product_cate',
                'p.brand',
                'p.model',
                'p.unit_name',
                'p.brand_fullname',
                'p.brand_employee_id',
                'p.buy_fullname',
                'p.buy_employee_id',
                'p.brand_id',
                'p.manufacture',
                'p.manufacture_id',
                DB::raw("IFNULL(current_stock.import_qty_$currentYear, 0) as import_qty_$currentYear"),
                DB::raw("IFNULL(current_stock.export_qty_$currentYear, 0) as export_qty_$currentYear"),
                DB::raw("IFNULL(current_stock.qty_before_$currentYear, 0) as qty_before_$currentYear"),
                DB::raw("IFNULL(current_stock.qty_after_$currentYear, 0) as qty_after_$currentYear"),
                DB::raw("IFNULL(current_stock.import_$currentYear, 0) as import_$currentYear"),
                DB::raw("IFNULL(current_stock.export_$currentYear, 0) as export_$currentYear"),
            ]);

            // Thêm dữ liệu tồn kho của các năm trước vào SELECT
            foreach ($year_stocks as $key => $time) {
                $query->addSelect([
                    DB::raw("IFNULL(stock_$key.import_qty_$key, 0) as import_qty_$key"),
                    DB::raw("IFNULL(stock_$key.export_qty_$key, 0) as export_qty_$key"),
                    DB::raw("IFNULL(stock_$key.qty_before_$key, 0) as qty_before_$key"),
                    DB::raw("IFNULL(stock_$key.qty_after_$key, 0) as qty_after_$key"),
                    DB::raw("IFNULL(stock_$key.import_$key, 0) as import_$key"),
                    DB::raw("IFNULL(stock_$key.export_$key, 0) as export_$key"),
                ]);
            }
            // Lọc dữ liệu theo điều kiện tổng số lượng không bằng 0
            // $condition = "(current_stock.import_qty_$currentYear) != 0 OR (current_stock.export_qty_$currentYear) != 0 OR (current_stock.qty_before_$currentYear) != 0  OR (current_stock.import_$currentYear) != 0 OR (current_stock.export_$currentYear) != 0";
            // foreach ($year_stocks as $key => $time) {
            //     $condition .= " OR (import_qty_$key) != 0 OR (export_qty_$key) != 0 OR (qty_before_$key) != 0 OR (import_$key) != 0 OR (export_$key) != 0";
            // }
            // $query->whereRaw($condition);
        }, 'final_result');

        // 2. Lấy tồn kho hiện tại
        $product_stock = Product::fromSub(function ($q) {
            $q->select('id', 'min_stock_qty')
                ->from('products')
                ->where('status', 1);
        }, 'sub')
        ->leftJoinSub(function($query) use ($request, $from_date, $to_date, $permissions, $warehouseId, $acc_com_warehouses) {
            $select = ['p.id as sub_id'];
            $query->from('products as p')
                ->join('accounting_stocks as s', 'p.id', '=', 's.product_id')
                ->join('accounting_warehouses as aw', 'aw.id', '=', 's.accounting_warehouse_id')
                ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->leftJoin('groups as g', 'g.id', '=', 'p.group_id')
                ->whereIn('s.accounting_warehouse_id', $acc_com_warehouses);

                array_push($select, DB::raw('SUM(CASE WHEN aw.warehouse_id in ('. implode(',', $warehouseId ?? []) .') THEN s.qty ELSE 0 END) as warehouse_stock_total'));
                $query = self::filter($query, $permissions, $request);
            $query->groupBy([
                    'p.id'
                ])
                ->select($select);
        }, 'sub1', 'sub1.sub_id', '=', 'sub.id')
        ->leftJoinSub(function ($q1) use ($request, $warehouseId, $promo_warehouse_ids) {
            $select = ['as.product_id'];
            $q1->from('accounting_stocks as as')
                ->join('accounting_warehouses as aw', 'aw.id', '=', 'as.accounting_warehouse_id')
                ->whereIn('as.accounting_warehouse_id', $promo_warehouse_ids);
            array_push($select, DB::raw('SUM(CASE WHEN aw.warehouse_id in ('. implode(',', $warehouseId ?? []) .') THEN as.qty ELSE 0 END) as warehouse_km_stock_total'));
            $q1->select($select)
                ->groupBy('as.product_id');
        }, 'as', function ($join) {
            $join->on('sub.id', '=', 'as.product_id');
        })
        ->leftJoinSub(function ($q2) use ($request, $warehouseId) {
            $select = [DB::raw('hd.product_id as h_product_id')];
            $q2->from('hold_details as hd')
                ->where('hd.company_id', $request->company_id);
            if ($warehouseId) {
                $q2->whereIn('hd.warehouse_id', $warehouseId);
            }
            array_push($select, DB::raw('SUM(CASE WHEN hd.warehouse_id in ('. implode(',', $warehouseId ?? []) .') THEN hd.qty ELSE 0 END) as warehouse_hold_total'));
            $q2->select($select)
                ->groupBy('hd.product_id');
        }, 'hd', function ($join) {
            $join->on('sub.id', '=', 'hd.h_product_id');
        })
        ->leftJoinSub(function ($q3) use ($request, $warehouseId) {
            $select = [DB::raw('werd.product_id as werd_product_id')];
            $q3->from('warehouse_export_request_details as werd')
                ->join('warehouse_export_requests as wer','werd.parent_id','=','wer.id')
                ->join('product_export_requests as pr', 'wer.product_export_request_id', '=', 'pr.id')
                ->where('wer.is_complete', false)
                ->where('wer.status', '!=', 3)
                ->where('wer.status', '!=', 5)
                ->where('werd.need_export', true)
                ->where('wer.company_id', $request->company_id);

            if ($warehouseId) {
                $q3->whereIn('wer.warehouse_id', $warehouseId);
            }

            array_push($select, DB::raw('SUM(CASE WHEN wer.warehouse_id in ('. implode(',', $warehouseId ?? []) .') THEN werd.export_total_qty ELSE 0 END) as  wer_total'));
            $q3->select($select)
                ->groupBy('werd.product_id');
        }, 'werd', function ($join) {
            $join->on('sub.id', '=', 'werd.werd_product_id');
        })
        ->leftJoinSub(function ($q4) use ($request, $warehouseId) {
            $select = [DB::raw('werd.product_id as werd_product_id_type')];
            $q4->from('warehouse_export_request_details as werd')
                ->join('warehouse_export_requests as wer','werd.parent_id','=','wer.id')
                ->join('product_export_requests as pr', 'wer.product_export_request_id', '=', 'pr.id')
                ->where('wer.is_complete', false)
                ->where('wer.status', '!=', 3)
                ->where('wer.status', '!=', 5)
                ->where('werd.need_export', true)
                ->where('wer.company_id', $request->company_id)
                ->where('pr.type', ExportModel::XUAT_KM_HD_HANG);
            
            if ($warehouseId) {
                $q4->whereIn('wer.warehouse_id', $warehouseId);
            }

            array_push($select, DB::raw('SUM(CASE WHEN wer.warehouse_id in ('. implode(',', $warehouseId ?? []) .') THEN werd.export_total_qty ELSE 0 END) as wer_km_total'));
            $q4->select($select)
                ->groupBy('werd.product_id');
        }, 'werd_type', function ($join) {
            $join->on('sub.id', '=', 'werd_type.werd_product_id_type');
        })
        ->leftJoinSub(function ($q5) use ($request) {
            $select = [DB::raw('prd.product_id as prd_product_id')];
            $q5->from('prepick_details as prd')
                ->where('prd.company_id', $request->company_id);
            array_push($select, DB::raw('SUM(prd.qty) as total_prepick'));
            $q5->select($select)
                ->groupBy('prd.product_id');
        }, 'prd', function ($join) {
            $join->on('sub.id', '=', 'prd.prd_product_id');
        })
        ->leftJoinSub(function ($q6) use ($request, $from_date, $to_date) {
            $q6->fromSub(function($io) use ($request, $from_date, $to_date) {
                $select = [
                    'or.id as or_rdp2_id',
                    'd.id as d_id',
                    'p.product_id as orpd2_product_id', 
                    'd.arriving_qty',
                    DB::raw('COALESCE(ic.expected_time, ip.expected_time) AS expected_time')
                ];
                $io->from('order_request_product_detail2 as d')
                ->join('order_request_product2 as p', 'p.id', '=', 'd.parent_id')
                ->join('order_request2 as or', 'or.id', '=', 'd.order_request2_id')
                ->join('product_units as pu', function($join) {
                    $join->on('pu.product_id', '=', 'p.product_id')->on('pu.unit_id', '=', 'p.unit_id');
                })
                ->leftJoin('buy_contract_product_detail2 as ic', 'ic.order_request_detail2_id', '=', 'd.id')
                ->leftJoin('purchase_invoice_product_delivery_customers as ip', 'ip.order_request_detail2_id', '=', 'd.id')
                ->where('or.status', OrderRequest2::DA_DUYET)
                ->where('d.status', '!=', 0)
                ->where('d.created_at', '>', '2024-07-01 01:00:00')
                ->where('d.arriving_qty', '>', 0)
                ->where('or.company_id', $request->company_id);
                if (!empty($request->product_id)) {
                    $io->where('p.product_id', $request->product_id);
                }
                if (!empty($from_date)) {
                    $io->where('or.created_at', '>=', $from_date);
                }
        
                if (!empty($to_date)) {
                    $io->where('or.created_at', '<=', addDay($to_date));
                }
                $io->select($select);
                    //->groupBy(['p.product_id', 'd.id']);
                }, 'io')
                ->select(
                    [
                        'io.orpd2_product_id', 
                        DB::raw('JSON_ARRAYAGG(io.expected_time) as emp_request2_expected_time_ary'),
                        DB::raw('JSON_ARRAYAGG(io.or_rdp2_id) as emp_order_request2_ary'),
                        DB::raw('SUM(io.arriving_qty) as employee_order')
                    ]
                )
                ->groupBy('io.orpd2_product_id')
                ->havingRaw('(SUM(io.arriving_qty) > 0)');
        }, 'orpd2', function ($join) {
            $join->on('sub.id', '=', 'orpd2.orpd2_product_id');
        })
        ->leftJoinSub(function ($q7) use ($request, $from_date, $to_date) {
            // $select = [
			// 	'p.product_id as orsp2_product_id', DB::raw('SUM(p.arriving_qty) as stock_order'),
            //     DB::raw('JSON_ARRAYAGG(or.id) as order_request2_ary'),
			// ];
            $q7->fromSub(function($io) use ($request, $from_date, $to_date) {
                $select = [
                    'or.id as id_o',
                    'p.product_id as orsp2_product_id', 
                    'p.arriving_qty'
                   // DB::raw('JSON_ARRAYAGG(or.id) as inland_order_request_new_ary'),
                    // DB::raw('SUM(p.arriving_qty) as inland_stock_order')
                ];
                $io->from('order_request_product2 as p')
                ->join('order_request2 as or', 'or.id', '=', 'p.parent_id')
                ->join('product_units as pu', function($join) {
                    $join->on('pu.product_id', '=', 'p.product_id')->on('pu.unit_id', '=', 'p.unit_id');
                })
                ->where('or.status', OrderRequest2::DA_DUYET)
                ->where('p.arriving_qty', '>', 0)
                ->where('p.created_at', '>', '2024-07-01 01:00:00')
                ->where('or.company_id', $request->company_id);
            if (!empty($request->product_id)) {
                $io->where('p.product_id', $request->product_id);
            }
            if (!empty($from_date)) {
                $io->where('or.created_at', '>=', $from_date);
            }
    
            if (!empty($to_date)) {
                $io->where('or.created_at', '<=', addDay($to_date));
            }
            $io->select($select)
                ->groupBy(['p.product_id', 'or.id']);
            }, 'io')
            ->leftJoinSub(function($io1)  use ($request, $from_date, $to_date) {
                $io1->from('purchase_invoice_product_delivery_customers as ip')
                    ->select([
                        'ior.id as or_id',
                        'iop.product_id as iop2_product_id',
                        DB::raw('COALESCE(ic.expected_time, ip.expected_time) AS expected_time')
                    ]
                    )
                    ->join('order_request2 as ior', 'ior.id', '=', 'ip.order_request2_id')
                    ->join('order_request_product2 as iop', 'iop.parent_id', '=', 'ior.id')
                    ->leftJoin('buy_contract_product_detail2 as ic', 'ic.purchase_invoice_customer_id', '=', 'ip.id')
                    ->whereNotNull('ip.order_request2_id')
                    ->where('ip.type', 2)
                    ->where('ior.status', OrderRequest2::DA_DUYET)
                    ->groupBy(['iop.product_id', 'ior.id']);
                if (!empty($request->product_id)) {
                    $io1->where('iop.product_id', $request->product_id);
                }
            }, 'io1', function($join) {
                $join->on('io.orsp2_product_id', '=', 'io1.iop2_product_id')
                    ->on('io.id_o', '=', 'io1.or_id');
            })
            ->select(
                [
                    'io.orsp2_product_id', 
                    DB::raw('JSON_ARRAYAGG(io1.expected_time) as request2_expected_time_ary'),
                    DB::raw('JSON_ARRAYAGG(io.id_o) as order_request2_ary'),
                    DB::raw('SUM(io.arriving_qty) as stock_order')
                ]
            )
            ->groupBy('io.orsp2_product_id')
            ->havingRaw('(SUM(io.arriving_qty) > 0)');
        }, 'orsp2', function ($join) {
            $join->on('sub.id', '=', 'orsp2.orsp2_product_id');
        })
        ->leftJoinSub(function ($q8) use ($request) {
            $q8->fromSub(function($io) use ($request) {
                $select = [
                    'or.id as i_or_rdp2_id',
                    'd.id as i_d_id',
                    'p.product_id as i_orpd2_product_id', 
                    'd.arriving_qty',
                    DB::raw('COALESCE(ic.expected_time, ip.expected_time) AS expected_time')
                ];

                $io->from('inland_order_request_new_product_details as d')
                    ->join('inland_order_request_new_products as p', 'p.id', '=', 'd.parent_id')
                    ->join('inland_order_request_news as or', 'or.id', '=', 'd.inland_order_request_new_id')
                    ->leftJoin('inland_buy_contract_new_product_details as ic', 'ic.inland_order_request_new_detail_id', '=', 'd.id')
                    ->leftJoin('inland_purchase_invoice_product_delivery_customers as ip', 'ip.inland_order_request_new_detail_id', '=', 'd.id')
                    ->join('product_units as pu', function($join) {
                        $join->on('pu.product_id', '=', 'p.product_id')
                             ->on('pu.unit_id', '=', 'p.unit_id');
                    })
                    ->where('or.status', InlandOrderRequestNew::DA_DUYET)
                    ->where('d.created_at', '>', '2024-07-01 01:00:00')
                    ->where('or.company_id', $request->company_id)
                    ->where('d.arriving_qty', '>', 0);
                if (!empty($request->product_id)) {
                    $io->where('p.product_id', $request->product_id);
                }
                if (!empty($from_date)) {
                    $io->where('or.created_at', '>=', $from_date);
                }
        
                if (!empty($to_date)) {
                    $io->where('or.created_at', '<=', addDay($to_date));
                }
                $io->select($select);
            }, 'io')
            ->select(
                [
                    'io.i_orpd2_product_id', 
                    DB::raw('JSON_ARRAYAGG(io.expected_time) as emp_inland_expected_time_ary'),
                    DB::raw('JSON_ARRAYAGG(io.i_or_rdp2_id) as emp_inland_order_request_news_ary'),
                    DB::raw('SUM(io.arriving_qty) as inland_employee_order')
                ]
            )
            ->groupBy('io.i_orpd2_product_id')
            ->havingRaw('(SUM(io.arriving_qty) > 0)');
        }, 'iorpd2', function ($join) {
            $join->on('sub.id', '=', 'iorpd2.i_orpd2_product_id');
        })
        ->leftJoinSub(function ($q9) use ($request, $from_date, $to_date) {
            $q9->fromSub(function($io) use ($request, $from_date, $to_date) {
                $select = [
                    'or.id as id_o',
                    'p.product_id as iosp2_product_id', 
                    'p.arriving_qty'
                   // DB::raw('JSON_ARRAYAGG(or.id) as inland_order_request_new_ary'),
                    // DB::raw('SUM(p.arriving_qty) as inland_stock_order')
                ];
                $io->from('inland_order_request_new_products as p')
                ->join('inland_order_request_news as or', 'or.id', '=', 'p.parent_id')
                ->where('or.status', InlandOrderRequestNew::DA_DUYET)
                ->where('p.created_at', '>', '2024-07-01 01:00:00')
                ->where('p.arriving_qty', '>', 0)
                ->where('or.company_id', $request->company_id);
            if (!empty($request->product_id)) {
                $io->where('p.product_id', $request->product_id);
            }
            if (!empty($from_date)) {
                $io->where('or.created_at', '>=', $from_date);
            }
    
            if (!empty($to_date)) {
                $io->where('or.created_at', '<=', addDay($to_date));
            }
            $io->select($select)
                ->groupBy(['p.product_id', 'or.id']);
            }, 'io')
            ->leftJoinSub(function($io1)  use ($request, $from_date, $to_date) {
                $io1->from('inland_purchase_invoice_product_delivery_customers as ip')
                    ->select([
                        'ior.id as or_id',
                        'iop.product_id as iop_product_id',
                        DB::raw('COALESCE(ic.expected_time, ip.expected_time) AS expected_time')
                    ]
                    )
                    ->join('inland_order_request_news as ior', 'ior.id', '=', 'ip.inland_order_request_new_id')
                    ->join('inland_order_request_new_products as iop', 'iop.parent_id', '=', 'ior.id')
                    ->leftJoin('inland_buy_contract_new_product_details as ic', 'ic.inland_purchase_invoice_customer_id', '=', 'ip.id')
                    ->whereNotNull('ip.inland_order_request_new_id')
                    ->where('ip.type', 2)
                    ->where('ior.status', InlandOrderRequestNew::DA_DUYET)
                    ->groupBy(['iop.product_id', 'ior.id']);
                if (!empty($request->product_id)) {
                    $io1->where('iop.product_id', $request->product_id);
                }
            }, 'io1', function($join) {
                $join->on('io.iosp2_product_id', '=', 'io1.iop_product_id')
                    ->on('io.id_o', '=', 'io1.or_id');
            })
            ->select(
                [
                    'io.iosp2_product_id', 
                    DB::raw('JSON_ARRAYAGG(io1.expected_time) as expected_time_ary'),
                    DB::raw('JSON_ARRAYAGG(io.id_o) as inland_order_request_new_ary'),
                    DB::raw('SUM(io.arriving_qty) as inland_stock_order')
                ]
            )
            ->groupBy('io.iosp2_product_id');
        }, 'iosp2', function ($join) {
            $join->on('sub.id', '=', 'iosp2.iosp2_product_id');
        })
        ->leftJoinSub(function ($q10) use ($request, $from_date, $to_date) {
            $select = [
				'p.product_id as pier_product_id', DB::raw('SUM(p.qty) as product_import_employee_order'),
                DB::raw('JSON_ARRAYAGG(pir.id) as product_import_request_ary'),
			];
            $q10->from('product_import_request_details as p')
                ->join('product_import_requests as pir', 'pir.id', '=', 'p.parent_id')
                ->whereNotIn('pir.status', [3,2,6,5])
                ->whereNotIn('pir.type', [1,2,11,14,15])
                ->where('pir.company_id', $request->company_id);
            if (!empty($request->product_id)) {
                $q10->where('p.product_id', $request->product_id);
            }

            if (!empty($from_date)) {
                $q10->where('p.created_at', '>=', $from_date);
            }
    
            if (!empty($to_date)) {
                $q10->where('p.created_at', '<=', addDay($to_date));
            }
            $q10->select($select)
                ->groupBy('p.product_id');
        }, 'pier', function ($join) {
            $join->on('sub.id', '=', 'pier.pier_product_id');
        })
        ->leftJoinSub(function ($q18) use ($request, $from_date, $to_date) {
            $select = [
				'p.product_id as pibe_product_id', 
                DB::raw('SUM(p.qty) as product_import_buy_employee'),
                DB::raw('JSON_ARRAYAGG(pir.id) as emp_product_import_request_ary'),
			];

            $q18->from('product_import_request_details as p')
                ->join('product_import_requests as pir', 'pir.id', '=', 'p.parent_id')
                ->whereNotIn('pir.status', [3,2,6,5])
                ->where('pir.company_id', $request->company_id)
                ->where('pir.type', 2);
            if (!empty($request->product_id)) {
                $q18->where('p.product_id', $request->product_id);
            }
            if (!empty($from_date)) {
                $q18->where('p.created_at', '>=', $from_date);
            }
    
            if (!empty($to_date)) {
                $q18->where('p.created_at', '<=', addDay($to_date));
            }
            $q18->select($select)
                ->havingRaw('(SUM(p.qty) > 0)')
                ->groupBy('p.product_id');
        }, 'pibe', function ($join) {
            $join->on('sub.id', '=', 'pibe.pibe_product_id');
        })
        ->leftJoinSub(function ($q14) use ($request, $from_date, $to_date) {
            $select = [
				'wird.product_id as wird_product_id', DB::raw('SUM(wird.qty) as warehouse_product_import_rd'),
                DB::raw('JSON_ARRAYAGG(wir.id) as warehouse_import_request_ary'),
			];
            $q14->from('warehouse_import_request_details as wird')
                ->join('warehouse_import_requests as wir', 'wir.id', '=', 'wird.parent_id')
                ->whereNotIn('wir.status', [3,4,5])
                ->whereIn('wir.type', [10])
                ->where('wir.company_id', $request->company_id);
            if (!empty($request->product_id)) {
                $q14->where('wird.product_id', $request->product_id);
            }
            if (!empty($from_date)) {
                $q14->where('wir.created_at', '>=', $from_date);
            }
    
            if (!empty($to_date)) {
                $q14->where('wir.created_at', '<=', addDay($to_date));
            }
            $q14->select($select)
                ->groupBy('wird.product_id');
        }, 'wird', function ($join) {
            $join->on('sub.id', '=', 'wird.wird_product_id');
        })
        ->leftJoinSub(function ($q15) use ($request, $from_date, $to_date) {
            $select = [
				'wil.product_id as wil_product_id', DB::raw('SUM(wil.qty) as warehouse_product_import_r'),
                DB::raw('JSON_ARRAYAGG(wi.id) as warehouse_import_ary'),
			];
            $q15->from('warehouse_import_lots as wil')
                ->join('warehouse_imports as wi', 'wi.id', '=', 'wil.parent_id')
                ->whereNotIn('wi.status', [3,4,1,8,5,6])
                ->whereIn('wi.type', [8])
                ->where('wi.company_id', $request->company_id);
            if (!empty($request->product_id)) {
                $q15->where('wil.product_id', $request->product_id);
            }
            if (!empty($from_date)) {
                $q15->where('wi.created_at', '>=', $from_date);
            }
    
            if (!empty($to_date)) {
                $q15->where('wi.created_at', '<=', addDay($to_date));
            }
            $q15->select($select)
                ->groupBy('wil.product_id');
        }, 'wil', function ($join) {
            $join->on('sub.id', '=', 'wil.wil_product_id');
        })
        ->leftJoinSub(function ($q16) use ($request, $from_date, $to_date) {
            // $select = [
			// 	'd.product_id as ponk_product_id', DB::raw('SUM(d.arriving_qty) AS stock_po_arriving_qty'),
            //     DB::raw('JSON_ARRAYAGG(os.id) as order_summary2_ary'),
			// ];
            $q16->fromSub(function($io) use ($request, $from_date, $to_date) {
                $select = [
                    'os.id as os_id',
                    'd.product_id as ponk_product_id', 
                    'd.arriving_qty'
                ];
                $io->from('order_summary2 as os')
                    ->join('order_summary_product2 as d', 'd.parent_id', '=', 'os.id')
                    ->whereIn('os.status', [1])
                    ->where('d.created_at', '>', '2024-07-01 01:00:00')
                    ->where('os.company_id', $request->company_id);
                if (!empty($request->product_id)) {
                    $io->where('d.product_id', $request->product_id);
                }
                if (!empty($from_date)) {
                    $io->where('os.created_at', '>=', $from_date);
                }
        
                if (!empty($to_date)) {
                    $io->where('os.created_at', '<=', addDay($to_date));
                }
                $io->select($select)
                    ->groupBy(['d.product_id', 'os.id']);
                }, 'io')
                ->leftJoinSub(function($io1)  use ($request, $from_date, $to_date) {
                    $io1->from('purchase_invoices as pi')
                        ->select([
                            'os2.id as os2_id',
                            'pip.product_id as pip_product_id',
                            DB::raw('COALESCE(ic.expected_time, pipdc.expected_time) AS expected_time')
                        ])
                        ->join('order_summary2 as os2', 'os2.id', '=', 'pi.order_summary2_id')
                        ->join('purchase_invoice_products as pip', 'pip.purchase_invoice_id', '=', 'pi.id')
                        ->join('purchase_invoice_product_deliveries as pipd', 'pipd.purchase_invoice_product_id', '=', 'pip.id')
                        ->join('purchase_invoice_product_delivery_customers as pipdc', 'pipdc.pi_product_delivery_id', '=', 'pipd.id')
                        ->leftJoin('buy_contract_product_detail2 as ic', 'ic.purchase_invoice_customer_id', '=', 'pipdc.id')
                        ->whereNull('pipdc.order_request2_id')
                        ->where('pipdc.type', 2)
                        ->whereRaw('pipdc.order_request2_id is null')
                        ->groupBy(['pip.product_id', 'os2.id']);
                    if (!empty($request->product_id)) {
                        $io1->where('pip.product_id', $request->product_id);
                    }
                }, 'io1', function($join) {
                    $join->on('io.ponk_product_id', '=', 'io1.pip_product_id')
                        ->on('io.os_id', '=', 'io1.os2_id');
                })
                ->select(
                    [
                        'io.ponk_product_id', 
                        DB::raw('SUM(io.arriving_qty) AS stock_po_arriving_qty'),
                        DB::raw('JSON_ARRAYAGG(io.os_id) as order_summary2_ary'),
                        DB::raw('JSON_ARRAYAGG(io1.expected_time) as order_summary2_expected_time_ary'),
            
                    ]
                )
                ->groupBy('io.ponk_product_id')
                ->havingRaw('(SUM(io.arriving_qty) > 0)');
        }, 'ponk', function ($join) {
            $join->on('sub.id', '=', 'ponk.ponk_product_id');
        })
        ->leftJoinSub(function ($q17) use ($request, $from_date, $to_date) {
            $q17->fromSub(function($io) use ($request, $from_date, $to_date) {
                $select = [
                    'os.id as os_id',
                    'd.product_id as potn_product_id', 
                    'd.arriving_qty'
                ];
                $io->from('inland_order_summary_news as os')
                    ->join('inland_order_summary_new_products as d', 'd.parent_id', '=', 'os.id')
                    ->whereIn('os.status', [1])
                    ->where('d.created_at', '>', '2024-07-01 01:00:00')
                    ->where('os.company_id', $request->company_id);
                if (!empty($request->product_id)) {
                    $io->where('d.product_id', $request->product_id);
                }
                if (!empty($from_date)) {
                    $io->where('os.created_at', '>=', $from_date);
                }
        
                if (!empty($to_date)) {
                    $io->where('os.created_at', '<=', addDay($to_date));
                }
                $io->select($select)
                    ->groupBy(['d.product_id', 'os.id']);
                }, 'io')
                ->leftJoinSub(function($io1)  use ($request, $from_date, $to_date) {
                    $io1->from('inland_purchase_invoices as pi')
                        ->select([
                            'os2.id as os2_id',
                            'pip.product_id as pip_product_id',
                            DB::raw('COALESCE(ic.expected_time, pipdc.expected_time) AS expected_time')
                        ])
                        ->join('inland_order_summary_news as os2', 'os2.id', '=', 'pi.inland_order_summary_new_id')
                        ->join('inland_purchase_invoice_products as pip', 'pip.inland_purchase_invoice_id', '=', 'pi.id')
                        ->join('inland_purchase_invoice_product_deliveries as pipd', 'pipd.inland_purchase_invoice_product_id', '=', 'pip.id')
                        ->join('inland_purchase_invoice_product_delivery_customers as pipdc', 'pipdc.inland_pi_product_delivery_id', '=', 'pipd.id')
                        ->leftJoin('inland_buy_contract_new_product_details as ic', 'ic.inland_purchase_invoice_customer_id', '=', 'pipdc.id')
                        ->whereNull('pipdc.inland_order_request_new_id')
                        ->where('pipdc.type', 2)
                        ->groupBy(['pip.product_id', 'os2.id']);
                    if (!empty($request->product_id)) {
                        $io1->where('pip.product_id', $request->product_id);
                    }
                }, 'io1', function($join) {
                    $join->on('io.potn_product_id', '=', 'io1.pip_product_id')
                        ->on('io.os_id', '=', 'io1.os2_id');
                })
                ->select(
                    [
                        'io.potn_product_id', 
                        DB::raw('SUM(io.arriving_qty) AS stock_po_tn_arriving_qty'),
                        DB::raw('JSON_ARRAYAGG(io.os_id) as inland_order_summary_new_ary'),
                        DB::raw('JSON_ARRAYAGG(io1.expected_time) as inland_order_summary_new_expected_time_ary'),
            
                    ]
                )
                ->groupBy('io.potn_product_id')
                ->havingRaw('(SUM(io.arriving_qty) > 0)');
        }, 'potn', function ($join) {
            $join->on('sub.id', '=', 'potn.potn_product_id');
        })
        ->leftJoinSub(function ($q13) use ($request, $from_date, $to_date) {
            $select = [
				'd.product_id as ios_product_id', DB::raw('SUM(COALESCE(d.addition, 0)) AS stock_po_tn_total_qty'),
                DB::raw('JSON_ARRAYAGG(os.id) as inland_summary2_id_ary')
			];
            $q13->from('inland_order_summary_news as os')
                ->join('inland_order_summary_new_products as d', 'd.parent_id', '=', 'os.id')
                ->leftJoin('inland_purchase_invoices as pi', 'pi.inland_order_summary_new_id', '=', 'os.id')
                ->whereNotIn('os.status', [3, 0])
                ->where(function($u) {
                    $u->where('pi.status', '!=', 1)
                        ->orWhereNull('pi.status');
                })
                ->where('os.company_id', $request->company_id);
            if (!empty($request->product_id)) {
                $q13->where('d.product_id', $request->product_id);
            }
            if (!empty($from_date)) {
                $q13->where('os.created_at', '>=', $from_date);
            }
    
            if (!empty($to_date)) {
                $q13->where('os.created_at', '<=', addDay($to_date));
            }
            $q13->select($select)
                ->groupBy('d.product_id');
        }, 'ios', function ($join) {
            $join->on('sub.id', '=', 'ios.ios_product_id');
        })
        ->leftJoinSub(function ($q11) use ($request, $rootOrderRequestId, $rootInlandOrderRequestId, $from_date, $to_date) {
            $select = [
				'rorp.product_id as rorp_product_id', DB::raw('SUM(rorp.order_company_request_qty) AS stock_total_qty'),
                DB::raw('JSON_ARRAYAGG(ror.id) as ror_id_ary')
			];
            $q11->from('root_order_request_products as rorp')
                ->join('root_order_requests as ror', 'rorp.parent_id', '=', 'ror.id')
                ->whereNotIn('ror.status', [1, 5])
                ->where('ror.company_id', $request->company_id);

            if ($rootOrderRequestId) {
                $q11->whereNotIn('ror.id', $rootOrderRequestId);
            }

            if ($rootInlandOrderRequestId) {
                $q11->whereNotIn('ror.id', $rootInlandOrderRequestId);
            }

            if (!empty($request->product_id)) {
                $q11->where('rorp.product_id', $request->product_id);
            }
            if (!empty($from_date)) {
                $q11->where('ror.created_at', '>=', $from_date);
            }
    
            if (!empty($to_date)) {
                $q11->where('ror.created_at', '<=', addDay($to_date));
            }
            $q11->select($select)
                ->groupBy('rorp.product_id');
        }, 'rorp', function ($join) {
            $join->on('sub.id', '=', 'rorp.rorp_product_id');
        })
        ->leftJoinSub(function ($q19) use ($request, $rootOrderRequestId, $rootInlandOrderRequestId, $from_date, $to_date) {
            $select = [
				'rorp.product_id as emp_rorp_product_id', DB::raw('SUM(CASE WHEN rorpd.qty = 0 THEN rorpd.request_qty ELSE rorpd.qty END) AS emp_stock_total_qty'),
                DB::raw('JSON_ARRAYAGG(ror.id) as emp_ror_id_ary')
			];
            $q19->from('root_order_request_product_details as rorpd')
                ->join('root_order_request_products as rorp', 'rorpd.parent_id', '=', 'rorp.id')
                ->join('root_order_requests as ror', 'rorp.parent_id', '=', 'ror.id')
                ->whereNotIn('ror.status', [1, 5])
                ->whereNotIn('ror.id', $rootOrderRequestId)
                ->whereNotIn('ror.id', $rootInlandOrderRequestId)
                ->where('ror.company_id', $request->company_id);

            if (!empty($request->product_id)) {
                $q19->where('rorp.product_id', $request->product_id);
            }
            if (!empty($from_date)) {
                $q19->where('ror.created_at', '>=', $from_date);
            }
    
        if (!empty($to_date)) {
                $q19->where('ror.created_at', '<=', addDay($to_date));
            }
            $q19->select($select)
                ->groupBy('rorp.product_id');
        }, 'emp_rorp', function ($join) {
            $join->on('sub.id', '=', 'emp_rorp.emp_rorp_product_id');
        })
        ->leftJoinSub(function ($q20) use ($request, $inlandOrderRequestIds, $from_date, $to_date) {
            $select = [
				'iorp.product_id as mn_emp_rorp_product_id', DB::raw('SUM(iorpd.qty) AS mn_emp_stock_total_qty'),
                DB::raw('JSON_ARRAYAGG(ior.id) as mn_emp_ior_id_ary')
			];
            $q20->from('inland_order_request_product_details as iorpd')
                ->join('inland_order_request_products as iorp', 'iorpd.parent_id', '=', 'iorp.id')
                ->join('inland_order_requests as ior', 'iorp.parent_id', '=', 'ior.id')
                ->whereNotIn('ior.status', [3, 0])
                ->whereNotIn('ior.id', $inlandOrderRequestIds)
                ->where('ior.company_id', $request->company_id);

            if (!empty($request->product_id)) {
                $q20->where('iorp.product_id', $request->product_id);
            }
            if (!empty($from_date)) {
                $q20->where('ior.created_at', '>=', $from_date);
            }
    
            if (!empty($to_date)) {
                $q20->where('ior.created_at', '<=', addDay($to_date));
            }
            $q20->select($select)
                ->groupBy('iorp.product_id');
        }, 'emp_rorp_mn', function ($join) {
            $join->on('sub.id', '=', 'emp_rorp_mn.mn_emp_rorp_product_id');
        })
        ->leftJoinSub(function ($q12) use ($request, $from_date, $to_date) {
            $select = [
				'd.product_id as os_product_id', DB::raw('SUM(COALESCE(d.addition, 0)) AS stock_po_nk_total_qty'),
                DB::raw('JSON_ARRAYAGG(os.id) as summary2_id_ary')
			];
            $q12->from('order_summary2 as os')
                ->join('order_summary_product2 as d', 'd.parent_id', '=', 'os.id')
                ->leftJoin('purchase_invoices as pi', 'pi.order_summary2_id', '=', 'os.id')
                ->whereNotIn('os.status', [3, 0])
                ->where(function($u) {
                    $u->where('pi.status', '!=', 1)
                        ->orWhereNull('pi.status');
                })
                ->where('os.company_id', $request->company_id);
            if (!empty($request->product_id)) {
                $q12->where('d.product_id', $request->product_id);
            }
            if (!empty($from_date)) {
                $q12->where('os.created_at', '>=', $from_date);
            }
    
            if (!empty($to_date)) {
                $q12->where('os.created_at', '<=', addDay($to_date));
            }
            $q12->select($select)
                ->groupBy('d.product_id');
        }, 'os', function ($join) {
            $join->on('sub.id', '=', 'os.os_product_id');
        });
        $select = ['*'];
        array_push($select, DB::raw('
        CASE WHEN (
            COALESCE(warehouse_stock_total, 0) -
            COALESCE(warehouse_km_stock_total, 0) -
            COALESCE(warehouse_hold_total, 0) -
            COALESCE(total_prepick, 0) -
            COALESCE(wer_total, 0)
        ) < 0 THEN 0
        ELSE (
            COALESCE(warehouse_stock_total, 0) -
            COALESCE(warehouse_km_stock_total, 0) -
            COALESCE(warehouse_hold_total, 0) -
            COALESCE(total_prepick, 0) -
            COALESCE(wer_total, 0)
        ) END AS stock_can_sale'));
        array_push($select, DB::raw('
        CASE WHEN (
            COALESCE(warehouse_km_stock_total, 0) -
            COALESCE(wer_km_total, 0)
        ) < 0 THEN 0
        ELSE (
            COALESCE(warehouse_km_stock_total, 0) -
            COALESCE(wer_km_total, 0)
        ) END AS stock_can_export'));

        array_push($select, DB::raw('(COALESCE(inland_stock_order, 0) +
        COALESCE(stock_order, 0) + COALESCE(product_import_employee_order, 0) + COALESCE(warehouse_product_import_rd, 0) + COALESCE(warehouse_product_import_r, 0)  + COALESCE(stock_po_arriving_qty, 0) + COALESCE(stock_po_tn_arriving_qty, 0)) AS display_stock_order'));
        array_push($select, DB::raw('(COALESCE(stock_po_tn_total_qty, 0) +
        COALESCE(stock_total_qty, 0) + COALESCE(stock_po_nk_total_qty, 0)) AS total_stock_qty'));

        array_push($select, DB::raw('(COALESCE(mn_emp_stock_total_qty, 0) +
        COALESCE(emp_stock_total_qty, 0)) AS emp_total_stock_qty'));

        array_push($select, DB::raw('(COALESCE(employee_order, 0) +
        COALESCE(inland_employee_order, 0) +
        COALESCE(product_import_buy_employee, 0)) AS display_employee_order'));

        $product_stock = $product_stock->select($select);
        $product_stock_after = Product::fromSub($product_stock, 'product_stock_after')
        ->select([
            'product_stock_after.id',
            'product_stock_after.request2_expected_time_ary',
            'product_stock_after.order_request2_ary',
            'product_stock_after.emp_request2_expected_time_ary',
            'product_stock_after.emp_order_request2_ary',
            'product_stock_after.expected_time_ary',
            'product_stock_after.inland_order_request_new_ary',
            'product_stock_after.emp_inland_expected_time_ary',
            'product_stock_after.emp_inland_order_request_news_ary',
            'product_stock_after.product_import_request_ary',
            'product_stock_after.emp_product_import_request_ary',
            'product_stock_after.warehouse_import_request_ary',
            'product_stock_after.warehouse_import_ary',
            'product_stock_after.order_summary2_expected_time_ary',
            'product_stock_after.order_summary2_ary',
            'product_stock_after.inland_order_summary_new_expected_time_ary',
            'product_stock_after.inland_order_summary_new_ary',
            'product_stock_after.min_stock_qty',
            'product_stock_after.stock_can_sale',
            'product_stock_after.total_prepick',
            DB::raw('
                CASE 
                    WHEN COALESCE(min_stock_qty, 0) <= 0 THEN 0
                    WHEN (COALESCE(min_stock_qty, 0) - (COALESCE(stock_can_export, 0) + COALESCE(stock_can_sale, 0) + COALESCE(display_stock_order, 0))) < 0 
                    THEN 0
                    ELSE (
                        COALESCE(min_stock_qty, 0) - (COALESCE(stock_can_export, 0) + COALESCE(stock_can_sale, 0) + COALESCE(display_stock_order, 0))
                    ) 
                END AS stock_setting_stock
            '),
            'product_stock_after.total_stock_qty',
            'product_stock_after.emp_total_stock_qty',
            'product_stock_after.emp_ror_id_ary',
            'product_stock_after.mn_emp_ior_id_ary',
            'product_stock_after.display_stock_order',
            'product_stock_after.display_employee_order',
            'product_stock_after.inland_summary2_id_ary',
            'product_stock_after.summary2_id_ary',
            'product_stock_after.ror_id_ary',
            DB::raw('(COALESCE(stock_can_export, 0) + COALESCE(stock_can_sale, 0)) AS stock_can_sale_export'),
        ]);

        // Tổng hợp giá trị
        $result = Product::fromSub(function ($query) use ($finalQuery, $product_stock_after) {
            $query->fromSub($finalQuery, 'finalQuery')
                ->leftJoinSub($product_stock_after, 'product_stock_after', function ($join) {
                    $join->on('finalQuery.id', '=', 'product_stock_after.id');
                })
                ->select([
                'finalQuery.*',
                'product_stock_after.request2_expected_time_ary',
                'product_stock_after.order_request2_ary',
                'product_stock_after.emp_request2_expected_time_ary',
                'product_stock_after.emp_order_request2_ary',
                'product_stock_after.expected_time_ary',
                'product_stock_after.inland_order_request_new_ary',
                'product_stock_after.emp_inland_expected_time_ary',
                'product_stock_after.emp_inland_order_request_news_ary',
                'product_stock_after.product_import_request_ary',
                'product_stock_after.emp_product_import_request_ary',
                'product_stock_after.warehouse_import_request_ary',
                'product_stock_after.warehouse_import_ary',
                'product_stock_after.order_summary2_expected_time_ary',
                'product_stock_after.order_summary2_ary',
                'product_stock_after.inland_order_summary_new_expected_time_ary',
                'product_stock_after.inland_order_summary_new_ary',
                'product_stock_after.min_stock_qty',
                'product_stock_after.stock_can_sale',
                'product_stock_after.total_prepick',
                'product_stock_after.stock_setting_stock',
                'product_stock_after.total_stock_qty',
                'product_stock_after.emp_total_stock_qty',
                'product_stock_after.emp_ror_id_ary',
                'product_stock_after.mn_emp_ior_id_ary',
                'product_stock_after.display_stock_order',
                'product_stock_after.display_employee_order',
                'product_stock_after.stock_can_sale_export',
                'product_stock_after.inland_summary2_id_ary',
                'product_stock_after.summary2_id_ary',
                'product_stock_after.ror_id_ary',
            ]);
        }, 'result');

        if ($request->check_in_stock == 1) {
            $result = $result->where('stock_setting_stock', '>', 0);
        } else if ($request->check_in_stock == 2) {
            $result = $result->where('stock_setting_stock', '<=', 0);
        }

        return $result
            ->orderBy('result.name', 'ASC')
            ->orderBy('result.product_name', 'ASC')
            ->orderBy('result.id', 'ASC');

    }

    public static function filter($query, $permissions, $request) {

        // if ($permissions['is_all_company']) {

        // } else if ($permissions['is_company']) {
        //     $query->where($prefix . '.company_id', auth()->user()->info->company_id);
        // }


        if (!empty($request->brand_ids)) {
            $query->whereIn('p.brand_id', $request->brand_ids);
        }

        if (!empty($request->group_ids)) {
            $query->whereIn('p.group_id', $request->group_ids);
        }

        if (!empty($request->product_types)) {
            $query->whereIn('p.product_type', $request->product_types);
        }

        if (!empty($request->model)) {
            $query->where('pm.name', 'LIKE', '%'.$request->model.'%');
        }

        if (!empty($request->product_cates)) {
            $query->where(function ($q) use ($request) {
                foreach ($request->product_cates as $product_cate) {
                    $q->orWhereJsonContains('p.product_cate', $product_cate);
                }
            });
        }

        if (!empty($request->product_id)) {
            $query->where('p.id', $request->product_id);
        }



        if (!empty($request->manufacture_ids)) {
             $query->whereIn('p.manufacture_id', $request->manufacture_ids);
        }

        return $query;

    }

    public function getTablePrint($groups, $year_stocks) {
        $rows = '';
        foreach ($groups as $index => $group) {
            $columnNum = count($year_stocks) + 20;
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" colspan=" ' . $columnNum . ' "><b>'. str_replace('&', ' &amp; ', $group['name']) .' - '. str_replace('&', ' &amp; ', $group['name']) .'</b></td>';
            $rows .= '</tr>';
            foreach ($group['products'] as $indexProduct => $product) {
                $rows .= '<tr>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. ($index + 1).'.'. ($indexProduct + 1) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $product['product_name']) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $product['brand']) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $product['manufacture']) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $product['model']) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $product['product_code']) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $product['unit_name']) .'</td>';
                foreach ($year_stocks as $year) {
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. formatCurrency($product['qty_before_' . $year]) . ' / ' . formatCurrency($product['import_'  . $year]) . ' / ' . formatCurrency($product['export_'  . $year]) . ' / ' . formatCurrency($product['qty_after_'  . $year])  .'</td>';
                }
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($product['total_prepick'] != 0 ? formatCurrency($product['total_prepick']) : '-') .'</td>'; 
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($product['stock_can_sale'] != 0 ? formatCurrency($product['stock_can_sale']) : '-') .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($product['stock_setting_stock'] != 0 ? formatCurrency($product['stock_setting_stock']) : '-') .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($product['emp_total_stock_qty'] != 0 ? formatCurrency($product['emp_total_stock_qty']) : '-') .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($product['total_stock_qty'] != 0 ? formatCurrency($product['total_stock_qty']) : '-') .'</td>'; 
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($product['emp_total_stock_qty'] + $product['total_stock_qty'] != 0 ? formatCurrency($product['emp_total_stock_qty'] + $product['total_stock_qty']) : '-') .'</td>'; 
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($product['display_employee_order'] != 0 ? formatCurrency($product['display_employee_order']) : '-') .'</td>'; 
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($product['display_stock_order'] != 0 ? formatCurrency($product['display_stock_order']) : '-') .'</td>'; 
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($product['display_employee_order'] + $product['display_stock_order'] != 0 ? formatCurrency($product['display_employee_order'] + $product['display_stock_order']) : '-') .'</td>'; 
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($product['total_stock_qty'] + $product['display_stock_order'] != 0 ? formatCurrency($product['total_stock_qty'] + $product['display_stock_order']) : '-') .'</td>'; 
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. (!empty($product['expected_time']) ? $product['expected_time'] : '-') .'</td>'; 
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. (!empty($product['brand_fullname']) ? $product['brand_fullname'] : '-') .'</td>'; 
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. (!empty($product['buy_fullname']) ? $product['buy_fullname'] : '-') .'</td>'; 
                $rows .= '</tr>';
            }
        }

        $title = '';
        foreach ($year_stocks as $year) {
            $title .= '<td  rowspan="3" style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 150px"><b>T/N/X/T năm ' . $year . '</b></td>';
        }
        $result = '<table style="width: 100%; table-layout: auto; font-size: 14px;">
            <thead>
                <tr>
                    <td rowspan="3" style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                    <td rowspan="3" style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 300px"><b>Tên hàng hoá</b></td>
                    <td rowspan="3" style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px"><b>Thương hiệu</b></td>
                    <td rowspan="3" style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 150px"><b>Hãng sản xuất</b></td>
                    <td rowspan="3" style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 150px"><b>Model hàng hoá</b></td>
                    <td rowspan="3" style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 150px"><b>Mã hàng hoá</b></td>
                    <td rowspan="3" style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px"><b>Đơn vị tính</b></td>
                    ' . $title . '
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;" colspan="13"><b>Chi tiết năm ' . date('Y') . '</b></td>
                </tr>
                <tr style="font-size:14px;">
                    <td rowspan="2" style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 150px"><b>SL xuất giữ</b></td>
                    <td rowspan="2" style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 150px"><b>SL tồn kho bán được</b></td>
                    <td rowspan="2" style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 150px"><b>Cảnh báo đặt tồn kho</b></td>
                    <td colspan="3" style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 300px"><b>Đã đặt</b></td>
                    <td colspan="3" style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 300px"><b>Hàng đang về</b></td>
                    <td rowspan="2" style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 150px"><b>Tổng tồn kho đặt và đang về</b></td>
                    <td rowspan="2" style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 200px"><b>Thời gian hàng về kho</b></td>
                    <td rowspan="2" style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 200px"><b>Người phụ trách PTKD</b></td>
                    <td rowspan="2" style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 200px"><b>Người phụ trách XNK</b></td>
                </tr>
                <tr>
                    <th style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px">KD</th>
                    <th style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px">Tồn kho</th>
                    <th style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px">Tổng</th>
                    <th style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px">KD</th>
                    <th style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px">Tồn kho</th>
                    <th style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px">Tổng</th>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public function getTableArrivedPrint($datas) {
        $rows = '';
        foreach ($datas as $index => $data) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $data['code']) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $data['contract_code']) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($data['qty'] != 0 ? formatCurrency($data['qty']) : '-') .'</td>'; 
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. (!empty($data['warehouse_date']) ? $data['warehouse_date'] : '-') .'</td>'; 
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. (!empty($data['name']) ? $data['name'] : '-') .'</td>'; 
            $rows .= '</tr>';
        }

        $result = '<table style="width: 100%; table-layout: auto; font-size: 14px;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 150px"><b>Số phiếu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 150px"><b>Số hợp đồng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px"><b>SL</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 150px"><b>Ngày dự kiến về kho</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 150px"><b>Người lập</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public function getStockTranfer($request) {
        $inland_order_request_new = $request->inland_order_request_new;
        $order_request2 = $request->order_request2;
        $product_import_request = $request->product_import_request;
        $warehouse_i_r = $request->warehouse_import_request;
        $warehouse_i = $request->warehouse_import;
        $order_summary2 = $request->order_summary2;
        $inland_order_summary_new = $request->inland_order_summary_new;
        $from_date = $request->from_date;
        $to_date = $request->to_date;
        $product_id = $request->product_id;
        $data = [];
        if ($inland_order_request_new) {
            $inland_order_request_ary = json_decode($inland_order_request_new, true);
            $inlandObj = InlandOrderRequestNew::fromSub(function($io) use ($product_id ,$inland_order_request_ary, $from_date, $to_date) {
                $select = [
                    'or.id as id_o',
                    'p.id as id_p',
                    'p.product_id as iosp2_product_id', 
                    'p.arriving_qty'
                ];
                $io->from('inland_order_request_new_products as p')
                ->join('inland_order_request_news as or', 'or.id', '=', 'p.parent_id')
                ->where('or.status', InlandOrderRequestNew::DA_DUYET)
                ->where('p.created_at', '>', '2024-07-01 01:00:00')
                ->whereIn('or.id', $inland_order_request_ary)
                ->where('p.product_id', $product_id)
                ->where('p.arriving_qty', '>', 0);
                
            if (!empty($from_date)) {
                $io->where('or.created_at', '>=', $from_date);
            }
    
            if (!empty($to_date)) {
                $io->where('or.created_at', '<=', addDay($to_date));
            }
            $io->select($select);
            }, 'io')
            ->leftJoinSub(function($io1)  use ($product_id, $from_date, $to_date) {
                $io1->from('inland_purchase_invoice_product_delivery_customers as ip')
                    ->select([
                        'ior.id as or_id',
                        'iop.product_id as iop_product_id',
                        DB::raw('COALESCE(ic.expected_time, ip.expected_time) AS expected_time')
                    ]
                    )
                    ->join('inland_order_request_news as ior', 'ior.id', '=', 'ip.inland_order_request_new_id')
                    ->join('inland_order_request_new_products as iop', 'iop.parent_id', '=', 'ior.id')
                    ->leftJoin('inland_buy_contract_new_product_details as ic', 'ic.inland_purchase_invoice_customer_id', '=', 'ip.id')
                    ->whereNotNull('ip.inland_order_request_new_id')
                    ->where('ip.type', 2)
                    ->where('ior.status', InlandOrderRequestNew::DA_DUYET)
                    ->where('iop.product_id', $product_id)
                    ->groupBy(['iop.product_id', 'ior.id']);
            }, 'io1', function($join) {
                $join->on('io.iosp2_product_id', '=', 'io1.iop_product_id')
                    ->on('io.id_o', '=', 'io1.or_id');
            })
            ->select(
                [
                    'io.id_o',
                    'io.id_p',
                    'io.iosp2_product_id', 
                    DB::raw('io1.expected_time as warehouse_date'),
                    DB::raw('io.arriving_qty as qty')
                ]
            )
            ->get();
            foreach ($inlandObj as $inland) {
                $record = [];
                // Lấy progress
                $grogressObj = OrderStockProgress::where('product_id', $inland->iosp2_product_id)
                    ->where('orderable_type', InlandOrderRequestNewProduct::class)
                    ->where('orderable_id', $inland->id_p)
                    ->where('qty', '>', 0)
                    ->first();
                $record['code'] = '';
                $record['link_contract'] = '';
                $record['contract_code'] = '';
                $record['link'] = '';
                $record['name'] = '';
                if ($grogressObj) {
                    if ($grogressObj->objectable_type == InlandPurchaseInvoice::class) {
                        $pi = InlandPurchaseInvoice::with([
                            'employee_create'=> withInfo(),
                        ])
                        ->where('id', $grogressObj->objectable_id)
                        ->first();
                        $record['code'] = $pi->pi_number;
                        $record['link_contract'] = '';
                        $record['contract_code'] = '';
                        $record['link'] = '<a target="_blank" href="'.route('inlandPurchaseInvoice.show', $pi->id).'">'.$pi->pi_number.'</a>';
                        $record['name'] = $pi->employee_create->fullname;
                        
                    }
                    if ($grogressObj->objectable_type == InlandBuyContractNew::class) {
                        $contract = InlandBuyContractNew::with([
                                'employee_create'=> withInfo(),
                            ])
                            ->where('id', $grogressObj->objectable_id)
                            ->first();
                        $record['code'] = $contract->code;
                        $record['link_contract'] = '<a target="_blank" href="'.route('inlandBuyContractNew.show', $contract->id).'">'.$contract->code.'</a>';
                        $record['contract_code'] = $contract->code;
                        $record['link'] = '<a target="_blank" href="'.route('inlandBuyContractNew.show', $contract->id).'">'.$contract->code.'</a>';
                        $record['name'] = $contract->employee_create->fullname;
                    }
                    if ($grogressObj->objectable_type == InlandProductArrivedNew::class) {
                        $arrived = InlandProductArrivedNew::query()->with(['inland_buy_contract_new', 'employee_create' => withInfo()])
                            ->where('id', $grogressObj->objectable_id)
                            ->first();
                        $record['code'] = $arrived->code;
                        $record['link_contract'] = '<a target="_blank" href="'.route('inlandBuyContractNew.show', $arrived->inland_buy_contract_new_id).'" target="_blank">'.$arrived->inland_buy_contract_new_code.'</a>';
                        $record['contract_code'] = $arrived->inland_buy_contract_new_code;
                        $record['link'] = '<a target="_blank" href="'. route('inlandProductArrivedNew.show', $arrived->id).'">'.$arrived->code.'</a>';
                        $record['name'] = $arrived->employee_create->fullname;

                        $obj = ProductImportRequest::with([
                            'employee_create' => withInfo(true),
                            'customer' => function ($q) {
                                $q->select([
                                    'id', 'code', 'fullname'
                                ]);
                            },
                            'approver' => withInfo(),
                        ])->where('inland_product_arrived_new_id', $arrived->id)
                        ->first();
                        if ($obj) {
                            $record['code'] = $obj->code;
                            $record['link'] =  '<a target="_blank" href="'.route('productImportRequest.show', $obj->id).'">'.$obj->code.'</a>';
                            $record['name'] = $obj->employee_create->info->department->code.' - '.$obj->employee_create->fullname;

                            $warehouseImportRequest = WarehouseImportRequest::with([
                                'employee_create' => withInfo()])->where('product_import_request_id', $obj->id)
                                ->first();
                            if ($warehouseImportRequest) {
                                $record['code'] = $warehouseImportRequest->code;
                                $record['link'] =  '<a target="_blank" href="'.route('warehouseImportRequest.show', $warehouseImportRequest->id).'">'.$warehouseImportRequest->code.'</a>';
                                $record['name'] = $warehouseImportRequest->employee_create->fullname;

                                $warehouse_import = WarehouseImport::with(['employee_create' => withInfo(true)])->where('warehouse_import_request_id', $warehouseImportRequest->id)->first();

                                if ($warehouse_import) {
                                    $record['code'] = $warehouse_import->code;
                                    $record['link'] =  '<a target="_blank" href="'.route('warehouseImport.show', $warehouse_import->id).'">'.$warehouse_import->code.'</a>';
                                    $record['name'] = $warehouse_import->employee_create->fullname;

                                    $productImport = ProductImport::with(['employee_create' => withInfo()])
                                        ->where('warehouse_import_id', $warehouse_import->id)
                                         ->first();
                                    if ($productImport) {
                                        $record['code'] = $productImport->code;
                                        $record['link'] =  '<a target="_blank" href="'.route('productImport.show', $productImport->id).'">'.$productImport->code.'</a>';
                                        $record['name'] = $productImport->employee_create->fullname;
                                    }
                                }
                            }
                            
                        }
                    }
                }
                $formatted_date = date('d/m/Y', strtotime($inland->warehouse_date));
                $record['warehouse_date'] = $formatted_date;
                $record['qty'] = $inland->qty;
                $data[] = $record;
            }
        }

        if ($inland_order_summary_new) {
            $inland_order_summary_news = json_decode($inland_order_summary_new, true);
            $inlandObj = InlandOrderSummaryNew::fromSub(function($io) use ($product_id ,$inland_order_summary_news, $from_date, $to_date) {
                $select = [
                    'os.id as id_o',
                    'd.id as id_p',
                    'd.product_id as iosp2_product_id', 
                    'd.arriving_qty'
                ];
                $io->from('inland_order_summary_news as os')
                    ->join('inland_order_summary_new_products as d', 'd.parent_id', '=', 'os.id')
                    ->whereIn('os.status', [1])
                    ->whereIn('os.id', $inland_order_summary_news)
                    ->where('d.created_at', '>', '2024-07-01 01:00:00')
                    ->where('d.arriving_qty', '>', 0);
                if (!empty($product_id)) {
                    $io->where('d.product_id', $product_id);
                }
                if (!empty($from_date)) {
                    $io->where('os.created_at', '>=', $from_date);
                }
        
                if (!empty($to_date)) {
                    $io->where('os.created_at', '<=', addDay($to_date));
                }
                $io->select($select)
                    ->groupBy(['os.id']);
            }, 'io')
            ->leftJoinSub(function($io1)  use ($product_id, $from_date, $to_date) {
                $io1->from('inland_purchase_invoices as pi')
                    ->select([
                        'os2.id as os2_id',
                        'pip.product_id as pip_product_id',
                        DB::raw('COALESCE(ic.expected_time, pipdc.expected_time) AS expected_time')
                    ])
                    ->join('inland_order_summary_news as os2', 'os2.id', '=', 'pi.inland_order_summary_new_id')
                    ->join('inland_purchase_invoice_products as pip', 'pip.inland_purchase_invoice_id', '=', 'pi.id')
                    ->join('inland_purchase_invoice_product_deliveries as pipd', 'pipd.inland_purchase_invoice_product_id', '=', 'pip.id')
                    ->join('inland_purchase_invoice_product_delivery_customers as pipdc', 'pipdc.inland_pi_product_delivery_id', '=', 'pipd.id')
                    ->leftJoin('inland_buy_contract_new_product_details as ic', 'ic.inland_purchase_invoice_customer_id', '=', 'pipdc.id')
                    ->whereNull('pipdc.inland_order_request_new_id')
                    ->where('pipdc.type', 2)
                    ->where('pip.product_id', $product_id)
                    ->groupBy(['os2.id']);
            }, 'io1', function($join) {
                $join->on('io.iosp2_product_id', '=', 'io1.pip_product_id')
                    ->on('io.id_o', '=', 'io1.os2_id');
            })
            ->select(
                [
                    'io.id_o',
                    'io.id_p',
                    'io.iosp2_product_id', 
                    DB::raw('io1.expected_time as warehouse_date'),
                    DB::raw('io.arriving_qty as qty')
                ]
            )
            ->get();
            foreach ($inlandObj as $inland) {
                $record = [];
                // Lấy progress
                $grogressObj = OrderStockProgress::where('product_id', $inland->iosp2_product_id)
                    ->where('orderable_type', InlandOrderSummaryNewProduct::class)
                    ->where('orderable_id', $inland->id_p)
                    ->where('qty', '>', 0)
                    ->first();
                $record['code'] = '';
                $record['link_contract'] = '';
                $record['contract_code'] = '';
                $record['link'] = '';
                $record['name'] = '';
                if ($grogressObj) {
                    if ($grogressObj->objectable_type == InlandPurchaseInvoice::class) {
                        $pi = InlandPurchaseInvoice::with([
                            'employee_create'=> withInfo(),
                        ])
                        ->where('id', $grogressObj->objectable_id)
                        ->first();
                        $record['code'] = $pi->pi_number;
                        $record['link_contract'] = '';
                        $record['contract_code'] = '';
                        $record['link'] = '<a target="_blank" href="'.route('inlandPurchaseInvoice.show', $pi->id).'">'.$pi->pi_number.'</a>';
                        $record['name'] = $pi->employee_create->fullname;
                        
                    }
                    if ($grogressObj->objectable_type == InlandBuyContractNew::class) {
                        $contract = InlandBuyContractNew::with([
                                'employee_create'=> withInfo(),
                            ])
                            ->where('id', $grogressObj->objectable_id)
                            ->first();
                        $record['code'] = $contract->code;
                        $record['link_contract'] = '<a target="_blank" href="'.route('inlandBuyContractNew.show', $contract->id).'">'.$contract->code.'</a>';
                        $record['contract_code'] = $contract->code;
                        $record['link'] = '<a target="_blank" href="'.route('inlandBuyContractNew.show', $contract->id).'">'.$contract->code.'</a>';
                        $record['name'] = $contract->employee_create->fullname;
                    }
                    if ($grogressObj->objectable_type == InlandProductArrivedNew::class) {
                        $arrived = InlandProductArrivedNew::query()->with(['inland_buy_contract_new', 'employee_create' => withInfo()])
                            ->where('id', $grogressObj->objectable_id)
                            ->first();
                        $record['code'] = $arrived->code;
                        $record['link_contract'] = '<a target="_blank" href="'.route('inlandBuyContractNew.show', $arrived->inland_buy_contract_new_id).'" target="_blank">'.$arrived->inland_buy_contract_new_code.'</a>';
                        $record['contract_code'] = $arrived->inland_buy_contract_new_code;
                        $record['link'] = '<a target="_blank" href="'. route('inlandProductArrivedNew.show', $arrived->id).'">'.$arrived->code.'</a>';
                        $record['name'] = $arrived->employee_create->fullname;

                        $obj = ProductImportRequest::with([
                            'employee_create' => withInfo(true),
                            'customer' => function ($q) {
                                $q->select([
                                    'id', 'code', 'fullname'
                                ]);
                            },
                            'approver' => withInfo(),
                        ])->where('inland_product_arrived_new_id', $arrived->id)
                        ->first();
                        if ($obj) {
                            $record['code'] = $obj->code;
                            $record['link'] =  '<a target="_blank" href="'.route('productImportRequest.show', $obj->id).'">'.$obj->code.'</a>';
                            $record['name'] = $obj->employee_create->info->department->code.' - '.$obj->employee_create->fullname;

                            $warehouseImportRequest = WarehouseImportRequest::with([
                                'employee_create' => withInfo()])->where('product_import_request_id', $obj->id)
                                ->first();
                            if ($warehouseImportRequest) {
                                $record['code'] = $warehouseImportRequest->code;
                                $record['link'] =  '<a target="_blank" href="'.route('warehouseImportRequest.show', $warehouseImportRequest->id).'">'.$warehouseImportRequest->code.'</a>';
                                $record['name'] = $warehouseImportRequest->employee_create->fullname;

                                $warehouse_import = WarehouseImport::with(['employee_create' => withInfo(true)])->where('warehouse_import_request_id', $warehouseImportRequest->id)->first();

                                if ($warehouse_import) {
                                    $record['code'] = $warehouse_import->code;
                                    $record['link'] =  '<a target="_blank" href="'.route('warehouseImport.show', $warehouse_import->id).'">'.$warehouse_import->code.'</a>';
                                    $record['name'] = $warehouse_import->employee_create->fullname;

                                    $productImport = ProductImport::with(['employee_create' => withInfo()])
                                        ->where('warehouse_import_id', $warehouse_import->id)
                                         ->first();
                                    if ($productImport) {
                                        $record['code'] = $productImport->code;
                                        $record['link'] =  '<a target="_blank" href="'.route('productImport.show', $productImport->id).'">'.$productImport->code.'</a>';
                                        $record['name'] = $productImport->employee_create->fullname;
                                    }
                                }
                            }
                            
                        }
                    }
                }
                $formatted_date = date('d/m/Y', strtotime($inland->warehouse_date));
                $record['warehouse_date'] = $formatted_date;
                $record['qty'] = $inland->qty;
                $data[] = $record;
            }
        }

        if ($order_request2) {
            $order_request2_ary = json_decode($order_request2, true);
            $orderObj = OrderRequest2::fromSub(function($io) use ($product_id ,$order_request2_ary, $from_date, $to_date) {
                $select = [
                    'or.id as id_o',
                    'p.id as id_p',
                    'p.product_id as iosp2_product_id', 
                    'p.arriving_qty'
                ];
                $io->from('order_request_product2 as p')
                ->join('order_request2 as or', 'or.id', '=', 'p.parent_id')
                ->where('or.status', OrderRequest2::DA_DUYET)
                ->where('p.created_at', '>', '2024-07-01 01:00:00')
                ->whereIn('or.id', $order_request2_ary)
                ->where('p.product_id', $product_id)
                ->where('p.arriving_qty', '>', 0);
                
            if (!empty($from_date)) {
                $io->where('or.created_at', '>=', $from_date);
            }
    
            if (!empty($to_date)) {
                $io->where('or.created_at', '<=', addDay($to_date));
            }
            $io->select($select);
            }, 'io')
            ->leftJoinSub(function($io1)  use ($product_id, $from_date, $to_date) {
                $io1->from('purchase_invoice_product_delivery_customers as ip')
                    ->select([
                        'ior.id as or_id',
                        'iop.product_id as iop2_product_id',
                        DB::raw('COALESCE(ic.expected_time, ip.expected_time) AS expected_time')
                    ]
                    )
                    ->join('order_request2 as ior', 'ior.id', '=', 'ip.order_request2_id')
                    ->join('order_request_product2 as iop', 'iop.parent_id', '=', 'ior.id')
                    ->leftJoin('buy_contract_product_detail2 as ic', 'ic.purchase_invoice_customer_id', '=', 'ip.id')
                    ->whereNotNull('ip.order_request2_id')
                    ->where('ip.type', 2)
                    ->where('ior.status', OrderRequest2::DA_DUYET)
                    ->groupBy(['iop.product_id', 'ior.id'])
                    ->where('iop.product_id', $product_id);
            }, 'io1', function($join) {
                $join->on('io.iosp2_product_id', '=', 'io1.iop2_product_id')
                    ->on('io.id_o', '=', 'io1.or_id');
            })
            ->select(
                [
                    'io.id_o',
                    'io.id_p',
                    'io.iosp2_product_id', 
                    DB::raw('io1.expected_time as warehouse_date'),
                    DB::raw('io.arriving_qty as qty')
                ]
            )
            ->get();
            foreach ($orderObj as $order) {
                $record = [];
                // Lấy progress
                $grogressObj = OrderStockProgress::where('product_id', $order->iosp2_product_id)
                    ->where('orderable_type', OrderRequestProduct2::class)
                    ->where('orderable_id', $order->id_p)
                    ->where('qty', '>', 0)
                    ->first();
                $record['code'] = '';
                $record['link_contract'] = '';
                $record['contract_code'] = '';
                $record['link'] = '';
                $record['name'] = '';
                if ($grogressObj) {
                    if ($grogressObj->objectable_type == PurchaseInvoice::class) {
                        $pi = PurchaseInvoice::with([
                            'employee_create'=> withInfo(),
                        ])
                        ->where('id', $grogressObj->objectable_id)
                        ->first();
                        $record['code'] = $pi->pi_number;
                        $record['link_contract'] = '';
                        $record['contract_code'] = '';
                        $record['link'] = '<a href="'.route('purchaseInvoice.show', $pi->id).'">'.$pi->pi_number.'</a>';
                        $record['name'] = $pi->employee_create->fullname;
                        
                    }
                    if ($grogressObj->objectable_type == BuyContract2::class) {
                        $contract = BuyContract2::with([
                                'employee_create'=> withInfo(),
                            ])
                            ->where('id', $grogressObj->objectable_id)
                            ->first();
                        $record['code'] = $contract->code;
                        $record['link_contract'] = '<a target="_blank" href="'.route('buyContract2.show', $contract->id).'">'.$contract->code.'</a>';
                        $record['contract_code'] = $contract->code;
                        $record['link'] = '<a target="_blank" href="'.route('buyContract2.show', $contract->id).'">'.$contract->code.'</a>';
                        $record['name'] = $contract->employee_create->fullname;
                    }

                    if ($grogressObj->objectable_type == Invoice2::class) {
                        $pi = Invoice2::with([
                            'buy_contract2',
                            'employee_create'=> withInfo(),
                        ])
                        ->where('id', $grogressObj->objectable_id)
                        ->first();
                        $record['code'] = $pi->pi_number;
                        $record['link_contract'] = '<a target="_blank" href="'.route('buyContract2.show', $pi->buy_contract2->id).'">'.$pi->buy_contract2->code.'</a>';
                        $record['contract_code'] = $pi->buy_contract2->code;
                        $record['link'] = '<a target="_blank" href="'.route('invoice2.show', $pi->id).'">'.$pi->code.'</a>';
                        $record['name'] = $pi->employee_create->fullname;
                        
                    }

                    if ($grogressObj->objectable_type == ProductImportRequest::class) {
                        $import = ProductImportRequest::query()->with(['employee_create.info'])
                            ->where('id', $grogressObj->objectable_id)
                            ->first();
                        $progressContract = OrderStockProgress::where('product_id', $order->iosp2_product_id)
                                ->where('orderable_type', OrderRequestProduct2::class)
                                ->where('orderable_id', $order->id_p)
                                ->where('objectable_type', BuyContract2::class)
                                ->first();
                        $contract = BuyContract2::where('id', $progressContract->objectable_id)
                            ->first();
                        $record['code'] = $import->code;
                        $record['link_contract'] =  '<a target="_blank" href="'.route('buyContract2.show', $contract->id).'">'.$contract->code.'</a>';
                        $record['contract_code'] = $contract->code;
                        $record['link'] = '<a target="_blank" href="'. route('productImportRequest.show', $import->id).'">'.$import->code.'</a>';
                        if ($import->type == ProductImportRequest::NHAP_DIEU_CHUYEN_KHO_CHI_NHANH) {
                            $record['name'] = $import->product_export_request->employee_create->info->department->code.' - '.$import->product_export_request->employee_create->fullname;
                        } else {
                            $record['name'] =  $import->employee_create->info->department->code.' - '.$import->employee_create->fullname;
                        }

                        $warehouseImportRequest = WarehouseImportRequest::with([
                            'employee_create' => withInfo()])->where('product_import_request_id', $import->id)
                            ->first();
                        if ($warehouseImportRequest) {
                            $record['code'] = $warehouseImportRequest->code;
                            $record['link'] =  '<a target="_blank" href="'.route('warehouseImportRequest.show', $warehouseImportRequest->id).'">'.$warehouseImportRequest->code.'</a>';
                            $record['name'] = $warehouseImportRequest->employee_create->fullname;

                            $warehouse_import = WarehouseImport::with(['employee_create' => withInfo(true)])->where('warehouse_import_request_id', $warehouseImportRequest->id)->first();

                            if ($warehouse_import) {
                                $record['code'] = $warehouse_import->code;
                                $record['link'] =  '<a target="_blank" href="'.route('warehouseImport.show', $warehouse_import->id).'">'.$warehouse_import->code.'</a>';
                                $record['name'] = $warehouse_import->employee_create->fullname;

                                $productImport = ProductImport::with(['employee_create' => withInfo()])
                                    ->where('warehouse_import_id', $warehouse_import->id)
                                        ->first();
                                if ($productImport) {
                                    $record['code'] = $productImport->code;
                                    $record['link'] =  '<a target="_blank" href="'.route('productImport.show', $productImport->id).'">'.$productImport->code.'</a>';
                                    $record['name'] = $productImport->employee_create->fullname;
                                }
                            }
                        }
                    }
                }
                $formatted_date = date('d/m/Y', strtotime($order->warehouse_date));
                $record['warehouse_date'] = $formatted_date;
                $record['qty'] = $order->qty;
                $data[] = $record;
            }
        }

        if ($order_summary2) {
            $order_summary2_ary = json_decode($order_summary2, true);
            $orderObj = OrderSummary2::fromSub(function($io) use ($product_id ,$order_summary2_ary, $from_date, $to_date) {
                $select = [
                    'os.id as id_o',
                    'd.product_id as iosp2_product_id',
                    'd.id as id_p',
                    'd.arriving_qty'
                ];
                $io->from('order_summary2 as os')
                    ->join('order_summary_product2 as d', 'd.parent_id', '=', 'os.id')
                    ->whereIn('os.id', $order_summary2_ary)
                    ->whereIn('os.status', [1])
                    ->where('d.created_at', '>', '2024-07-01 01:00:00')
                    ->where('d.arriving_qty', '>', 0);
                if (!empty($product_id)) {
                    $io->where('d.product_id', $product_id);
                }
                if (!empty($from_date)) {
                    $io->where('os.created_at', '>=', $from_date);
                }
        
                if (!empty($to_date)) {
                    $io->where('os.created_at', '<=', addDay($to_date));
                }
                $io->select($select)
                    ->groupBy(['os.id']);
            }, 'io')
            ->leftJoinSub(function($io1)  use ($product_id, $from_date, $to_date) {
                $io1->from('purchase_invoices as pi')
                    ->select([
                        'os2.id as os2_id',
                        'pip.product_id as pip_product_id',
                        DB::raw('COALESCE(ic.expected_time, pipdc.expected_time) AS expected_time')
                    ])
                    ->join('order_summary2 as os2', 'os2.id', '=', 'pi.order_summary2_id')
                    ->join('purchase_invoice_products as pip', 'pip.purchase_invoice_id', '=', 'pi.id')
                    ->join('purchase_invoice_product_deliveries as pipd', 'pipd.purchase_invoice_product_id', '=', 'pip.id')
                    ->join('purchase_invoice_product_delivery_customers as pipdc', 'pipdc.pi_product_delivery_id', '=', 'pipd.id')
                    ->leftJoin('buy_contract_product_detail2 as ic', 'ic.purchase_invoice_customer_id', '=', 'pipdc.id')
                    ->whereNull('pipdc.order_request2_id')
                    ->where('pipdc.type', 2)
                    ->whereRaw('pipdc.order_request2_id is null')
                    ->groupBy(['os2.id']);
                if (!empty($product_id)) {
                    $io1->where('pip.product_id', $product_id);
                }
            }, 'io1', function($join) {
                $join->on('io.iosp2_product_id', '=', 'io1.pip_product_id')
                    ->on('io.id_o', '=', 'io1.os2_id');
            })
            ->select(
                [
                    'io.id_o',
                    'io.id_p',
                    'io.iosp2_product_id', 
                    DB::raw('io1.expected_time as warehouse_date'),
                    DB::raw('io.arriving_qty as qty')
                ]
            )
            ->get();
            foreach ($orderObj as $order) {
                $record = [];
                // Lấy progress
                $grogressObj = OrderStockProgress::where('product_id', $order->iosp2_product_id)
                    ->where('orderable_type', OrderSummaryProduct2::class)
                    ->where('orderable_id', $order->id_p)
                    ->where('qty', '>', 0)
                    ->first();
                $record['code'] = '';
                $record['link_contract'] = '';
                $record['contract_code'] = '';
                $record['link'] = '';
                $record['name'] = '';
                if ($grogressObj) {
                    if ($grogressObj->objectable_type == PurchaseInvoice::class) {
                        $pi = PurchaseInvoice::with([
                            'employee_create'=> withInfo(),
                        ])
                        ->where('id', $grogressObj->objectable_id)
                        ->first();
                        $record['code'] = $pi->pi_number;
                        $record['link_contract'] = '';
                        $record['contract_code'] = '';
                        $record['link'] = '<a target="_blank" href="'.route('purchaseInvoice.show', $pi->id).'">'.$pi->pi_number.'</a>';
                        $record['name'] = $pi->employee_create->fullname;
                        
                    }
                    if ($grogressObj->objectable_type == BuyContract2::class) {
                        $contract = BuyContract2::with([
                                'employee_create'=> withInfo(),
                            ])
                            ->where('id', $grogressObj->objectable_id)
                            ->first();
                        $record['code'] = $contract->code;
                        $record['link_contract'] = '<a target="_blank" href="'.route('buyContract2.show', $contract->id).'">'.$contract->code.'</a>';
                        $record['contract_code'] = $contract->code;
                        $record['link'] = '<a target="_blank" href="'.route('buyContract2.show', $contract->id).'">'.$contract->code.'</a>';
                        $record['name'] = $contract->employee_create->fullname;
                    }

                    if ($grogressObj->objectable_type == Invoice2::class) {
                        $pi = Invoice2::with([
                            'buy_contract2',
                            'employee_create'=> withInfo(),
                        ])
                        ->where('id', $grogressObj->objectable_id)
                        ->first();
                        $record['code'] = $pi->pi_number;
                        $record['link_contract'] = '<a target="_blank" href="'.route('buyContract2.show', $pi->buy_contract2->id).'">'.$pi->buy_contract2->code.'</a>';
                        $record['contract_code'] = $pi->buy_contract2->code;
                        $record['link'] = '<a target="_blank" href="'.route('invoice2.show', $pi->id).'">'.$pi->code.'</a>';
                        $record['name'] = $pi->employee_create->fullname;
                        
                    }

                    if ($grogressObj->objectable_type == ProductImportRequest::class) {
                        $import = ProductImportRequest::query()->with(['employee_create.info'])
                            ->where('id', $grogressObj->objectable_id)
                            ->first();
                        $progressContract = OrderStockProgress::where('product_id', $order->iosp2_product_id)
                            ->where('orderable_type', OrderSummaryProduct2::class)
                            ->where('orderable_id', $order->id_p)
                            ->where('objectable_type', BuyContract2::class)
                            ->first();
                        $contract = BuyContract2::where('id', $progressContract->objectable_id)
                        ->first();
                        $record['code'] = $import->code;
                        $record['link_contract'] =  '<a target="_blank" href="'.route('buyContract2.show', $contract->id).'">'.$contract->code.'</a>';
                        $record['contract_code'] = $contract->code;
                        $record['link'] = '<a target="_blank" href="'. route('productImportRequest.show', $import->id).'">'.$import->code.'</a>';
                        if ($import->type == ProductImportRequest::NHAP_DIEU_CHUYEN_KHO_CHI_NHANH) {
                            $record['name'] = $import->product_export_request->employee_create->info->department->code.' - '.$import->product_export_request->employee_create->fullname;
                        } else {
                            $record['name'] =  $import->employee_create->info->department->code.' - '.$import->employee_create->fullname;
                        }

                        $warehouseImportRequest = WarehouseImportRequest::with([
                            'employee_create' => withInfo()])->where('product_import_request_id', $import->id)
                            ->first();
                        if ($warehouseImportRequest) {
                            $record['code'] = $warehouseImportRequest->code;
                            $record['link'] =  '<a target="_blank" href="'.route('warehouseImportRequest.show', $warehouseImportRequest->id).'">'.$warehouseImportRequest->code.'</a>';
                            $record['name'] = $warehouseImportRequest->employee_create->fullname;

                            $warehouse_import = WarehouseImport::with(['employee_create' => withInfo(true)])->where('warehouse_import_request_id', $warehouseImportRequest->id)->first();

                            if ($warehouse_import) {
                                $record['code'] = $warehouse_import->code;
                                $record['link'] =  '<a target="_blank" href="'.route('warehouseImport.show', $warehouse_import->id).'">'.$warehouse_import->code.'</a>';
                                $record['name'] = $warehouse_import->employee_create->fullname;

                                $productImport = ProductImport::with(['employee_create' => withInfo()])
                                    ->where('warehouse_import_id', $warehouse_import->id)
                                        ->first();
                                if ($productImport) {
                                    $record['code'] = $productImport->code;
                                    $record['link'] =  '<a target="_blank" href="'.route('productImport.show', $productImport->id).'">'.$productImport->code.'</a>';
                                    $record['name'] = $productImport->employee_create->fullname;
                                }
                            }
                        }
                    }
                }
                $formatted_date = date('d/m/Y', strtotime($order->warehouse_date));
                $record['warehouse_date'] = $formatted_date;
                $record['qty'] = $order->qty;
                $data[] = $record;
            }
        }


        if ($product_import_request) {
            $product_import_requests = json_decode($product_import_request, true);
            $productImportObj = ProductImportRequest::fromSub(function($io) use ($product_id ,$product_import_requests, $from_date, $to_date) {
                $select = [
                    'pir.id',
                    'p.product_id as pier_product_id',
                    DB::raw('p.qty as product_import_employee_order'),
                ];
                $io->from('product_import_request_details as p')
                    ->join('product_import_requests as pir', 'pir.id', '=', 'p.parent_id')
                    ->whereIn('pir.id', $product_import_requests)
                    ->whereNotIn('pir.status', [3,2,6,5])
                    ->whereNotIn('pir.type', [1,2,11,14,15])
                    ->where('p.product_id', $product_id);
    
                if (!empty($from_date)) {
                    $io->where('p.created_at', '>=', $from_date);
                }
        
                if (!empty($to_date)) {
                    $io->where('p.created_at', '<=', addDay($to_date));
                }
                $io->select($select);
            }, 'io')
            ->get();
            foreach ($productImportObj as $productI) {
                $record = [];
                $obj = ProductImportRequest::with([
                        'employee_create' => withInfo(true),
                        'customer' => function ($q) {
                            $q->select([
                                'id', 'code', 'fullname'
                            ]);
                        },
                        'approver' => withInfo(),
                    ])->where('id', $productI->id)
                    ->first();
    
                $record['code'] = $obj->code;
                $record['link_contract'] = '';
                $record['contract_code'] = '';
                $record['link'] =  '<a target="_blank" href="'.route('productImportRequest.show', $obj->id).'">'.$obj->code.'</a>';
                $record['name'] = $obj->employee_create->info->department->code.' - '.$obj->employee_create->fullname;
                
                $warehouseImportRequest = WarehouseImportRequest::with([
                    'employee_create' => withInfo()])
                    ->where('product_import_request_id', $obj->id)
                    ->first();

                if ($warehouseImportRequest) {
                    $record['code'] = $warehouseImportRequest->code;
                    $record['link'] =  '<a target="_blank" href="'.route('warehouseImportRequest.show', $warehouseImportRequest->id).'">'.$warehouseImportRequest->code.'</a>';
                    $record['name'] = $warehouseImportRequest->employee_create->fullname;

                    $warehouse_import = WarehouseImport::with(['employee_create' => withInfo(true)])->where('warehouse_import_request_id', $warehouseImportRequest->id)
                        ->first();
                        
                    if ($warehouse_import) {
                       $productImport = ProductImport::with(['employee_create' => withInfo()])->where('warehouse_import_id', $warehouse_import->id)
                            ->first();
                        if ($productImport) {
                            $record['code'] = $productImport->code;
                            $record['link'] =  '<a target="_blank" href="'.route('productImport.show', $productImport->id).'">'.$productImport->code.'</a>';
                            $record['name'] = $productImport->employee_create->fullname;
                        } else {
                            $record['code'] = $warehouse_import->code;
                            $record['link'] =  '<a target="_blank" href="'.route('warehouseImport.show', $warehouse_import->id).'">'.$warehouse_import->code.'</a>';
                            $record['name'] = $warehouse_import->employee_create->fullname;
                        }
                    }
                }
                $record['warehouse_date'] = '';
                $record['qty'] = $productI->product_import_employee_order;
                $data[] = $record;
            }
        }

        if ($warehouse_i_r) {
            $warehouse_i_r = json_decode($warehouse_i_r, true);
            $warehouse_ip_obj = WarehouseImportRequest::fromSub(function($io) use ($product_id ,$warehouse_i_r, $from_date, $to_date) {
                $select = [
                    'wir.id as id',
                    'wird.product_id as wird_product_id', 
                    DB::raw('wird.qty as warehouse_product_import_rd'),
                ];
                $io->from('warehouse_import_request_details as wird')
                    ->join('warehouse_import_requests as wir', 'wir.id', '=', 'wird.parent_id')
                    ->whereIn('wir.id', $warehouse_i_r)
                    ->whereNotIn('wir.status', [3,4,5])
                    ->whereIn('wir.type', [10])
                    ->where('wird.product_id', $product_id);;
  
                if (!empty($from_date)) {
                    $io->where('wir.created_at', '>=', $from_date);
                }
        
                if (!empty($to_date)) {
                    $io->where('wir.created_at', '<=', addDay($to_date));
                }
                $io->select($select);
            }, 'io')
            ->get();
            foreach ($warehouse_ip_obj as $warehouse_ip) {
                $record = [];
                $warehouseImportRequest = WarehouseImportRequest::with([
                    'employee_create' => withInfo()])->where('id', $warehouse_ip->id)
                    ->first();
                $record['code'] = $warehouseImportRequest->code;
                $record['link'] =  '<a target="_blank" href="'.route('warehouseImportRequest.show', $warehouseImportRequest->id).'">'.$warehouseImportRequest->code.'</a>';
                $record['name'] = $warehouseImportRequest->employee_create->fullname;
                $warehouse_import = WarehouseImport::with(['employee_create' => withInfo(true)])->where('warehouse_import_request_id', $warehouseImportRequest->id)
                    ->first();
                if ($warehouse_import) {
                $productImport = ProductImport::with(['employee_create' => withInfo()])->where('warehouse_import_id', $warehouse_import->id)
                        ->first();
                    if ($productImport) {
                        $record['code'] = $productImport->code;
                        $record['link'] =  '<a target="_blank" href="'.route('productImport.show', $productImport->id).'">'.$productImport->code.'</a>';
                        $record['name'] = $productImport->employee_create->fullname;
                    } else {
                        $record['code'] = $warehouse_import->code;
                        $record['link'] =  '<a target="_blank" href="'.route('warehouseImport.show', $warehouse_import->id).'">'.$warehouse_import->code.'</a>';
                        $record['name'] = $warehouse_import->employee_create->fullname;
                    }
                }
                $record['warehouse_date'] = '';
                $record['qty'] = $warehouse_ip->warehouse_product_import_rd;
                $data[] = $record;
            }
        }

        if ($warehouse_i) {
            $warehouse_i = json_decode($warehouse_i, true);
            $warehouse_i_obj = WarehouseImport::fromSub(function($io) use ($product_id ,$warehouse_i, $from_date, $to_date) {
                $select = [
                    'wi.id as id',
                    'wil.product_id as wil_product_id', 
                    DB::raw('wil.qty as warehouse_product_import_r'),
                ];
                $io->from('warehouse_import_lots as wil')
                    ->join('warehouse_imports as wi', 'wi.id', '=', 'wil.parent_id')
                    ->whereNotIn('wi.status', [3,4,1,8,5,6])
                    ->whereIn('wi.type', [8])
                    ->whereIn('wi.id', $warehouse_i)
                    ->where('wil.product_id', $product_id);
                if (!empty($from_date)) {
                    $io->where('wi.created_at', '>=', $from_date);
                }
        
                if (!empty($to_date)) {
                    $io->where('wi.created_at', '<=', addDay($to_date));
                }
                $io->select($select);
            }, 'io')
            ->get();
            foreach ($warehouse_i_obj as $i_warehouse) {
                $record = [];
                $warehouse_import = WarehouseImport::with(['employee_create' => withInfo(true)])->where('id', $i_warehouse->id)
                    ->first();
                if ($warehouse_import) {
                $productImport = ProductImport::with(['employee_create' => withInfo()])->where('warehouse_import_id', $warehouse_import->id)
                        ->first();
                    if ($productImport) {
                        $record['code'] = $productImport->code;
                        $record['link'] =  '<a target="_blank" href="'.route('productImport.show', $productImport->id).'">'.$productImport->code.'</a>';
                        $record['name'] = $productImport->employee_create->fullname;
                    } else {
                        $record['code'] = $warehouse_import->code;
                        $record['link'] =  '<a target="_blank" href="'.route('warehouseImport.show', $warehouse_import->id).'">'.$warehouse_import->code.'</a>';
                        $record['name'] = $warehouse_import->employee_create->fullname;
                    }
                }
                $record['warehouse_date'] = '';
                $record['qty'] = $i_warehouse->warehouse_product_import_r;
                $data[] = $record;
            }

        }

        usort($data, function ($a, $b) {
            // Kiểm tra nếu warehouse_date là null
            if ($a['warehouse_date'] == '') return 1;
            if ($b['warehouse_date'] == '') return -1;
        
            // Chuyển đổi warehouse_date sang DateTime để so sánh
            $dateA = DateTime::createFromFormat('d/m/Y', $a['warehouse_date']);
            $dateB = DateTime::createFromFormat('d/m/Y', $b['warehouse_date']);
        
            return $dateA <=> $dateB;
        });

        // $mergedData = [];

        // foreach ($data as $item) {
        //     $code = $item['code'];

        //     if (!isset($mergedData[$code])) {
        //         // Nếu chưa có trong danh sách, thêm mới
        //         $mergedData[$code] = $item;
        //         $mergedData[$code]['qty'] = floatval($item['qty']); // Chuyển về số thực để cộng
        //         $mergedData[$code]['warehouse_date'] = [$item['warehouse_date']];
        //     } else {
        //         // Cộng dồn qty
        //         $mergedData[$code]['qty'] += floatval($item['qty']);
        //         // Nếu warehouse_date chưa tồn tại, thêm vào danh sách
        //         if (!in_array($item['warehouse_date'], $mergedData[$code]['warehouse_date'] ?? [])) {
        //             $mergedData[$code]['warehouse_date'][] = $item['warehouse_date'];
        //         }
        //     }
        // }

        // // Chuyển warehouse_date từ mảng sang chuỗi, ngăn cách bằng dấu phẩy
        // foreach ($mergedData as &$item) {
        //     $item['warehouse_date'] = implode(", ", $item['warehouse_date']);
        // }

        // // Chuyển về dạng mảng đánh số lại
        // $mergedData = array_values($mergedData);
        $dataObj = collect($data);
        $code = $request->code;
        $contractCode = $request->contract_code;
        $filtered = $dataObj;
        if (!empty($code)) {
            $filtered = $filtered->filter(fn($item) => str_contains(strtolower($item['code']), strtolower($code)));
        }
        
        if (!empty($contractCode)) {
            $filtered = $filtered->filter(fn($item) => str_contains(strtolower($item['contract_code']), strtolower($contractCode)));
        }
        // Reset key của Collection
        $result = $filtered->values();
        return $result;
    }

    public function getEmpStockTranfer($request) {
        $inland_order_request_new = $request->inland_order_request_new;
        $order_request2 = $request->order_request2;
        $product_import_request = $request->product_import_request;
        $from_date = $request->from_date;
        $to_date = $request->to_date;
        $product_id = $request->product_id;
        $data = [];
        if ($order_request2) {
            $order_request2_ary = json_decode($order_request2, true);
            $orderRequest = InlandOrderRequestNew::fromSub(function($io) use ($product_id ,$order_request2_ary, $from_date, $to_date) {
                $select = [
                    'd.id as d_id',
                    'p.product_id as orpd2_product_id', 
                    'or.id as id_o',
                    'p.id as id_p',
                    'd.arriving_qty',
                    DB::raw('COALESCE(ic.expected_time, ip.expected_time) AS expected_time')
                ];
                $io->from('order_request_product_detail2 as d')
                ->join('order_request_product2 as p', 'p.id', '=', 'd.parent_id')
                ->join('order_request2 as or', 'or.id', '=', 'd.order_request2_id')
                ->join('product_units as pu', function($join) {
                    $join->on('pu.product_id', '=', 'p.product_id')->on('pu.unit_id', '=', 'p.unit_id');
                })
                ->leftJoin('buy_contract_product_detail2 as ic', 'ic.order_request_detail2_id', '=', 'd.id')
                ->leftJoin('purchase_invoice_product_delivery_customers as ip', 'ip.order_request_detail2_id', '=', 'd.id')
                ->where('or.status', OrderRequest2::DA_DUYET)
                ->where('d.status', '!=', 0)
                ->where('d.created_at', '>', '2024-07-01 01:00:00')
                ->whereIn('or.id', $order_request2_ary)
                ->where('p.product_id', $product_id);
                if (!empty($from_date)) {
                    $io->where('or.created_at', '>=', $from_date);
                }
        
                if (!empty($to_date)) {
                    $io->where('or.created_at', '<=', addDay($to_date));
                }
                $io->select($select)
                    ->groupBy(['p.product_id', 'd.id']);
            }, 'io')
            ->select(
                [
                    'io.d_id',
                    'io.id_o',
                    'io.id_p',
                    'io.orpd2_product_id', 
                    DB::raw('io.expected_time as warehouse_date'),
                    DB::raw('io.arriving_qty as qty')
                ]
            )
            ->get();

            foreach ($orderRequest as $order) {
                $record = [];
                // Lấy progress
                $grogressObj = OrderStockProgress::where('product_id', $order->orpd2_product_id)
                    ->where('orderable_type', OrderRequestProductDetail2::class)
                    ->where('orderable_id', $order->d_id)
                    ->where('qty', '>', 0)
                    ->first();
                $record['code'] = '';
                $record['link_contract'] = '';
                $record['contract_code'] = '';
                $record['link'] = '';
                $record['name'] = '';
                if ($grogressObj) {
                    if ($grogressObj->objectable_type == PurchaseInvoice::class) {
                        $pi = PurchaseInvoice::with([
                            'employee_create'=> withInfo(),
                        ])
                        ->where('id', $grogressObj->objectable_id)
                        ->first();
                        $record['code'] = $pi->pi_number;
                        $record['link_contract'] = '';
                        $record['contract_code'] = '';
                        $record['link'] = '<a href="'.route('purchaseInvoice.show', $pi->id).'">'.$pi->pi_number.'</a>';
                        $record['name'] = $pi->employee_create->fullname;
                        
                    }
                    if ($grogressObj->objectable_type == BuyContract2::class) {
                        $contract = BuyContract2::with([
                                'employee_create'=> withInfo(),
                            ])
                            ->where('id', $grogressObj->objectable_id)
                            ->first();
                        $record['code'] = $contract->code;
                        $record['link_contract'] = '<a target="_blank" href="'.route('buyContract2.show', $contract->id).'">'.$contract->code.'</a>';
                        $record['contract_code'] = $contract->code;
                        $record['link'] = '<a target="_blank" href="'.route('buyContract2.show', $contract->id).'">'.$contract->code.'</a>';
                        $record['name'] = $contract->employee_create->fullname;
                    }

                    if ($grogressObj->objectable_type == Invoice2::class) {
                        $pi = Invoice2::with([
                            'buy_contract2',
                            'employee_create'=> withInfo(),
                        ])
                        ->where('id', $grogressObj->objectable_id)
                        ->first();
                        $record['code'] = $pi->pi_number;
                        $record['link_contract'] = '<a target="_blank" href="'.route('buyContract2.show', $pi->buy_contract2->id).'">'.$pi->buy_contract2->code.'</a>';
                        $record['contract_code'] = $pi->buy_contract2->code;
                        $record['link'] = '<a target="_blank" href="'.route('invoice2.show', $pi->id).'">'.$pi->code.'</a>';
                        $record['name'] = $pi->employee_create->fullname;
                        
                    }

                    if ($grogressObj->objectable_type == ProductImportRequest::class) {
                        $import = ProductImportRequest::query()->with(['employee_create.info'])
                            ->where('id', $grogressObj->objectable_id)
                            ->first();
                        $progressContract = OrderStockProgress::where('product_id', $order->iosp2_product_id)
                                ->where('orderable_type', OrderRequestProduct2::class)
                                ->where('orderable_id', $order->id_p)
                                ->where('objectable_type', BuyContract2::class)
                                ->first();
                        $contract = BuyContract2::where('id', $progressContract->objectable_id)
                            ->first();
                        $record['code'] = $import->code;
                        $record['link_contract'] =  '<a target="_blank" href="'.route('buyContract2.show', $contract->id).'">'.$contract->code.'</a>';
                        $record['contract_code'] = $contract->code;
                        $record['link'] = '<a target="_blank" href="'. route('productImportRequest.show', $import->id).'">'.$import->code.'</a>';
                        if ($import->type == ProductImportRequest::NHAP_DIEU_CHUYEN_KHO_CHI_NHANH) {
                            $record['name'] = $import->product_export_request->employee_create->info->department->code.' - '.$import->product_export_request->employee_create->fullname;
                        } else {
                            $record['name'] =  $import->employee_create->info->department->code.' - '.$import->employee_create->fullname;
                        }

                        $warehouseImportRequest = WarehouseImportRequest::with([
                            'employee_create' => withInfo()])->where('product_import_request_id', $import->id)
                            ->first();
                        if ($warehouseImportRequest) {
                            $record['code'] = $warehouseImportRequest->code;
                            $record['link'] =  '<a target="_blank" href="'.route('warehouseImportRequest.show', $warehouseImportRequest->id).'">'.$warehouseImportRequest->code.'</a>';
                            $record['name'] = $warehouseImportRequest->employee_create->fullname;

                            $warehouse_import = WarehouseImport::with(['employee_create' => withInfo(true)])->where('warehouse_import_request_id', $warehouseImportRequest->id)->first();

                            if ($warehouse_import) {
                                $record['code'] = $warehouse_import->code;
                                $record['link'] =  '<a target="_blank" href="'.route('warehouseImport.show', $warehouse_import->id).'">'.$warehouse_import->code.'</a>';
                                $record['name'] = $warehouse_import->employee_create->fullname;

                                $productImport = ProductImport::with(['employee_create' => withInfo()])
                                    ->where('warehouse_import_id', $warehouse_import->id)
                                        ->first();
                                if ($productImport) {
                                    $record['code'] = $productImport->code;
                                    $record['link'] =  '<a target="_blank" href="'.route('productImport.show', $productImport->id).'">'.$productImport->code.'</a>';
                                    $record['name'] = $productImport->employee_create->fullname;
                                }
                            }
                        }
                    }
                }
                $formatted_date = date('d/m/Y', strtotime($order->warehouse_date));
                $record['warehouse_date'] = $formatted_date;
                $record['qty'] = $order->qty;
                $data[] = $record;
            }
        }

        if ($inland_order_request_new) {
            $inland_order_request_ary = json_decode($inland_order_request_new, true);
            $inlandObj = InlandOrderRequestNew::fromSub(function($io) use ($product_id ,$inland_order_request_ary, $from_date, $to_date) {
                $select = [
                    'or.id as id_o',
                    'p.id as id_p',
                    'd.id as id_d',
                    'p.product_id as i_orpd2_product_id', 
                    'd.arriving_qty',
                    DB::raw('COALESCE(ic.expected_time, ip.expected_time) AS expected_time')
                ];
                $io->from('inland_order_request_new_product_details as d')
                ->join('inland_order_request_new_products as p', 'p.id', '=', 'd.parent_id')
                ->join('inland_order_request_news as or', 'or.id', '=', 'd.inland_order_request_new_id')
                ->join('product_units as pu', function($join) {
                    $join->on('pu.product_id', '=', 'p.product_id')
                         ->on('pu.unit_id', '=', 'p.unit_id');
                })
                ->leftJoin('inland_buy_contract_new_product_details as ic', 'ic.inland_order_request_new_detail_id', '=', 'd.id')
                ->leftJoin('inland_purchase_invoice_product_delivery_customers as ip', 'ip.inland_order_request_new_detail_id', '=', 'd.id')
                ->where('or.status', InlandOrderRequestNew::DA_DUYET)
                ->where('d.created_at', '>', '2024-07-01 01:00:00')
                ->where('d.arriving_qty', '>', 0)
                ->where('p.product_id', $product_id)
                ->whereIn('or.id', $inland_order_request_ary);
            
            if (!empty($from_date)) {
                $io->where('or.created_at', '>=', $from_date);
            }
    
            if (!empty($to_date)) {
                $io->where('or.created_at', '<=', addDay($to_date));
            }
            $io->select($select);
            }, 'io')
            ->select(
                [
                    'io.id_o',
                    'io.id_p',
                    'io.id_d',
                    'io.i_orpd2_product_id', 
                    DB::raw('io.expected_time as warehouse_date'),
                    DB::raw('io.arriving_qty as qty')
                ]
            )
            ->get();
            foreach ($inlandObj as $inland) {
                $record = [];
                // Lấy progress
                $grogressObj = OrderStockProgress::where('product_id', $inland->i_orpd2_product_id)
                    ->where('orderable_type', InlandOrderRequestNewProductDetail::class)
                    ->where('orderable_id', $inland->id_d)
                    ->where('qty', '>', 0)
                    ->first();
                $record['code'] = '';
                $record['link_contract'] = '';
                $record['contract_code'] = '';
                $record['link'] = '';
                $record['name'] = '';
                if ($grogressObj) {
                    if ($grogressObj->objectable_type == InlandPurchaseInvoice::class) {
                        $pi = InlandPurchaseInvoice::with([
                            'employee_create'=> withInfo(),
                        ])
                        ->where('id', $grogressObj->objectable_id)
                        ->first();
                        $record['code'] = $pi->pi_number;
                        $record['link_contract'] = '';
                        $record['contract_code'] = '';
                        $record['link'] = '<a target="_blank" href="'.route('inlandPurchaseInvoice.show', $pi->id).'">'.$pi->pi_number.'</a>';
                        $record['name'] = $pi->employee_create->fullname;
                        
                    }
                    if ($grogressObj->objectable_type == InlandBuyContractNew::class) {
                        $contract = InlandBuyContractNew::with([
                                'employee_create'=> withInfo(),
                            ])
                            ->where('id', $grogressObj->objectable_id)
                            ->first();
                        $record['code'] = $contract->code;
                        $record['link_contract'] = '<a target="_blank" href="'.route('inlandBuyContractNew.show', $contract->id).'">'.$contract->code.'</a>';
                        $record['contract_code'] = $contract->code;
                        $record['link'] = '<a target="_blank" href="'.route('inlandBuyContractNew.show', $contract->id).'">'.$contract->code.'</a>';
                        $record['name'] = $contract->employee_create->fullname;
                    }
                    if ($grogressObj->objectable_type == InlandProductArrivedNew::class) {
                        $arrived = InlandProductArrivedNew::query()->with(['inland_buy_contract_new', 'employee_create' => withInfo()])
                            ->where('id', $grogressObj->objectable_id)
                            ->first();
                        $record['code'] = $arrived->code;
                        $record['link_contract'] = '<a target="_blank" href="'.route('inlandBuyContractNew.show', $arrived->inland_buy_contract_new_id).'" target="_blank">'.$arrived->inland_buy_contract_new_code.'</a>';
                        $record['contract_code'] = $arrived->inland_buy_contract_new_code;
                        $record['link'] = '<a target="_blank" href="'. route('inlandProductArrivedNew.show', $arrived->id).'">'.$arrived->code.'</a>';
                        $record['name'] = $arrived->employee_create->fullname;

                        $obj = ProductImportRequest::with([
                            'employee_create' => withInfo(true),
                            'customer' => function ($q) {
                                $q->select([
                                    'id', 'code', 'fullname'
                                ]);
                            },
                            'approver' => withInfo(),
                        ])->where('inland_product_arrived_new_id', $arrived->id)
                        ->first();
                        if ($obj) {
                            $record['code'] = $obj->code;
                            $record['link'] =  '<a target="_blank" href="'.route('productImportRequest.show', $obj->id).'">'.$obj->code.'</a>';
                            $record['name'] = $obj->employee_create->info->department->code.' - '.$obj->employee_create->fullname;

                            $warehouseImportRequest = WarehouseImportRequest::with([
                                'employee_create' => withInfo()])->where('product_import_request_id', $obj->id)
                                ->first();
                            if ($warehouseImportRequest) {
                                $record['code'] = $warehouseImportRequest->code;
                                $record['link'] =  '<a target="_blank" href="'.route('warehouseImportRequest.show', $warehouseImportRequest->id).'">'.$warehouseImportRequest->code.'</a>';
                                $record['name'] = $warehouseImportRequest->employee_create->fullname;

                                $warehouse_import = WarehouseImport::with(['employee_create' => withInfo(true)])->where('warehouse_import_request_id', $warehouseImportRequest->id)->first();

                                if ($warehouse_import) {
                                    $record['code'] = $warehouse_import->code;
                                    $record['link'] =  '<a target="_blank" href="'.route('warehouseImport.show', $warehouse_import->id).'">'.$warehouse_import->code.'</a>';
                                    $record['name'] = $warehouse_import->employee_create->fullname;

                                    $productImport = ProductImport::with(['employee_create' => withInfo()])
                                        ->where('warehouse_import_id', $warehouse_import->id)
                                         ->first();
                                    if ($productImport) {
                                        $record['code'] = $productImport->code;
                                        $record['link'] =  '<a target="_blank" href="'.route('productImport.show', $productImport->id).'">'.$productImport->code.'</a>';
                                        $record['name'] = $productImport->employee_create->fullname;
                                    }
                                }
                            }
                            
                        }
                    }
                }
                $formatted_date = date('d/m/Y', strtotime($inland->warehouse_date));
                $record['warehouse_date'] = $formatted_date;
                $record['qty'] = $inland->qty;
                $data[] = $record;
            }
        }

        if ($product_import_request) {
            $product_import_requests = json_decode($product_import_request, true);
            $productImportObj = ProductImportRequest::fromSub(function($io) use ($product_id ,$product_import_requests, $from_date, $to_date) {
                $select = [
                    'pir.id',
                    'p.product_id as pier_product_id',
                    DB::raw('p.qty as product_import_employee_order'),
                ];
                $io->from('product_import_request_details as p')
                    ->join('product_import_requests as pir', 'pir.id', '=', 'p.parent_id')
                    ->whereNotIn('pir.status', [3,2,6,5])
                    ->where('pir.type', 2)
                    ->whereIn('p.id', $product_import_requests)
                    ->where('p.product_id', $product_id);
        
                if (!empty($from_date)) {
                    $io->where('p.created_at', '>=', $from_date);
                }
        
                if (!empty($to_date)) {
                    $io->where('p.created_at', '<=', addDay($to_date));
                }
                $io->select($select);
            }, 'io')
            ->get();
            foreach ($productImportObj as $productI) {
                $record = [];
                $obj = ProductImportRequest::with([
                        'employee_create' => withInfo(true),
                        'customer' => function ($q) {
                            $q->select([
                                'id', 'code', 'fullname'
                            ]);
                        },
                        'approver' => withInfo(),
                    ])->where('id', $productI->id)
                    ->first();
    
                $record['code'] = $obj->code;
                $record['link_contract'] = '';
                $record['contract_code'] = '';
                $record['link'] =  '<a target="_blank" href="'.route('productImportRequest.show', $obj->id).'">'.$obj->code.'</a>';
                $record['name'] = $obj->employee_create->info->department->code.' - '.$obj->employee_create->fullname;
                
                $warehouseImportRequest = WarehouseImportRequest::with([
                    'employee_create' => withInfo()])
                    ->where('product_import_request_id', $obj->id)
                    ->first();

                if ($warehouseImportRequest) {
                    $record['code'] = $warehouseImportRequest->code;
                    $record['link'] =  '<a target="_blank" href="'.route('warehouseImportRequest.show', $warehouseImportRequest->id).'">'.$warehouseImportRequest->code.'</a>';
                    $record['name'] = $warehouseImportRequest->employee_create->fullname;

                    $warehouse_import = WarehouseImport::with(['employee_create' => withInfo(true)])->where('warehouse_import_request_id', $warehouseImportRequest->id)
                        ->first();
                        
                    if ($warehouse_import) {
                       $productImport = ProductImport::with(['employee_create' => withInfo()])->where('warehouse_import_id', $warehouse_import->id)
                            ->first();
                        if ($productImport) {
                            $record['code'] = $productImport->code;
                            $record['link'] =  '<a target="_blank" href="'.route('productImport.show', $productImport->id).'">'.$productImport->code.'</a>';
                            $record['name'] = $productImport->employee_create->fullname;
                        } else {
                            $record['code'] = $warehouse_import->code;
                            $record['link'] =  '<a target="_blank" href="'.route('warehouseImport.show', $warehouse_import->id).'">'.$warehouse_import->code.'</a>';
                            $record['name'] = $warehouse_import->employee_create->fullname;
                        }
                    }
                }
                $record['warehouse_date'] = '';
                $record['qty'] = $productI->product_import_employee_order;
                $data[] = $record;
            }
        }
  

        usort($data, function ($a, $b) {
            // Kiểm tra nếu warehouse_date là null
            if ($a['warehouse_date'] == '') return 1;
            if ($b['warehouse_date'] == '') return -1;
        
            // Chuyển đổi warehouse_date sang DateTime để so sánh
            $dateA = DateTime::createFromFormat('d/m/Y', $a['warehouse_date']);
            $dateB = DateTime::createFromFormat('d/m/Y', $b['warehouse_date']);
        
            return $dateA <=> $dateB;
        });

        // $mergedData = [];

        // foreach ($data as $item) {
        //     $code = $item['code'];

        //     if (!isset($mergedData[$code])) {
        //         // Nếu chưa có trong danh sách, thêm mới
        //         $mergedData[$code] = $item;
        //         $mergedData[$code]['qty'] = floatval($item['qty']); // Chuyển về số thực để cộng
        //         $mergedData[$code]['warehouse_date'] = [$item['warehouse_date']];
        //     } else {
        //         // Cộng dồn qty
        //         $mergedData[$code]['qty'] += floatval($item['qty']);
        //         // Nếu warehouse_date chưa tồn tại, thêm vào danh sách
        //         if (!in_array($item['warehouse_date'], $mergedData[$code]['warehouse_date'] ?? [])) {
        //             $mergedData[$code]['warehouse_date'][] = $item['warehouse_date'];
        //         }
        //     }
        // }

        // // Chuyển warehouse_date từ mảng sang chuỗi, ngăn cách bằng dấu phẩy
        // foreach ($mergedData as &$item) {
        //     $item['warehouse_date'] = implode(", ", $item['warehouse_date']);
        // }

        // // Chuyển về dạng mảng đánh số lại
        // $mergedData = array_values($mergedData);
        $dataObj = collect($data);
        $code = $request->code;
        $contractCode = $request->contract_code;
        $filtered = $dataObj;
        if (!empty($code)) {
            $filtered = $filtered->filter(fn($item) => str_contains(strtolower($item['code']), strtolower($code)));
        }
        
        if (!empty($contractCode)) {
            $filtered = $filtered->filter(fn($item) => str_contains(strtolower($item['contract_code']), strtolower($contractCode)));
        }
        // Reset key của Collection
        $result = $filtered->values();
        return $result;
    }

    public function getEmpTotalStock($request) {
        $mn_emp_ior_id_ary = $request->mn_emp_ior_id_ary;
        $emp_ror_id_ary = $request->emp_ror_id_ary;
        $from_date = $request->from_date;
        $to_date = $request->to_date;
        $product_id = $request->product_id;
        $data = [];
        if ($mn_emp_ior_id_ary) {
            $mn_emp_ior_id_ary = json_decode($mn_emp_ior_id_ary, true);
            $inland_order_request = InlandOrderRequestProductDetail::from('inland_order_request_product_details as d')
                ->select([
                    'ior.id as ior_id',
                    'ior.code as ior_code',
                    'iorp.product_id as mn_emp_rorp_product_id',
                    DB::raw('iorpd.qty AS qty'),
                    'ei.fullname as name',
                ])
                ->join('inland_order_request_products as iorp', 'iorpd.parent_id', '=', 'iorp.id')
                ->join('inland_order_requests as ior', 'iorp.parent_id', '=', 'ior.id')
                ->join('employees as e', 'ior.created_by', '=', 'e.id')
                ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
                ->whereNotIn('ior.status', [3, 0])
                ->whereIn('ior.id', $mn_emp_ior_id_ary)
                ->where('iorp.product_id', $product_id);
            if (!empty($from_date)) {
                $inland_order_request->where('ior.created_at', '>=', $from_date);
            }
            if (!empty($to_date)) {
                $inland_order_request->where('ior.created_at', '<=', addDay($to_date));
            }
            $inland_order_request = $inland_order_request->get();
            foreach ($inland_order_request as $inland) {
                $data[] = [ 
                    'code' => $inland->ior_code,
                    'qty' => $inland->qty,
                    'name' => $inland->name,
                    'link' => '<a href="'.route('inlandOrderRequest.show', $inland->ior_id).'"  target="_blank">'.$inland->ior_code.'</a>',
                ];
            }
        }
        if ($emp_ror_id_ary) {
            $emp_ror_id_ary = json_decode($emp_ror_id_ary, true);
            $dataRootOrderRequests = RootOrderRequest::whereNotIn('ror.status', [1, 5])
                ->select([
                    'ror.code', 
                    'ror.id',
                    'ei.fullname as name',
                    DB::raw('(CASE WHEN rorpd.qty = 0 THEN rorpd.request_qty ELSE rorpd.qty END) AS qty'),
                ])
                ->join('employees as e', 'ror.created_by', '=', 'e.id')
                ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
                ->from('root_order_requests as ror')
                ->join('root_order_request_products as rorp', 'ror.id', '=', 'rorp.parent_id')
                ->join('root_order_request_product_details as rorpd', 'rorpd.parent_id', '=', 'rorp.id')
                ->where('rorp.product_id', $product_id)
                ->whereIn('ror.id', $emp_ror_id_ary)
                ->get();
            foreach ($dataRootOrderRequests as $root) {
                $data[] = [
                    'code' => $root->code,
                    'qty' => $root->qty,
                    'name' => $root->name,
                    'link' => '<a href="'.route('rootOrderRequest.show', $root->id).'"  target="_blank">'.$root->code.'</a>',
                ];
            }
        }
        
        $dataObj = collect($data);
        return $dataObj;
    }

    public function getTotalStock($request) {
        $potn = $request->inland_summary2_id_ary;
        $ponk = $request->summary2_id_ary;
        $root = $request->ror_id_ary;
        $from_date = $request->from_date;
        $to_date = $request->to_date;
        $product_id = $request->product_id;
        $data = [];

        if ($root) {
            $rootAry = json_decode($root, true);
            $dataRootOrderRequests = RootOrderRequest::whereNotIn('ror.status', [1, 5])
                ->select([
                    'ror.code', 
                    'ror.id',
                    'ei.fullname as name',
                    DB::raw('(rorp.order_company_request_qty) AS stock_qty'),
                ])
                ->join('employees as e', 'ror.created_by', '=', 'e.id')
                ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
                ->from('root_order_requests as ror')
                ->join('root_order_request_products as rorp', 'ror.id', '=', 'rorp.parent_id')
                ->where('rorp.product_id', $product_id)
                ->whereIn('ror.id', $rootAry)
                ->where('rorp.order_company_request_qty', '>', 0)
                ->get();
            foreach ($dataRootOrderRequests as $key => $dataRoot) {
                $data[] = [ 
                    'code' => $dataRoot->code,
                    'qty' => $dataRoot->stock_qty,
                    'name' => $dataRoot->name,
                    'link' => '<a href="'.route('rootOrderRequest.show', $dataRoot->id).'"  target="_blank">'.$dataRoot->code.'</a>',
                ];
            }
        }
       
        if ($ponk) {
            $ponkAry = json_decode($ponk, true);
            $poDataNK = OrderSummary2::from('order_summary2 as os')
                            ->select(['os.id', 'os.code',  'ei.fullname as name', DB::raw('SUM(d.addition) AS stock_qty'), DB::raw("'nk' AS type")])
                            ->join('order_summary_product2 as d', 'd.parent_id', '=', 'os.id')
                            ->join('employees as e', 'os.created_by', '=', 'e.id')
                            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
                            ->leftJoin('purchase_invoices as pi', 'pi.order_summary2_id', '=', 'os.id')
                            ->where(function($u) {
                                $u->where('pi.status', '!=', 1)
                                    ->orWhereNull('pi.status');
                            })
                            ->whereIn('os.id', $ponkAry)
                            ->where('d.product_id', $product_id)
                            ->groupBy(['os.id'])
                            ->get();

            foreach ($poDataNK as $key => $dataNK) {
                $data[] = [ 
                    'code' => $dataNK->code,
                    'qty' => $dataNK->stock_qty,
                    'name' => $dataNK->name,
                    'link' => '<a href="'.route('orderSummary2.show', $dataNK->id).'"  target="_blank">'.$dataNK->code.'</a>',
                ];
            }
        }

        if ($potn) {
            $potnAry = json_decode($potn, true);
            $poDataTn = InlandOrderSummaryNew::from('inland_order_summary_news as os')
                    ->select(['os.id', 'os.code', 'ei.fullname as name', DB::raw('SUM(d.addition) AS stock_qty'), DB::raw("'tn' AS type")])
                    ->join('inland_order_summary_new_products as d', 'd.parent_id', '=', 'os.id')
                    ->join('employees as e', 'os.created_by', '=', 'e.id')
                    ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
                    ->leftJoin('inland_purchase_invoices as pi', 'pi.inland_order_summary_new_id', '=', 'os.id')
                    ->where('pi.status', '!=', 1)
                    ->whereIn('os.id', $potnAry)
                    ->where('d.product_id', $product_id)
                    ->groupBy(['os.id'])
                    ->get();
            foreach ($poDataTn as $key => $dataTn) {
                $data[] = [ 
                    'code' => $dataTn->code,
                    'qty' => $dataTn->stock_qty,
                    'name' => $dataTn->name,
                    'link' => '<a href="'.route('inlandOrderSummaryNew.show', $dataTn->id).'"  target="_blank">'.$dataTn->code.'</a>',
                ];
            }
        }
        $dataObj = collect($data);
        return $dataObj;
    }

    public function getTableTotalStockArrivedPrint($datas) {
        $rows = '';
        foreach ($datas as $index => $data) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $data['code']) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($data['qty'] != 0 ? formatCurrency($data['qty']) : '-') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. (!empty($data['name']) ? $data['name'] : '-') .'</td>'; 
            $rows .= '</tr>';
        }

        $result = '<table style="width: 100%; table-layout: auto; font-size: 14px;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 150px"><b>Số phiếu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px"><b>SL</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 150px"><b>Người lập</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }
}
