<?php

namespace App\Console\Commands;

use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Work;
use App\Model\Sale\ContractWaitingMonthlyAccounting;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\SupportAccounting;
use App\Model\Sale\SupportAccountingDepartment;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateContractWaitingMonthlyAccounting extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:contract-waiting-monthly-accounting';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check các hợp đồng đủ điều kiện hạch toán hoa hồng tháng';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $this->handleContractOrder();
        $this->handleRuleContract();
    }

    /**
     * lấy các hợp đồng/đơn hàng đã hết công nợ ở tk 1311, chưa quyết toán hoặc ko có trong danh sách đợi quyết toán
     * @return void
     */
    public function handleContractOrder()
    {
        $works = Work::getByCode();
        $rows = AccountDetail::query()
            ->with('contractable.employee_create.info', 'contractable.customer')
            ->select([
                'contractable_id', 'contractable_type',
                DB::raw("SUM(CASE WHEN type = 1 THEN money_value_exchange ELSE 0 END) as sum_debt"),
                DB::raw("SUM(CASE WHEN type = 2 THEN money_value_exchange ELSE 0 END) as sum_has")
            ])
            ->where([
                'account_id' => 148,
                'work_id' => $works['TNST']
            ])
            ->where(function ($q) {
                $q->where('contract_type', '<>', 3)
                    ->orWhereIn('contractable_type', [ServiceContract::class, ProjectContract::class]);
            })
            ->whereRaw(DB::raw("(contractable_id, contractable_type) NOT IN (SELECT contractable_id, contractable_type FROM contract_waiting_monthly_accounting)"))
            ->groupBy('contractable_id', 'contractable_type')
            ->havingRaw('sum_has >= sum_debt AND sum_has > 0')
            ->get();

        foreach ($rows as $row) {
            $contractable = $row->contractable;
            $sp_department_main = SupportAccountingDepartment::query()
                ->where([
                    'contractable_id' => $contractable->id,
                    'contractable_type' => $row->contractable_type,
                    'is_main' => true
                ])
                ->first();
            $method_calculate_accounting = $sp_department_main ? $sp_department_main->month_type : 2;
            if ($method_calculate_accounting == 1 && $sp_department_main->department_root) {
                // todo: lấy theo hợp đồng
                $deposit_percent = $sp_department_main->department_root->company->deposit_percent;
            } else {
                $deposit_percent = 100;
            }

            $amount_commission_condition = $deposit_percent * $contractable->payed_cost / 100;
            $contract_waiting = new ContractWaitingMonthlyAccounting();
            $employee_create_info = $contractable->employee_create->info;
            $contract_waiting->fill([
                'contractable_id' => $contractable->id,
                'contractable_type' => $row->contractable_type,
                'contractable_code' => $contractable->code,
                'customer_id' => $contractable->customer_id,
                'customer_code' => $contractable->customer->code,
                'customer_name' => $contractable->customer_name,
                'employee_id' => $contractable->created_by,
                'employee_name' => $employee_create_info->fullname,
                'valid_date' => $contractable->valid_date ?: $contractable->approved_date,
                'method_calculate_accounting' => $method_calculate_accounting,
                'amount_commission_condition' => $amount_commission_condition,
                'company_id' => $employee_create_info->company_id,
                'department_id' => $employee_create_info->department_id,
                'part_id' => $employee_create_info->part_id
            ]);

            $contract_waiting->save();
            var_dump($contractable->code);
        }
    }

    /**
     * Check hợp đồng nguyên tắc
     * @return void
     */
    public function handleRuleContract()
    {
        $works = Work::getByCode();
        $row_rule_contracts = AccountDetail::query()
            ->with('contractable.employee_create.info', 'contractable.customer')
            ->select([
                'contractable_id', 'contractable_type', 'invoiceable_id', 'invoiceable_type',
                DB::raw("SUM(money_value_exchange) as total_has"),
                DB::raw("(SELECT COALESCE(SUM(money_value_exchange), 0) FROM `account_details` a1 WHERE billable_id = account_details.invoiceable_id  AND billable_type=account_details.invoiceable_type AND type = 2 AND account_id = 22) as sum_has"),
                DB::raw("(SELECT COALESCE(SUM(money_value_exchange), 0) FROM `account_details` a2 WHERE billable_id = account_details.invoiceable_id  AND billable_type=account_details.invoiceable_type AND type = 1 AND account_id = 22) as sum_debt")
            ])
            ->where([
                'account_id' => 148,
                'contract_type' => 3,
                'work_id' => $works['TNST']
            ])
            ->whereIn('invoiceable_type', [ProductExport::class, BorrowSell::class])
            ->whereRaw(DB::raw("(contractable_id, contractable_type, invoiceable_id) NOT IN (SELECT contractable_id, contractable_type, product_export_id FROM contract_waiting_monthly_accounting)"))
            ->groupBy('contractable_id', 'contractable_type', 'invoiceable_id', 'invoiceable_type')
            ->havingRaw('(total_has + sum_has) >= sum_debt AND (total_has + sum_has) > 0')
            ->get();

        foreach ($row_rule_contracts as $row) {
            $invoiceable = $row->invoiceable;
            $contractable = $row->contractable;

            $support_accounting = SupportAccounting::query()
                ->where([
                    'contractable_id' => $contractable->id,
                    'contractable_type' => $row->contractable_type,
                    'product_export_id' => $row->invoiceable_id,
                ])
                ->first();
            $method_calculate_accounting = $support_accounting && $support_accounting->department_main ? $support_accounting->department_main->month_type : 2;
            if ($method_calculate_accounting == 1 && $support_accounting->department_main->department_root) {
                $deposit_percent = $support_accounting->department_main->department_root->company->deposit_percent;
            } else {
                $deposit_percent = 100;
            }
            $amount_commission_condition = $deposit_percent * $invoiceable->sum_amount_after_extra_after_vat / 100;
            $contract_waiting = new ContractWaitingMonthlyAccounting();
            $employee_create_info = $contractable->employee_create->info;
            $contract_waiting->fill([
                'contractable_id' => $contractable->id,
                'contractable_type' => $row->contractable_type,
                'contractable_code' => $contractable->code,
                'customer_id' => $contractable->customer_id,
                'customer_code' => $contractable->customer->code,
                'customer_name' => $contractable->customer_name,
                'employee_id' => $contractable->created_by,
                'employee_name' => $employee_create_info->fullname,
                'valid_date' => $invoiceable->approved_time ?: $contractable->approved_date,
                'method_calculate_accounting' => $method_calculate_accounting,
                'amount_commission_condition' => $amount_commission_condition,
                'company_id' => $employee_create_info->company_id,
                'department_id' => $employee_create_info->department_id,
                'part_id' => $employee_create_info->part_id
            ]);
            if ($row->invoiceable_type == ProductExport::class) {
                $contract_waiting->product_export_id = $row->invoiceable_id;
                $contract_waiting->product_export_code = $invoiceable->code;
                $contract_waiting->product_export_request_id = $invoiceable->product_export_request_id;
                $contract_waiting->product_export_request_code = $invoiceable->product_export_request->code;
            } else {
                $contract_waiting->borrow_sell_id = $row->invoiceable_id;
                $contract_waiting->borrow_sell_code = $invoiceable->code;
                $contract_waiting->borrow_sell_request_id = $invoiceable->borrow_sell_request_id;
                $contract_waiting->borrow_sell_request_code = $invoiceable->parent->code;
            }

            $contract_waiting->save();
            var_dump($contractable->code . " - " .$invoiceable->code);
        }
    }
}
