<?php

namespace App\Traits;

use App\Model\Sale\ContractApproveHistory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Trait ContractApproveHistoryTrait
 * @package App\Traits\ContractApproveHistoryTrait
 * @mixin Model
 */
trait ContractApproveHistoryTrait
{
    public function logApproves()
    {
        return $this->morphMany(ContractApproveHistory::class, 'contractable');
    }

    public function getLogApproves($contract_id, $contract_type) {
        $logs = ContractApproveHistory::query()->with(['employee_create.info.department', 'receiver.info.department'])->where([
            'contractable_id' => $contract_id,
            'contractable_type' => $contract_type,
        ])->orderBy('created_at')->get();

        $logs = $logs->map(function ($item) {
            $item->type = ContractApproveHistory::TYPES[$item->type];
            $item->created_date = $item->created_at->format('d/m/Y H:i');
            return $item;
        });

        $this->log_approves = $logs;
    }
}
