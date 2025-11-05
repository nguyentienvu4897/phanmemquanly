<?php

use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\AccountDetailRef;
use App\Model\Customers\WrAccountingService;
use App\Model\Customers\WrAssignTask;
use Illuminate\Database\Seeder;

class ClearWrServiceAccounting extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $wr_accounting_service = WrAccountingService::query()->where('code', 'TPE.HTDV.2023000285')->first();
        $this->deleteAccountDetailOld($wr_accounting_service);

        // $wr_approve_result = $wr_accounting_service->wr_approve_result;
        // if ($wr_approve_result) {
        //     $wr_approve_result->status = WrAssignTask::KQ_CHO_HACH_TOAN;
        //     $wr_approve_result->save();
        // }

        $wr_accounting_service->delete();
    }

    /**
     * @param $service_accounting
     */
    public function deleteAccountDetailOld($service_accounting)
    {
        // delete bản ghi account_detail cũ
        $account_detail_olds = AccountDetail::query()->where('invoiceable_id', $service_accounting->id)
            ->where('invoiceable_type', WrAccountingService::class)->pluck('id')->toArray();

        AccountDetailRef::query()->whereIn('account_detail_id', $account_detail_olds)->delete();

        AccountDetail::query()->where('invoiceable_id', $service_accounting->id)
            ->where('invoiceable_type', WrAccountingService::class)->delete();
    }
}
