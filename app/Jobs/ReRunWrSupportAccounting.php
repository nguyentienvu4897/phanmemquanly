<?php

namespace App\Jobs;

use App\Contract;
use App\Helpers\NotificationHelper;
use App\Model\Accounting\AccountDetail;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrSupportAccounting\WrSupportAccounting;
use App\Model\Sale\RuleContract;
use App\Model\Sale\ServiceContract;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use App\Services\Sale\SupportAccountingService;
use App\Services\Sale\WarrantyRepairSupportAccountingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Auth;

class ReRunWrSupportAccounting implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $employee_ids;
    protected $contract_code;
    protected $product_export_code;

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

        if($this->contract_code) {
            $wr_contract = WrServiceContract::query()->where('code', $this->contract_code)->first();
            WarrantyRepairSupportAccountingService::reCalculate($wr_contract, $this->user);
        }

        NotificationHelper::sendNotify($this->user, "", "Đã chạy lại dữ liệu hỗ trợ hạch toán thành công.", $this->user->id);
    }



}
