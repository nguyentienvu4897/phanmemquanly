<?php

namespace App\Model\Order;
use App\BaseModel;
use Auth;
use App\Product;
use App\Model\Product\Unit;
use App\Model\Sale\Customer;
use App\Model\Common\Department;
use App\Model\Order\OrderRequestProduct;
use App\Model\Order\OrderRequestProductDetail;

class OrderRequest extends BaseModel
{
    public static function boot()
    {
        parent::boot();

        self::deleting(function($model){
            $product_ids = OrderRequestProduct::where('parent_id', $model->id)->pluck('id')->toArray();
            OrderRequestProductDetail::whereIn('parent_id', $product_ids)->delete();
            OrderRequestProduct::where('parent_id', $model->id)->delete();
        });
    }

    public function products() {
        return $this->hasMany('App\Model\Order\OrderRequestProduct', 'parent_id', 'id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function department_approver() {
        return $this->belongsTo('App\Employee', 'department_approver_id', 'id');
    }

    public function brand() {
        return $this->belongsTo('App\Model\Product\Brand', 'brand_id', 'id');
    }

    public function notification() {
        return $this->belongsTo('App\Model\Order\OrderNotification', 'notification_id', 'id');
    }

    public static function getDataForEdit($id) {
        $order = self::where('id', $id)
            ->with([
                'department_approver' => withInfo(),
                'approver' => withInfo(),
                'products' => function($q) {
                    $q->with(['customers']);
                }
            ])
            ->first()
            ->toArray();
        for ($i = 0; $i < count($order['products']); $i++) {
            $p = Product::findOrFail($order['products'][$i]['product_id']);
            $order['products'][$i]['model'] = $p->model;
            $order['products'][$i]['manufacture'] = $p->manufacture;
            $order['products'][$i]['origin'] = $p->origin;
            $order['products'][$i]['units'] = $p->units_info;
        }
        return $order;
    }

    public static function getDataForShow($id) {
        $order = self::where('id', $id)
            ->with([
                'department_approver' => withInfo(),
                'approver' => withInfo(),
                'products' => function($q) {
                    $q->with(['customers']);
                },
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                },
                'employee_create' => withInfo(true),
            ])
            ->first()
            ->toArray();
        for ($i = 0; $i < count($order['products']); $i++) {
            $p = Product::findOrFail($order['products'][$i]['product_id']);
            $order['products'][$i]['units'] = $p->units_info;
        }
        return $order;
    }

    public static function searchByFilter($request) {
        $orders = OrderRequest::select([
            'id',
            'created_at',
            'code',
            'created_by',
            'status',
            'approver_id',
            'department_approver_id',
            'send_time',
            'department_approve_time',
            'approved_time',
            'notification_id',
            'brand_id'
        ])->with([
            'employee_create'=> withInfo(true),
            'department_approver'=> withInfo(),
            'approver'=> withInfo(),
            'notification' => function($q) {
                $q->with([
                    'employee_create'=> withInfo(),
                    'brand'=> function($query) {
                        $query->select(['id', 'name']);
                    },
                ]);
            },
            'brand' => function($q) {
                $q->select(['id', 'name']);
            }
        ]);

        if ($request->type == 'approve' && Auth::user()->can('Tổng hợp đặt hàng')) {
            $orders = $orders->where('status', '!=', 0)->where('status', '!=', 3)->where('status', '!=', 6)->where('approver_id', Auth::user()->id);
        } else if ($request->type == 'department_approve' && Auth::user()->can('Duyệt yêu cầu đặt hàng')) {
            $orders = $orders->where('status', '!=', 0)->where('status', '!=', 3)->where('department_approver_id', Auth::user()->id);
        } else $orders = $orders->where('created_by', Auth::user()->id);

        if (!empty($request->code)) {
            $orders = $orders->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->notification)) {
            $orders = $orders->where('notification_id', $request->notification);
        }

        if ($request->status == '0' || !empty($request->status)) {
            $orders = $orders->where('status', $request->status);
        }

        if (!empty($request->created_by)) {
            $orders = $orders->where('created_by', $request->created_by);
        }

        if (!empty($request->department)) {
            $orders = $orders->whereIn('created_by', Department::getMembers($request->department));
        }

        if (!empty($request->approver)) {
            $orders = $orders->where('approver_id', $request->approver);
        }

        if (!empty($request->brand)) {
            $orders = $orders->where('brand_id', $request->brand);
        }

        if (empty($request->get('order'))) {
            $orders = $orders->orderBy('created_at', 'DESC');
        }

        return $orders;
    }

    public function syncProducts($products) {
        $product_ids = OrderRequestProduct::where('parent_id', $this->id)->pluck('id')->toArray();
        OrderRequestProductDetail::whereIn('parent_id', $product_ids)->delete();
        OrderRequestProduct::where('parent_id', $this->id)->delete();
        foreach ($products as $p) {
            $product = Product::findOrFail($p['product_id']);
            $unit = Unit::findOrFail($p['unit_id']);
            $order_product = new OrderRequestProduct();
            $order_product->product_id = $p['product_id'];
            $order_product->product_name = $product->name;
            $order_product->model_name = $product->model->name;
            $order_product->model_id = $product->model_id;
            $order_product->all_barcodes = $product->all_barcodes;
            $order_product->unit_id = $unit->id;
            $order_product->unit_name = $unit->name;
            $order_product->avatar = $product->avatar;
            $order_product->code = $product->code;
            $order_product->manufacture_id = $product->manufacture_id;
            $order_product->manufacture_name =$product->manufacture->name;
            $order_product->origin_id = $product->origin_id;
            $order_product->origin_name = $product->origin->name;
            $order_product->price = Product::getPriceByUnitAndType($order_product->product_id, $order_product->unit_id, 1)->price;
            $order_product->parent_id = $this->id;
            $order_product->qty = 0;
            $order_product->adjusted_qty = 0;
            // $order_product->allocated_qty = 0;
            $order_product->save();
            $qty = 0;
            foreach ($p['details'] as $detail) {
                $customer = Customer::findOrFail($detail['customer_id']);
                $d = new OrderRequestProductDetail();
                $d->customer_id = $detail['customer_id'];
                $d->customer_name = $customer->fullname;
                $d->qty = $detail['qty'];
                $d->adjusted_qty = $detail['qty'];
                $d->allocated_qty = 0;
                $d->date_needed = $detail['date_needed'];
                $d->note = $detail['note'];
                $d->parent_id = $order_product->id;
                $d->save();
                $qty += $d->qty;
            }
            $order_product->qty = $qty;
            $order_product->adjusted_qty = $qty;
            $order_product->save();
        }
    }

    public function generateCode() {
        $this->code = "PDH-".generateCode(5, $this->id);
        $this->save();
    }

    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if ($this->status != 3 && Auth::user()->can('Tổng hợp đặt hàng') && Auth::user()->id == $this->approver_id) return true;
        if ($this->status != 3 && Auth::user()->can('Duyệt yêu cầu đặt hàng') && Auth::user()->id == $this->department_approver_id) return true;
        if ($this->status == 1 && Auth::user()->can('Mua hàng')) return true;
        if ($this->status == 1 && Auth::user()->can('Duyệt đề xuất đặt hàng')) return true;
        if ($this->status == 1 && Auth::user()->can('Duyệt hợp đồng đặt hàng')) return true;
        return false;
    }

    public function canApprove() {
        if ($this->status != 2) return false;
        if (Auth::user()->can('Tổng hợp đặt hàng') && Auth::user()->id == $this->approver_id) return true;
        return false;
    }

    public function canDepartmentApprove() {
        if ($this->status != 6) return false;
        if (Auth::user()->can('Duyệt yêu cầu đặt hàng') && Auth::user()->id == $this->department_approver_id) return true;
        return false;
    }

    public function canEdit() {
        return $this->status == 3 && $this->created_by == Auth::user()->id;
    }

    public function canDelete() {
        return $this->status == 3 && $this->created_by == Auth::user()->id;
    }
}
