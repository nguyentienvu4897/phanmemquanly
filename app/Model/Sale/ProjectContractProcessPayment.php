<?php

namespace App\Model\Sale;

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

class ProjectContractProcessPayment extends Model
{

    protected $fillable = [
        'project_contract_id',
        'amount',
        'percent',
        'note',
        'addition_content',

    ];
}
