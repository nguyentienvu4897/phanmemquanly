<?php

namespace App\Jobs;

use App\Model\Accounting\AccountDetail;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\SettlementContract;
use App\Services\Sale\Firm\Settlement\FirmSettlementContractAccountingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RunSetlementContract implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $contract_code;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $contract_code = null)
    {
        $this->user = $user;
        $this->contract_code = $contract_code;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        DB::beginTransaction();
        try {
            $set = SettlementContract::query()->where('contract_code', $this->contract_code)->first();
            if ($set) {
                // xóa bản ghi chi tiết
                $set->employees()->delete();
                $set->departments()->delete();
                $set->firm_detail()->delete();

                $settlement_tabs = $set->settlement_tabs;
                foreach ($settlement_tabs as $tab) {
                    $tab->employees()->delete();
                    $tab->departments()->delete();
                    $tab->firm_detail()->delete();
                    $tab->delete();
                }

                // xóa hạch toán
                AccountDetail::query()->where('invoiceable_type', SettlementContract::class)->where('invoiceable_id', $set->id)->delete();
                FirmSettlementContractAccountingService::processAccounting($set, null, true);
            }
            DB::commit();
        } catch (Exception $e) {
            Log::info($e);
            DB::rollBack();
        }
    }
}
