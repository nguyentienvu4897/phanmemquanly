<?php

namespace App\Model\Order\FirmWarrantyConfirms;
use App\BaseModel;
use App\Model\Order\BuyContract2ProductGuarantee;
use App\Product;
use Illuminate\Support\Facades\DB;

class FirmWarrantyConfirmProductItem extends BaseModel
{
    protected $fillable = [
        'firm_warranty_confirm_id',
        'firm_warranty_confirm_product_id',
        'product_id',
        'product_name',
        'product_code',
        'qty',
        'price',
        'amount',
        'note',
        'contracted_qty'
    ];

    const CHO_XU_LY = 0;
    const DANG_XU_LY = 1;
    const DA_XU_LY = 2;
    const TU_CHOI_BAO_HANH = 3;


    public function product () {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function firm_warranty_confirm_product () {
        return $this->belongsTo(FirmWarrantyConfirmProduct::class, 'firm_warranty_confirm_product_id', 'id');
    }

    public function getContractingQty ($ignore_contract_id = null) {
        $query = BuyContract2ProductGuarantee::query()->from('buy_contract2_product_guarantees as bc2pg')
        ->select([DB::raw('SUM(bc2pg.qty) as qty')])
        ->leftJoin('buy_contract2 as bc2', 'bc2.id', '=', 'bc2pg.buy_contract2_id')
        ->where('bc2.status', 3)
        ->where('bc2pg.firm_warranty_confirm_item_id', $this->id);

        if ($ignore_contract_id) {
            $query->where('bc2.id', '!=', $ignore_contract_id);
        }

        $qty = $query->value('qty');

        return $qty ?? 0;
    }
}
