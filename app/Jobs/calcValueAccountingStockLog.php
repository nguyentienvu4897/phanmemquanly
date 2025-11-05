<?php

namespace App\Jobs;

use App\Model\Warehouse\AccountingStockLog;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class calcValueAccountingStockLog implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 3000;
    protected $offset;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($offset = 0)
    {
        $this->offset = $offset;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {

            $account_stock_logs = AccountingStockLog::query()
            ->where('accounting_stock_id', '>=', 3688)
            ->orderBy('accounting_stock_id', 'asc')->skip($this->offset)->take(1000)->get();


            foreach ($account_stock_logs as $stock_log) {
                /** @var AccountingStockLog $stock_log  */
                $stock_log->value_before = $stock_log->calculateValue('before');
                $stock_log->value_after = $stock_log->calculateValue('after');
                $stock_log->save();
            }

            // Nếu vẫn còn dữ liệu, dispatch job tiếp theo
            if ($account_stock_logs->count() == 1000) {
                dispatch(new calcValueAccountingStockLog($this->offset + 1000));
            }

    }
}
