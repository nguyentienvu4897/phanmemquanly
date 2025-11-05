<?php

namespace App\Model\Order;
use App\BaseModel;
use Auth;
use App\Product;
use App\Model\Sale\Supplier;
use App\Model\Order\OrderRequest;
use DB;
use App\Model\Common\Notification;
use Illuminate\Support\Facades\Redis;

class SummaryAnnex extends BaseModel
{
    protected $table = 'summary_annexs';

    public function products() {
        return $this->hasMany('App\Model\Order\SummaryAnnexProduct', 'parent_id', 'id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function first_approver() {
        return $this->belongsTo('App\Employee', 'first_approver_id', 'id');
    }

    public function parent() {
        return $this->belongsTo('App\Model\Order\OrderSummary', 'parent_id', 'id');
    }

    public function contract() {
        return $this->belongsTo('App\Model\Order\BuyContract', 'buy_contract_id', 'id');
    }

    public static function getDataForShow($id) {
        $result = self::where('id', $id)
            ->with([
                'employee_create' => withInfo(),
                'approver' => withInfo(),
                'first_approver' => withInfo(),
                'products' => function($q) {
                    $q->with([
                        'details' =>function($q1) {
                            $q1->with([
                                'order_request' => function($q) {
                                    $q->select(['id', 'code', 'created_by'])
                                        ->with([
                                            'employee_create' => withInfo(true)
                                        ]);
                                },
                                'customers'
                            ]);
                        }
                    ]);
                },
                'contract' => function($q) {
                    $q->select(['id', 'code', 'currency']);
                },
                'parent' => function($q) {
                    $q->select(['id', 'code']);
                }
            ])
            ->first();
        return $result;
    }

    public static function getDataForEdit($id) {
        $result = self::where('id', $id)
            ->with([
                'employee_create' => withInfo(),
                'approver' => withInfo(),
                'first_approver' => withInfo(),
                'products' => function($q) {
                    $q->with([
                        'details' =>function($q1) {
                            $q1->with([
                                'order_request' => function($q) {
                                    $q->select(['id', 'code', 'created_by'])
                                        ->with([
                                            'employee_create' => withInfo(true)
                                        ]);
                                },
                                'customers'
                            ]);
                        }
                    ]);
                },
                'contract' => function($q) {
                    $q->select(['id', 'code'])
                        ->with([
                            'products'
                        ]);
                },
                'parent' => function($q) {
                    $q->select(['id', 'code']);
                }
            ])
            ->first();
        return $result;
    }

    public static function searchByFilter($request) {
        $orders = SummaryAnnex::select([
            'id',
            'created_at',
            'code',
            'created_by',
            'status',
            'approver_id',
            'first_approver_id',
            'parent_id',
            'buy_contract_id'
        ])->with([
            'employee_create'=> function($query) {
                $query->select(['id', 'employee_info_id'])
                    ->with([
                        'info' => function($q) {
                            $q->select(['id', 'fullname']);
                        }
                    ]);
            },
            'approver'=> function($query) {
                $query->select(['id', 'employee_info_id'])
                    ->with([
                        'info' => function($q) {
                            $q->select(['id', 'fullname']);
                        }
                    ]);
            },
            'first_approver'=> function($query) {
                $query->select(['id', 'employee_info_id'])
                    ->with([
                        'info' => function($q) {
                            $q->select(['id', 'fullname']);
                        }
                    ]);
            },
            'parent' => function($q) {
                $q->select(['id', 'code']);
            },
            'contract' => function($q) {
                $q->select(['id', 'code']);
            }
        ]);

        if ($request->type == 'approve' && Auth::user()->can('Mua hàng')) {
            $orders = $orders->where('approver_id', Auth::user()->id)->where('status', '!=', 0)->where('status', '!=', 5);
        } else if ($request->type == 'first_approve') {
            $orders = $orders->where('first_approver_id', Auth::user()->id)->where('status', '!=', 0);
        } else $orders = $orders->where('created_by', Auth::user()->id);

        if (!empty($request->code)) {
            $orders = $orders->where('code', 'like', '%'.$request->code.'%');
        }

        if (empty($request->get('order'))) {
            $orders = $orders->orderBy('created_at', 'DESC');
        }

        return $orders;
    }

    public function generateCode() {
        $this->code = "PLDH-".generateCode(5, $this->id);
        $this->save();
    }

    public function syncProducts($products) {
        $data = [
            'result' => true,
            'reduced_requests' => []
        ];
        $product_ids = SummaryAnnexProduct::where('parent_id', $this->id)->pluck('id')->toArray();
        $detail_ids = SummaryAnnexProductDetail::whereIn('parent_id', $product_ids)->pluck('id')->toArray();
        SummaryAnnexProductCustomerDetail::whereIn('parent_id', $detail_ids)->delete();
        SummaryAnnexProductDetail::whereIn('parent_id', $product_ids)->delete();
        SummaryAnnexProduct::where('parent_id', $this->id)->delete();
        foreach($products as $p) {
            $contract_product = BuyContractProduct::where('parent_id', $this->buy_contract_id)
                ->where('product_id', $p['product_id'])
                ->first();
            $product = new SummaryAnnexProduct();
            $product->product_id = $p['product_id'];
            $product->product_name = $p['product_name'];
            $product->model_id = $contract_product ? $contract_product->model_id : $p['model_id'];
            $product->model_name = $p['model_name'];
            $product->all_barcodes = $p['all_barcodes'];
            $product->unit_id = $contract_product ? $contract_product->unit_id : $p['unit_id'];
            $product->unit_name = $p['unit_name'];
            $product->code = $contract_product ? $contract_product->code : $p['code'];
            $product->price = $p['price'];
            $product->parent_id = $this->id;
            $product->qty = $p['qty'];
            $product->addition = $p['addition'];
            $product->reduction = $p['reduction'];
            $product->total_qty = $p['total_qty'];
            $product->contract_qty = $contract_product ? $contract_product->qty : 0;
            $product->contract_price = $contract_product ? $contract_product->supplier_price: 0;
            $product->save();

            foreach($p['details'] as $d) {
                $req_product = OrderRequestProduct::where('parent_id', $d['request_id'])
                    ->where('product_id', $p['product_id'])
                    ->firstOrFail();
                if ($req_product->qty < $d['reduction']) {
                    $data['result'] = false;
                    return $data;
                }
                $detail = new SummaryAnnexProductDetail();
                $detail->parent_id = $product->id;
                $detail->product_id = $product->product_id;
                $detail->request_id = $d['request_id'];
                $detail->qty = $req_product->qty;
                $detail->reduction = $d['reduction'];
                $detail->save();

                if ($d['reduction'] > 0) array_push($data['reduced_requests'], $d['request_id']);

                foreach($d['customers'] as $c) {
                    $req_customer = OrderRequestProductDetail::findOrFail($c['detail_id']);
                    if ($req_customer->qty < $c['reduction']) {
                        $data['result'] = false;
                        return $data;
                    }
                    $customer_detail = new SummaryAnnexProductCustomerDetail();
                    $customer_detail->parent_id = $detail->id;
                    $customer_detail->detail_id = $c['detail_id'];
                    $customer_detail->qty = $req_customer->qty;
                    $customer_detail->customer_name = $req_customer->customer_name;
                    $customer_detail->reduction = $c['reduction'];
                    $customer_detail->save();
                }
            }
        }
        return $data;
    }

    public function approve() {
        foreach($this->products as $p) {
            foreach($p->details as $d) {
                $req_product = OrderRequestProduct::where('parent_id', $d->request_id)
                    ->where('product_id', $p->product_id)
                    ->firstOrFail();
                $req_product->adjusted_qty = $req_product->qty - $d->reduction;
                $req_product->save();
                foreach($d->customers as $c) {
                    $req_customer = OrderRequestProductDetail::findOrFail($c->detail_id);
                    $req_customer->adjusted_qty = $req_customer->qty - $c->reduction;
                    $req_customer->save();
                }
            }
        }
    }

    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if ($this->status != 3) {
            if (Auth::user()->can('Mua hàng') && Auth::user()->id == $this->approver_id) return true;
            if (Auth::user()->can('Duyệt đơn hàng theo hãng') && Auth::user()->id == $this->first_approver_id) return true;
        }
        return false;
    }

    public function canEdit() {
        return $this->status == 3 && $this->created_by == Auth::user()->id;
    }

    public function canApprove() {
        return $this->status == 5 && $this->first_approver_id == Auth::user()->id && Auth::user()->can('Duyệt đơn hàng theo hãng');
    }

    public function canAnnexContract() {
        return $this->status == 2 && $this->approver_id == Auth::user()->id && Auth::user()->can('Mua hàng');
    }
}
