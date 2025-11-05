<?php

namespace App\Model\Sale\Firm\Contract;

use Illuminate\Database\Eloquent\Model;


/**
 * Class ProjectContractProcessPayment
 * @property float amount
 * @property integer $project_contract_id
 * @property float $percent
 * @property string $note
 * @property string $addition_content

 * @package App\Model\Sale
 */

class FirmContractProcessPayment extends Model
{

    protected $fillable = [
        'firm_contract_id',
        'amount',
        'percent',
        'note',
        'addition_content',

    ];

    public function receipts () {
        return $this->hasMany('App\Model\Accounting\ReceiptPayment','payment_id','id');
    }

}
