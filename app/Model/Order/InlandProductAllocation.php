<?php

namespace App\Model\Order;
use App\BaseModel;
use App\Helpers\FilterDepartmentHelper;
use Auth;
use App\Product;
use DB;
use App\Model\Warehouse\WarehouseImportLot;
use App\Model\Warehouse\Stock;
use App\Model\Warehouse\PrepickStock;
use App\Model\Warehouse\PrepickStockDetail;
use App\Model\Warehouse\PrepickLog;
use App\Model\Warehouse\ProductImport;

class InlandProductAllocation extends BaseModel
{
    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $productImport = $model->product_import;
            FilterDepartmentHelper::saveInfo($model, $productImport);
        });
    }

    public function product_import() {
        return $this->belongsTo('App\Model\Warehouse\ProductImport', 'product_import_id', 'id');
    }

    public function details() {
        return $this->hasMany('App\Model\Order\InlandProductAllocationDetail', 'parent_id', 'id');
    }

    public function inland_buy_contract() {
        return $this->belongsTo('App\Model\Order\InlandBuyContract', 'inland_buy_contract_id', 'id');
    }

    public static function getData($id) {
        $result = self::where('id', $id)
            ->with([
                'details',
                'product_import' => function($q) {
                    $q->select(['id', 'code', 'warehouse_import_id'])
                        ->with([
                            'warehouse_import' => function($q1) {
                                $q1->select(['id'])
                                    ->with(['products']);
                            }
                        ]);
                },
                'inland_buy_contract' => function($q) {
                    $q->select(['id', 'code']);
                },
                'employee_create' => withInfo(),
            ])
            ->firstOrFail()
            ->toArray();
        $product_import = ProductImport::findOrFail($result['product_import_id']);
        $inland_buy_contract_id = $product_import->product_arrived_notify->inland_buy_contract_id;
        $buyer_group_ids = InlandContractHasBuyerGroup::where('inland_buy_contract_id', $inland_buy_contract_id)->pluck('buyer_group_id')->toArray();
        $buyer_products = InlandOrderRequestProductBuyer::whereIn('buyer_group_id', $buyer_group_ids)
            ->with([
                'buyer_group' => function($q) {
                    $q->with([
                        'parent' => function($q) {
                            $q->select(['id', 'code', 'created_by'])
                                ->with([
                                    'employee_create' => withInfo()
                                ]);
                        },
                    ]);
                },
                'product' => function($q) {
                    $q->with(['customers']);
                }
            ])
            ->get();
        $result['buyer_products'] = $buyer_products;
        $result['products'] = $result['product_import']['warehouse_import']['products'];
        return $result;
    }

    public static function searchByFilter($request) {
        $result = self::select([
            'id',
            'created_at',
            'code',
            'product_import_id',
            'created_by',
            'status'
        ])->with([
            'employee_create' => withInfo(),
            'product_import' => function($q) {
                $q->select(['id', 'code']);
            },
            'inland_buy_contract' => function($q) {
                $q->select(['id', 'code']);
            },
        ]);

        // if ($request->type == 'index') {
        //     $result = $result->where('created_by', Auth::user()->id);
        // }
        if ($request->type == 'all') {
            FilterDepartmentHelper::applyFilterWithCreatedBy($result, $request, false);
        } else {
            $result = $result->where('created_by', Auth::user()->id);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function generateCode() {
        $this->code = "PPBHTN-".generateCode(5, $this->id);
        $this->save();
    }

    public function canView() {
        return Auth::user()->id == $this->created_by || (Auth::user()->can('Kế toán kho') && $this->status != 3);
    }

    public function canEdit() {
        return Auth::user()->id == $this->created_by && $this->status == 3;
    }

    public function validateDetails($products) {
        $buyer_group_ids = InlandContractHasBuyerGroup::where('inland_buy_contract_id', $this->inland_buy_contract_id)->pluck('buyer_group_id')->toArray();
        foreach($products as $p) {
            $qty = 0;
            foreach($p['requests'] as $req) {
                $request = InlandOrderRequest::where('id', $req['request_id'])
                    ->where('created_by', $req['employee_id'])
                    ->where('status', 1)
                    ->firstOrFail();
                $product = InlandOrderRequestProduct::where('parent_id', $request->id)
                    ->where('product_id', $p['product_id'])
                    ->where('unit_id', $p['unit_id'])
                    ->firstOrFail();
                foreach($req['customers'] as $c) {
                    $detail = InlandOrderRequestProductDetail::where('parent_id', $product->id)
                        ->where('customer_id', $c['customer_id'])
                        ->where('id', $c['detail_id'])
                        ->firstOrFail();
                    if ($c['allocate_qty'] > $detail->qty - $detail->allocated_qty) return false;
                    $qty += $c['allocate_qty'];
                }
            }
            $group = InlandOrderRequestProductBuyer::from('inland_order_request_product_buyers as pb')
                ->leftJoin('inland_order_request_products as rp', 'pb.request_product_id', '=', 'rp.id')
                ->whereIn('pb.buyer_group_id', $buyer_group_ids)
                ->where('rp.product_id', $p['product_id'])
                ->where('rp.unit_id', $p['unit_id'])
                ->select(['rp.product_id', DB::raw('SUM(pb.qty) as qty'), DB::raw('SUM(pb.arrived_qty) as arrived_qty')])
                ->groupBy(['rp.product_id', 'rp.unit_id'])
                ->firstOrFail();
            $max = $group->qty - $group->arrived_qty;
            $import = WarehouseImportLot::where('parent_id', $this->product_import->warehouse_import_id)
                ->where('product_id', $p['product_id'])
                ->where('unit_id', $p['unit_id'])
                ->first();
            if ($qty > $max || $qty > $import->qty || ($qty < $max && $qty < $import->qty)) return false;
        }
        return true;
    }

    public function syncDetails($products) {
        InlandProductAllocationDetail::where('parent_id', $this->id)->delete();
        foreach($products as $p) {
            foreach($p['requests'] as $req) {
                foreach($req['customers'] as $c) {
                    if ($c['allocate_qty'] == 0) continue;
                    $detail = new InlandProductAllocationDetail();
                    $detail->parent_id = $this->id;
                    $detail->product_id = $p['product_id'];
                    $detail->employee_id = $req['employee_id'];
                    $detail->allocate_qty = $c['allocate_qty'];
                    $detail->expire_date = $c['expire_date'];
                    $detail->customer_id = $c['customer_id'];
                    $detail->detail_id = $c['detail_id'];
                    $detail->request_id = $req['request_id'];
                    $detail->save();
                }
            }
        }
    }

    public function approve() {
        foreach($this->details as $d) {
            $request = InlandOrderRequest::findOrFail($d->request_id);
            $detail = InlandOrderRequestProductDetail::where('id', $d->detail_id)
                ->firstOrFail();
            $product = InlandOrderRequestProduct::where('id', $detail->parent_id)
                ->where('product_id', $d->product_id)
                ->firstOrFail();
            $buyer_product = InlandOrderRequestProductBuyer::where('request_product_id', $product->id)
                ->where('buyer_id', $this->inland_buy_contract->created_by)
                ->firstOrFail();
            $detail->allocated_qty += $d->allocate_qty;
            $detail->save();

            $buyer_product->arrived_qty += $d->allocate_qty;
            $buyer_product->save();

            $lot = $import = WarehouseImportLot::where('parent_id', $this->product_import->warehouse_import_id)
                ->where('product_id', $d['product_id'])
                ->where('unit_id', $product->unit_id)
                ->first();
            $prepick_qty = $d->allocate_qty * $lot->unit_coefficient;
            $d->prepick_qty = $prepick_qty;
            $d->save();
            $stock = Stock::where('warehouse_id', $this->product_import->warehouse_id)
                ->where('product_id', $d['product_id'])
                ->first();
            $stock->prepick_qty += $prepick_qty;
            $stock->save();

            $prepick_stock_detail = PrepickStockDetail::where('stock_id', $stock->id)
                ->where('employee_id', $d->employee_id)
                ->where('customer_id', $d->customer_id)
                ->where('expire_date', $d->expire_date)
                ->first();
            if (!$prepick_stock_detail) {
                $prepick_stock_detail = new PrepickStockDetail();
                $prepick_stock_detail->stock_id = $stock->id;
                $prepick_stock_detail->employee_id = $d->employee_id;
                $prepick_stock_detail->customer_id = $d->customer_id;
                $prepick_stock_detail->expire_date = $d->expire_date;
                $prepick_stock_detail->qty = 0;
            }
            $prepick_log = new PrepickLog();
            $prepick_log->inland_product_allocation_detail_id = $d->id;
            $prepick_log->qty_before = $prepick_stock_detail->qty;
            $prepick_log->change = $prepick_qty;

            $prepick_stock_detail->qty += $prepick_qty;
            $prepick_stock_detail->save();

            $prepick_log->prepick_stock_detail_id = $prepick_stock_detail->id;
            $prepick_log->qty_after = $prepick_stock_detail->qty;
            $prepick_log->save();
        }
    }

}
