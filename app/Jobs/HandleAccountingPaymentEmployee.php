<?php

namespace App\Jobs;

use App\Model\IncomeExpenditure\BillPayment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class HandleAccountingPaymentEmployee implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $bill_payment;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($bill_payment)
    {
        $this->bill_payment = $bill_payment;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        BillPayment::saveAccountsDetailEmployee($this->bill_payment);
    }
}
