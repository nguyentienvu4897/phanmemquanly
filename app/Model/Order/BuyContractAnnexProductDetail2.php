<?php

namespace App\Model\Order;
use Auth;
use Illuminate\Database\Eloquent\Model;

class BuyContractAnnexProductDetail2 extends Model
{
    protected $table = "buy_contract_annex_product_detail2";

    public function order_request()
    {
        return $this->belongsTo(OrderRequest2::class, 'order_request2_id', 'id');
    }

    public function order_summary()
    {
        return $this->belongsTo(OrderSummary2::class, 'order_summary2_id', 'id');
    }

    public function buy_contract_detail2()
    {
        return $this->belongsTo(BuyContractProductDetail2::class, 'buy_contract_detail2_id', 'id');
    }

}
