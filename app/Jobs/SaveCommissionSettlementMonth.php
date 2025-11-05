<?php

namespace App\Jobs;

use App\Employee;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\BillCommissionSettlementMonth;
use App\Model\Accounting\Work;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SaveCommissionSettlementMonth implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $object;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($object)
    {
        $this->object = $object;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $works = Work::getByCode();
        $accounts = [];
        foreach ($this->object->employees as $employee) {
            foreach ($employee->contracts as $contract) {
                AccountDetail::createDataSaveDept($accounts, 35241, $contract->commission_month, AccountDetail::TYPE_DEPT, [3351], [
                    Employee::class => $employee->employee_id,
                    Work::class => $works['TNST'],
                    'contractable_id' => $contract->contractable_id,
                    'contractable_type' => $contract->contractable_type,
                    'billable_id' => $contract->exportable_id ?? '',
                    'billable_type' => $contract->exportable_type ?? ''
                ]);
                AccountDetail::createDataSaveDept($accounts, 3351, $contract->commission_month, AccountDetail::TYPE_HAS, [35241], [
                    Employee::class => $employee->employee_id,
                    Work::class => $works['TNST'],
                    'contractable_id' => $contract->contractable_id,
                    'contractable_type' => $contract->contractable_type,
                    'billable_id' => $contract->exportable_id ?? '',
                    'billable_type' => $contract->exportable_type ?? ''
                ]);
            }
        }
        AccountDetail::saveAccountDetail($accounts, $this->object->id, BillCommissionSettlementMonth::class, null, null, null, null, $this->object->date_accounting);
    }
}
