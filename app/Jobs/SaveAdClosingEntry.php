<?php

namespace App\Jobs;

use App\Contract;
use App\Employee;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\ClosingEntry;
use App\Model\Accounting\Work;
use App\Model\Customers\WrServiceContract;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ServiceContract;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SaveAdClosingEntry implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $closingEntry;

    public $timeout = 0;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($closingEntry)
    {
        $this->closingEntry = $closingEntry;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $this->saveAccountingDetail();
    }

    public function saveAccountingDetail()
    {

        $number_has = $this->closingEntry->has_invoice ? 33481 : 33483;
        $accounts = [];
        $account_has = [];
        foreach ($this->closingEntry->details as $detail) {
            $contracts = $this->commonQuery($detail->work_id);
            foreach($contracts as $contract) {
                $debt = $contract->amount;

                $type_account = $debt > 0 ? AccountDetail::TYPE_DEPT : AccountDetail::TYPE_HAS;
                AccountDetail::createDataSaveDept($accounts, 3351,
                    abs($debt), $type_account, [$number_has],
                    [
                        Work::class => $detail->work_id,
                        Employee::class => $contract->employee_id,
                        'contractable_id' => $contract->contractable_id,
                        'contractable_type' => $contract->contractable_type,
                        'contractable_code' => $contract->contractable_code,
                        'contract_type' => $contract->contract_type,
                        'employee_department_id' => $this->closingEntry->department_id
                    ]);
                $key_has = $contract->employee_id.'-'.$detail->work_id;
                if (isset($account_has[$key_has])) {
                    $account_has[$key_has]['debt'] += $debt;
                } else {
                    $account_has[$key_has] = [
                        'debt' => $debt,
                        'employee_id' => $contract->employee_id,
                        'work_id' => $detail->work_id
                    ];
                }
            }
        }
        foreach ($account_has as $account) {
            $type_account = $account['debt'] > 0 ? AccountDetail::TYPE_HAS : AccountDetail::TYPE_DEPT;
            AccountDetail::createDataSaveDept($accounts, $number_has, abs($account['debt']), $type_account, [3351], [Work::class => $account['work_id'], Employee::class => $account['employee_id'], 'employee_department_id' => $this->closingEntry->department_id]);
        }
        $this->save($accounts, $this->closingEntry->id, $this->closingEntry->code, ClosingEntry::class);
    }

    public function commonQuery($work_id)
    {
        $queryContracts = AccountDetail::query()
        ->select([
            'contractable_id',
            'contractable_type',
            'contractable_code',
            'employee_id',
            DB::raw('SUM(CASE WHEN type = 2 THEN money_value_exchange ELSE (0 - money_value_exchange) END) as amount'),
        ])
        ->where('work_id', $work_id)
        ->where('account_id', 117)
        ->whereNotNull('employee_id')
        ->whereNotNull('contractable_id')
        ->where('employee_department_id', $this->closingEntry->department_id)
        ->whereYear('invoiceable_date_accounting', $this->closingEntry->year)
        ->whereDate('invoiceable_date_accounting', '<=', $this->closingEntry->to_date)
        ->whereHasMorph('contractable', [FirmContract::class, WrServiceContract::class], function ($q) {
            if ($this->closingEntry->has_invoice == 1) {
                $q->where('has_invoice', $this->closingEntry->has_invoice);
            } else {
                $q->where('has_invoice', $this->closingEntry->has_invoice)->orWhereNull('has_invoice');
            }
        });
        return $queryContracts
            ->groupBy('contractable_id', 'contractable_type', 'employee_id')
            ->get();
    }

    public function save($accounts, $invoiceable_id, $invoiceable_code, $invoiceable_type,
                                $contractable_id = null,
                                $contractable_type = null,
                                $billable_id = null,
                                $billable_type = null,
                                $created_at = null) {
        $account_details = [];
        $info = $this->closingEntry->employee_create->info ?? null;
        foreach ($accounts as $account_detail) {
            $account = Account::query()->where('identify_number', $account_detail['number'])->first();
            $employee = Employee::query()->with(['info'])->find($account_detail['employee_id']);
            if (round($account_detail['value']) == 0) continue;
            $item = [
                'employee_id' => $account_detail['employee_id'] ?? null,
                'employee_company_id' => $employee->info->company_id ?? null,
                'employee_department_id' => $account_detail['employee_department_id'] ?? null,
                'company_id' => $info->company_id ?? null,
                'department_id' => $info->department_id ?? null,
                'contract_id' => $contractable_id ?: ($account_detail['contractable_id'] ?? null),
                'account_id' => $account->id,
                'identify_number' => $account->identify_number,
                'type' => $account_detail['type'],
                'money_value' => round($account_detail['value']),
                'money_value_exchange' => round($account_detail['value']),
                'currency_id' => 1,
                'exchange_rate' => 1,
                'invoiceable_date_accounting' => $this->closingEntry->date_accounting,
                'invoiceable_id' => $invoiceable_id,
                'invoiceable_code' => $invoiceable_code,
                'invoiceable_type' => $invoiceable_type,
                'contractable_id' => $contractable_id ?: ($account_detail['contractable_id'] ?? null),
                'contractable_type' => $contractable_type ?: ($account_detail['contractable_type'] ?? null),
                'contractable_code' => $account_detail['contractable_code'] ?? null,
                'contract_type' => $account_detail['contract_type'] ?? null,
                'billable_id' => $billable_id ?: (isset($account_detail['billable_id']) && $account_detail['billable_id'] ? $account_detail['billable_id'] : null),
                'billable_type' => $billable_type ?: ($account_detail['billable_type'] ?? null),
                'work_id' => $account_detail['work_id'] ?? null,
                'group' => 1 ?? null,
                'created_at' => $created_at ?? Carbon::now(),
                'updated_at' => $created_at ?? Carbon::now(),
            ];
            if ($item['money_value'] > 0) {
                array_push($account_details, $item);
            }
        }
        foreach (array_chunk($account_details, 1000) as $data) {
            $ids = DB::table('account_details')->insert($data);
            $lastId = AccountDetail::orderByDesc('id')->first()->id;

            $ids = range($lastId - count($data) + 1, $lastId);
            $account_refs = [];
            $account_details = AccountDetail::query()->whereIn('id', $ids)->select('id', 'account_id')->get();
            foreach ($account_details as $account_detail) {
                $ref_id = $account_detail->account_id == 117 ? 116 : 117;
                $item_ref = [
                    'account_detail_id' => $account_detail->id,
                    'account_ref_id' => $ref_id
                ];
                array_push($account_refs, $item_ref);
            }
            DB::table('account_detail_refs')->insert($account_refs);
        }


    }
}
