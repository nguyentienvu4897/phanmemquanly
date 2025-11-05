<?php

namespace App\Jobs;

use App\Contract;
use App\Helpers\NotificationHelper;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\AccountDetailRef;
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

class ReServiceAccounting implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $employee_ids;
    protected $contract_code;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $employee_ids, $contract_code = null)
    {
        $this->user = $user;
        $this->employee_ids = $employee_ids;
        $this->contract_code = $contract_code;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $rows = ServiceAccounting::query()
            ->with(['contractable', 'service_accounting_request'])
            ->whereDate('approved_at', '>=', '2022-01-01')
            ->whereHasMorph('contractable', [Contract::class, ServiceContract::class], function ($sql) {
                $sql->whereIn('created_by', $this->employee_ids);
                if ($this->contract_code) {
                    $sql->where('code', $this->contract_code);
                }
            })
            ->get();

        foreach ($rows as $service_accounting) {
            Auth::loginUsingId($service_accounting->service_accounting_request->created_by);
            Log::channel('reRun')->info("Chạy lại hạch toán dịch vụ: " . $service_accounting->code);
            $this->reRunServiceAccounting($service_accounting);
        }

        Auth::login($this->user);
        NotificationHelper::sendNotify($this->user, "", "Đã chạy lại dữ liệu hạch toán dịch vụ thành công.");
    }

    /**
     * @param $service_accounting
     * @return void
     */
    public function reRunServiceAccounting($service_accounting)
    {
        list($status, $data) = ServiceAccountingService::getDataCreateDept($service_accounting);
        if ($status) {
            if (empty($data)) {
                SupportAccountingService::reCalculate($service_accounting->contractable, $service_accounting->contractable_type);
                $service_accounting->refresh();
                $this->reRunServiceAccounting($service_accounting);
            } else {
                $this->deleteAccountDetailOld($service_accounting);
                // lưu chi tiết tài khoản
                list($status, $message) = AccountDetail::saveAccountDetail(
                    $data, $service_accounting->id, ServiceAccounting::class, $service_accounting->contractable_id, $service_accounting->contractable_type);
                if ($status) {
                    Log::channel('reRun')->info("SUCCESS: " . route('serviceAccounting.show', $service_accounting->id));
                } else {
                    Log::channel('reRun')->error("ERROR - $message");
                }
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
            ->where('invoiceable_type', ServiceAccounting::class)->pluck('id')->toArray();

        AccountDetailRef::query()->whereIn('account_detail_id', $account_detail_olds)->delete();

        AccountDetail::query()->where('invoiceable_id', $service_accounting->id)
            ->where('invoiceable_type', ServiceAccounting::class)->delete();
    }
}
