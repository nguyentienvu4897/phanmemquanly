<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;
use Auth;

class InlandOrderRequestProductBuyerGroup extends Model
{
    public function products() {
        return $this->hasMany('App\Model\Order\InlandOrderRequestProductBuyer', 'buyer_group_id', 'id');
    }

    public function parent() {
        return $this->belongsTo('App\Model\Order\InlandOrderRequest', 'parent_id', 'id' );
    }

    public function buyer() {
        return $this->belongsTo( 'App\Employee', 'buyer_id', 'id' );
    }

    public function inland_buy_contracts() {
        return $this->belongsToMany('App\Model\Order\InlandBuyContract', 'App\Model\Order\InlandContractHasBuyerGroup', 'buyer_group_id', 'inland_buy_contract_id');
    }

    public function canCreateBuyContract() {
        return $this->buyer_id == Auth::user()->id && !$this->is_finished;
    }

    public static function getDataForBuyContract($id) {
        $result = self::where('id', $id)
            ->with([
                'parent' => function($q) {
                    $q->select(['id', 'code', 'created_by']);
                },
                'products' => function($q) {
                    $q->with([
                        'product' => function($q2) {
                            $q2->select(["inland_order_request_products.*", "products.vat_percent as vat_percent1"])
                                ->join('products', 'products.id', '=', 'inland_order_request_products.product_id')
                                ->with([
                                    'product_detail' => function($q3) {
                                        $q3->with([
                                            'customer',
                                        ]);
                                    }
                                ]);
                        },
                        'buyer_group' => function($q1) {
                            $q1->with([
                                'parent' => function($q2) {
                                    $q2->select(['id', 'code', 'created_by'])
                                        ->with([
                                            'employee_create' => withInfo(true)
                                        ]);
                                },
                            ]);
                        }
                    ])
                    ->whereRaw('qty > qty_in_contract');
                },
            ])
            ->first();
        foreach ($result->products ?? [] as $item) {
            $qty = 0;
            $product_details = object_get($item, 'product.product_detail');
            foreach ($product_details ?? [] as $detail) {
                // get inland buy contract product details
                $contractDetail = InlandBuyContractProductDetail::selectRaw("SUM(qty) as total_qty")
                    ->where('inland_order_request_product_detail_id', $detail->id)
                    ->where('buyer_group_id', $result->id)
                    ->first();
                if ($contractDetail) {
                    $sub_qty = $detail->qty - $contractDetail->total_qty;
                    $detail->qty = $sub_qty;
                    $qty += $sub_qty;
                } else {
                    $qty += $detail->qty;
                }
            }
            object_get($item, 'product') ?  $item->product->qty = $qty : '';
        }
        return $result;
    }

    public function isConflictWith($buyer_group) {
        foreach($this->products as $p) {
            foreach($buyer_group->products as $p1) {
                if ($p->isConflictWith($p1)) return true;
            }
        }
        return false;
    }

    public function getIsFinishedAttribute() {
        foreach($this->products as $p) {
            $qty_in_contract = 0;
            $inlandRequestDetail = InlandOrderRequestProductDetail::where('parent_id', $p->request_product_id)
                                        ->get()->pluck('id');
            $inlandRequestDetailArr = $inlandRequestDetail ? $inlandRequestDetail->toArray() : [];
            if ($inlandRequestDetailArr) {
                $contract = InlandBuyContractProductDetail::selectRaw("SUM(qty) as total_qty")
                    ->where('buyer_group_id', $p->buyer_group_id)
                    ->whereIn("inland_order_request_product_detail_id", $inlandRequestDetailArr)
                    ->first();
                $qty_in_contract = $contract ? $contract->total_qty : 0;
            }
            if ((int) $p->qty > (int) $qty_in_contract) return false;
        }
        return true;
    }
}
