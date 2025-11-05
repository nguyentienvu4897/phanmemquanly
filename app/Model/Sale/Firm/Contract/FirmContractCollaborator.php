<?php

namespace App\Model\Sale\Firm\Contract;

use Illuminate\Database\Eloquent\Model;


/**
 * Class FirmContractCollaborator
 */

class FirmContractCollaborator extends Model
{

    protected $fillable = [
        'firm_contract_id',
        'collaborator_employee_id',
        'collaborator_employee_address',
        'collaborator_employee_phone',
    ];

    /**
     * @return BelongsTo
     */
    public function employee_create()
    {
        return $this->belongsTo('App\Employee', 'collaborator_employee_id', 'id');
    }
}
