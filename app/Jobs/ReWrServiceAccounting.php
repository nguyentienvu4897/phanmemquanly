<?php

namespace App\Jobs;

use App\Contract;
use App\Helpers\NotificationHelper;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\AccountDetailRef;
use App\Model\Customers\WrAccountingService;
use App\Model\Customers\WrServiceContract;
use App\Model\Sale\ServiceAccounting;
use App\Model\Sale\ServiceContract;
use App\Services\Sale\ServiceAccountingService;
use App\Services\Sale\SupportAccountingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ReWrServiceAccounting implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $employee_ids;
    protected $code;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $code = null)
    {
        $this->user = $user;
        $this->code = $code;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $wr_accounting_service = WrAccountingService::query()
            ->where('code', $this->code)
            ->first();

        Log::channel('reRun')->info("Chạy lại hạch toán dịch vụ hddv: " . $wr_accounting_service->code);
        $this->reRunServiceAccounting($wr_accounting_service);

        Auth::login($this->user);
        NotificationHelper::sendNotify($this->user, "", "Đã chạy lại dữ liệu hạch toán dịch vụ thành công.");
    }

    /**
     * @param $service_accounting
     * @return void
     */
    public function reRunServiceAccounting($service_accounting)
    {
        $this->deleteAccountDetailOld($service_accounting);

        $this->reCalculate($service_accounting);
        /** @var WrAccountingService $service_accounting */
        list($status, $data) = $service_accounting->getDataCreateDept();
        if ($status) {
            // lưu chi tiết tài khoản
            list($status, $message) = AccountDetail::saveAccountDetail($data, $service_accounting->id, WrAccountingService::class, $service_accounting->wr_service_contract_id, WrServiceContract::class);
            if ($status) {
                Log::channel('reRun')->info("SUCCESS: " . route('WrAccountingService.show', $service_accounting->id));
            } else {
                Log::channel('reRun')->error("ERROR - $message");
            }
        } else {
            Log::channel('reRun')->error("ERROR - ", [$data]);
        }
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

    public function reCalculate ($service_accounting) {
        foreach ($service_accounting->services as $item) {
            $item->rebate_price = $item->amount_after_extra - $item->amount_after_discount;
            $item->save();
        }
        $total_service = $service_accounting->total_service;
        $total_service['rebate_price'] = $total_service['amount_after_extra'] - $total_service['amount_after_discount'];

        $service_accounting->total_service = $total_service;
        $service_accounting->save();
    }
}
