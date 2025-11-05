<?php

namespace App\Model\Sale;

use App\Contract;
use App\Product;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $contract_process_payment_id
 * @property int $product_id
 * @property int $quantity
 */
class ContractStateDelivery extends Model
{

    protected $fillable = ['contract_id', 'contract_process_payment_id', 'product_id', 'quantity', 'state'];

    public function contract_process_payment ()
    {
        return $this->belongsTo(ContractProcessPayment::class, 'contract_process_payment_id', 'id');
    }

    public function contract()
    {
        return $this->belongsTo(Contract::class, 'contract_id', 'id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

}
