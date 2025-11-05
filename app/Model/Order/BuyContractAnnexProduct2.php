<?php

namespace App\Model\Order;

use App\Product;
use Auth;
use Illuminate\Database\Eloquent\Model;

class BuyContractAnnexProduct2 extends Model
{
    protected $table = "buy_contract_annex_product2";

    public function details () {
        return $this->hasMany(BuyContractAnnexProductDetail2::class, 'parent_id', 'id');
    }

    public function product () {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function buy_contract_product2()
    {
        return $this->belongsTo(BuyContractProduct2::class, 'buy_contract_product2_id', 'id');
    }

}
