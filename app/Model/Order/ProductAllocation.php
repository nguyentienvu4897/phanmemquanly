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

class ProductAllocation extends BaseModel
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
        return $this->hasMany('App\Model\Order\ProductAllocationDetail', 'parent_id', 'id');
    }

    public function notification() {
        return $this->belongsTo('App\Model\Order\OrderNotification', 'order_notification_id', 'id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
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
                'notification' => function($q) {
                    $q->select(['id', 'brand_id', 'created_by', 'expired_date'])
                        ->with([
                            'employee_create' => withInfo(),
                            'brand' => function($q1) {
                                $q1->select(['id', 'name']);
                            }
                        ]);
                },
                'employee_create' => withInfo(),
            ])
            ->firstOrFail()
            ->toArray();
        $order_requests = OrderRequest::where('notification_id', $result['order_notification_id'])->where('status', 1)->pluck('id')->toArray();
        $requests = OrderRequestProduct::whereIn('parent_id', $order_requests)
            ->select(['id', 'product_id', 'adjusted_qty', 'allocated_qty', 'parent_id', 'unit_id'])
            ->with([
                'order_request' => function($q) {
                    $q->select(['id', 'code', 'created_by'])
                        ->with([
                            'employee_create' => withInfo()
                        ]);
                },
                'customers'
            ])
            ->get();
        $product_import = ProductImport::findOrFail($result['product_import_id']);
        $result['requests'] = $requests;
        $result['products'] = $result['product_import']['warehouse_import']['products'];
        $result['buy_contract'] = $product_import->product_arrived_notify->contract;
        $result['supplier'] = $product_import->supplier;
        return $result;
    }

    public static function searchByFilter($request) {
        $result = ProductAllocation::select([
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
            'notification' => function($q) {
                $q->select(['id', 'brand_id', 'created_by', 'expired_date'])
                    ->with([
                        'employee_create' => withInfo(),
                        'brand' => function($q1) {
                            $q1->select(['id', 'name']);
                        }
                    ]);
            },
        ]);

        if ($request->type == 'all') {
            FilterDepartmentHelper::applyFilterWithCreatedBy($result, $request, false);
        } elseif ($request->type == 'accounting' && Auth::user()->can('Kế toán kho')) {
            $result = $result->where('status', '!=', 3);
        } else $result = $result->where('created_by', Auth::user()->id);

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
        $this->code = "PPBH-".generateCode(5, $this->id);
        $this->save();
    }

    public function canView() {
        return Auth::user()->id == $this->created_by || (Auth::user()->can('Kế toán kho') && $this->status != 3);
    }

    public function canEdit() {
        return Auth::user()->id == $this->created_by && $this->status == 3;
    }

    public function validateDetails($products) {
        $requests = OrderRequest::where('notification_id', $this->order_notification_id)
            ->where('status', 1)
            ->pluck('id')
            ->toArray();
        foreach($products as $p) {
            $qty = 0;
            foreach($p['requests'] as $req) {
                $request = OrderRequest::where('notification_id', $this->order_notification_id)
                    ->where('id', $req['request_id'])
                    ->where('created_by', $req['employee_id'])
                    ->where('status', 1)
                    ->firstOrFail();
                $product = OrderRequestProduct::where('parent_id', $request->id)
                    ->where('product_id', $p['product_id'])
                    ->where('unit_id', $p['unit_id'])
                    ->firstOrFail();
                foreach($req['customers'] as $c) {
                    $detail = OrderRequestProductDetail::where('parent_id', $product->id)
                        ->where('customer_id', $c['customer_id'])
                        ->where('id', $c['detail_id'])
                        ->firstOrFail();
                    if ($c['allocate_qty'] > $detail->adjusted_qty - $detail->allocated_qty) return false;
                    $qty += $c['allocate_qty'];
                }
            }
            $group = OrderRequestProduct::whereIn('parent_id', $requests)
                ->where('product_id', $p['product_id'])
                ->where('unit_id', $p['unit_id'])
                ->select(['product_id', DB::raw('SUM(adjusted_qty) as adjusted_qty'), DB::raw('SUM(allocated_qty) as allocated_qty')])
                ->groupBy(['product_id', 'unit_id'])
                ->firstOrFail();
            $max = $group->adjusted_qty - $group->allocated_qty;
            $import = WarehouseImportLot::where('parent_id', $this->product_import->warehouse_import_id)
                ->where('product_id', $p['product_id'])
                ->where('unit_id', $p['unit_id'])
                ->first();
            if ($qty > $max || $qty > $import->qty || ($qty < $max && $qty < $import->qty)) return false;
        }
        return true;
    }

    public function syncDetails($products) {
        ProductAllocationDetail::where('parent_id', $this->id)->delete();
        foreach($products as $p) {
            foreach($p['requests'] as $req) {
                foreach($req['customers'] as $c) {
                    if ($c['allocate_qty'] == 0) continue;
                    $detail = new ProductAllocationDetail();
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
            $request = OrderRequest::findOrFail($d->request_id);
            $detail = OrderRequestProductDetail::where('id', $d->detail_id)
                ->firstOrFail();
            $product = OrderRequestProduct::where('id', $detail->parent_id)
                ->where('product_id', $d->product_id)
                ->firstOrFail();
            $detail->allocated_qty += $d->allocate_qty;
            $detail->save();

            $product->allocated_qty += $d->allocate_qty;
            $product->save();

            $lot = WarehouseImportLot::where('parent_id', $this->product_import->warehouse_import_id)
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
            $prepick_log->product_allocation_detail_id = $d->id;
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
