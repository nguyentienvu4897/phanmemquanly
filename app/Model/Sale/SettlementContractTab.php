<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Model\Customers\WrSettlement\WrSettlementContractDetail;
use App\Model\Sale\Firm\Settlement\FirmSettlementContractDetail;
use App\Traits\ContractApproveHistoryTrait;
use App\Traits\GenerateCodeTrait;


class SettlementContractTab extends BaseModel
{
    use GenerateCodeTrait, ContractApproveHistoryTrait;

    protected $fillable = [
        'settlement_id',
        'contractable_id',
        'contractable_type',
        'contract_code'
    ];

    /**
     * @return HasMany
     */
    public function departments()
    {
        return $this->hasMany(SettlementContractDepartment::class, 'settlement_tab_id');
    }

    /**
     * @return HasMany
     */
    public function employees()
    {
        return $this->hasMany(SettlementContractEmployee::class, 'settlement_tab_id');
    }

    /**
     * @return HasOne
     */
    public function firm_detail()
    {
        return $this->hasOne(FirmSettlementContractDetail::class, 'settlement_tab_id');
    }

    /**
     * @return HasOne
     */
    public function wr_detail()
    {
        return $this->hasOne(WrSettlementContractDetail::class, 'settlement_tab_id');
    }

}
