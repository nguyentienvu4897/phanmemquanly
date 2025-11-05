<?php

namespace App\Services\Sale;

use App\Model\Sale\ContractApproveHistory;

class ContractApproveHistoryService
{
    public static function saveLogApprove($contract_id, $contract_type, $note, $type, $receiver_id = null)
    {
        ContractApproveHistory::query()->create([
            'contractable_id' => $contract_id,
            'contractable_type' => $contract_type,
            'note' => $note,
            'receiver_id' => $receiver_id,
            'type' => $type
        ]);
    }
}
