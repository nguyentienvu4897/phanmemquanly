<?php

namespace App\Services\Sale;

use App\Contract;
use App\Model\Accounting\AccountDetail;
use App\Model\Customers\HandoverAcceptanceRecord;
use App\Model\Customers\WrServiceContract;
use App\Model\Sale\ContractWaitingSettlement;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ServiceAccounting;
use App\Model\Sale\ServiceContract;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use App\Services\Sale\Firm\Contract\FirmContractService;
use App\Services\Sale\WarrantyRepair\Settlement\WrSettlementContractService;
use Illuminate\Support\Facades\DB;

class UpdateContractWaitingSettlementService
{
    // /**
    //  * lấy các hợp đồng/đơn hàng đã hết công nợ ở tk 1311, chưa quyết toán hoặc ko có trong danh sách đợi quyết toán
    //  * @return void
    //  */
    // public static function handleContractOrder()
    // {
    //     // xóa trước khi thêm mới vào danh sách
    //     ContractWaitingSettlement::query()->where('employee_id', auth()->id())->forceDelete();

    //     $rows = AccountDetail::query()
    //         ->with('contractable.employee_create.info', 'contractable.final_products', 'contractable.costs',
    //             'contractable.customer')
    //         ->select([
    //             'contractable_id',
    //             'contractable_type',
    //             DB::raw("SUM(CASE WHEN type = 1 THEN money_value_exchange ELSE 0 END) as sum_debt"),
    //             DB::raw("SUM(CASE WHEN type = 2 THEN money_value_exchange ELSE 0 END) as sum_has")
    //         ])
    //         ->where('account_id', 22)
    //         ->where(function ($q) {
    //             $q->whereNotIn('contract_type', [3, 7])
    //                 ->orWhereIn('contractable_type', [ServiceContract::class]);
    //         })
    //         ->whereHasMorph('contractable', [Contract::class, ServiceContract::class],
    //             function ($q) {
    //                 $q->where('created_by', auth()->id());
    //             })
    //         ->whereRaw(DB::raw('(contractable_id, contractable_type) NOT IN (SELECT contractable_id, contractable_type FROM settlement_contracts WHERE created_by = '.auth()->id().')'))
    //         ->groupBy('contractable_id', 'contractable_type')
    //         ->havingRaw('sum_has >= sum_debt AND sum_debt > 0')
    //         ->get();

    //     foreach ($rows as $row) {
    //         $contractable = $row->contractable;
    //         $isOK = true;

    //         if (floatval($contractable->delivery_after_annex_discount) && !$contractable->accounted_delivery_cost) {
    //             $isOK = false;
    //         } elseif ((floatval($contractable->delivery_cost) || floatval($contractable->delivery_cost_extra) || floatval($contractable->delivery_cost_discount)) && $contractable->delivery_after_annex_discount === null && !$contractable->accounted_delivery_cost) {
    //             $isOK = false;
    //         }
    //         if (!$isOK) {
    //             continue;
    //         }

    //         foreach ($contractable->final_products as $p) {
    //             // * 100 và làm tròn để tránh trường hợp + lẻ
    //             if (round($p->qty * 100) > 0 && round($p->qty * 100) > round($p->exported_qty * 100 + $p->returned_qty * 100)) {
    //                 $isOK = false;
    //                 break;
    //             }
    //         }
    //         if (!$isOK) {
    //             continue;
    //         }

    //         $services_accounting = ServiceAccounting::query()
    //             ->where([
    //                 'contractable_id' => $row->contractable_id,
    //                 'contractable_type' => $row->contractable_type,
    //                 'status' => 2
    //             ])
    //             ->with('items', 'costs')
    //             ->get();
    //         $service_accounting_cost_ids = [];
    //         $service_accounting_items_ids = [];
    //         foreach ($services_accounting as $service_accounting) {
    //             foreach ($service_accounting->costs as $c) {
    //                 $service_accounting_cost_ids[] = $c->cost_id;
    //             }
    //             foreach ($service_accounting->items as $i) {
    //                 $service_accounting_items_ids[] = $i->service_id;
    //             }
    //         }

    //         // hạch toán hết chi phí
    //         foreach ($contractable->costs as $cost) {
    //             if (in_array($cost->cost_id, $service_accounting_cost_ids) || $cost->is_decrease) {

    //             } else {
    //                 $isOK = false;
    //                 break;
    //             }
    //         }
    //         if (!$isOK) {
    //             continue;
    //         }

    //         if ($contractable->items) {
    //             foreach ($contractable->items as $item) {
    //                 if (!in_array($item->service_id, $service_accounting_items_ids) && floatval($item->qty)) {
    //                     $isOK = false;
    //                     break;
    //                 }
    //             }
    //             if (!$isOK) {
    //                 continue;
    //             }
    //         }

    //         $contract_waiting = new ContractWaitingSettlement();
    //         $employee_create_info = $contractable->employee_create->info;
    //         if ($row->contractable_type == ServiceContract::class) {
    //             $valid_date = $contractable->approved_date ?: $contractable->created_at;
    //         } else {
    //             $valid_date = $contractable->valid_date ?: $contractable->approved_date;
    //         }
    //         $contract_waiting->fill([
    //             'contractable_id' => $contractable->id,
    //             'contractable_type' => $row->contractable_type,
    //             'contractable_code' => $contractable->code,
    //             'customer_id' => $contractable->customer_id,
    //             'customer_code' => $contractable->customer->code,
    //             'customer_name' => $contractable->customer_name,
    //             'employee_id' => $contractable->created_by,
    //             'employee_name' => $employee_create_info->fullname,
    //             'valid_date' => $valid_date,
    //             'company_id' => $employee_create_info->company_id,
    //             'department_id' => $employee_create_info->department_id,
    //             'part_id' => $employee_create_info->part_id
    //         ]);

    //         $contract_waiting->save();
    //     }
    // }

    // /**
    //  * Check hợp đồng nguyên tắc với pxh
    //  * @return void
    //  */
    // public static function handleRuleContract()
    // {
    //     $row_rule_contracts = AccountDetail::query()
    //         ->with('contractable.employee_create.info', 'contractable.customer')
    //         ->select([
    //             'contractable_id',
    //             'contractable_type',
    //             'invoiceable_id',
    //             'invoiceable_type',
    //             DB::raw("SUM(money_value_exchange) as total_payable"),
    //             DB::raw("(SELECT COALESCE(SUM(money_value_exchange), 0) FROM `account_details` a1 WHERE billable_id = account_details.invoiceable_id  AND billable_type=account_details.invoiceable_type AND type = 2 AND account_id = 22) as sum_has"),
    //             DB::raw("(SELECT COALESCE(SUM(money_value_exchange), 0) FROM `account_details` a2 WHERE billable_id = account_details.invoiceable_id  AND billable_type=account_details.invoiceable_type AND type = 1 AND account_id = 22) as sum_debt")
    //         ])
    //         ->where([
    //             'account_id' => 22,
    //             'contract_type' => 3,
    //             'invoiceable_type' => ProductExport::class
    //         ])
    //         ->whereHasMorph('contractable', [Contract::class],
    //             function ($q) {
    //                 $q->where('created_by', auth()->id());
    //             })
    //         ->whereRaw(DB::raw('
    //         (contractable_id, contractable_type, invoiceable_id) NOT IN (
    //             SELECT contractable_id, contractable_type, product_export_id FROM settlement_contracts WHERE product_export_id is not NULL AND created_by = '.auth()->id().'
    //         )'))
    //         ->groupBy('contractable_id', 'contractable_type', 'invoiceable_id', 'invoiceable_type')
    //         ->havingRaw('sum_has >= (total_payable + sum_debt)')
    //         ->get();

    //     foreach ($row_rule_contracts as $row) {
    //         $contractable = $row->contractable;
    //         $invoiceable = $row->invoiceable;
    //         $contract_waiting = new ContractWaitingSettlement();
    //         $employee_create_info = $contractable->employee_create->info;
    //         $contract_waiting->fill([
    //             'contractable_id' => $contractable->id,
    //             'contractable_type' => $row->contractable_type,
    //             'contractable_code' => $contractable->code,
    //             'customer_id' => $contractable->customer_id,
    //             'customer_code' => $contractable->customer->code,
    //             'customer_name' => $contractable->customer_name,
    //             'employee_id' => $contractable->created_by,
    //             'employee_name' => $employee_create_info->fullname,
    //             'valid_date' => $invoiceable->approved_time ?: $contractable->approved_date,
    //             'company_id' => $employee_create_info->company_id,
    //             'department_id' => $employee_create_info->department_id,
    //             'part_id' => $employee_create_info->part_id
    //         ]);
    //         $contract_waiting->product_export_id = $row->invoiceable_id;
    //         $contract_waiting->product_export_code = $invoiceable->code;
    //         $contract_waiting->product_export_request_id = $invoiceable->product_export_request_id;
    //         $contract_waiting->product_export_request_code = $invoiceable->product_export_request->code;

    //         $contract_waiting->save();
    //     }
    // }

    // /**
    //  * Check hợp đồng nguyên tắc với pxbhm
    //  * @return void
    //  */
    // public static function handleRuleContractWithBorrowSell()
    // {
    //     $row_rule_contracts = AccountDetail::query()
    //         ->with('contractable.employee_create.info', 'contractable.customer')
    //         ->select([
    //             'contractable_id',
    //             'contractable_type',
    //             'invoiceable_id',
    //             'invoiceable_type',
    //             DB::raw("SUM(money_value_exchange) as total_payable"),
    //             DB::raw("(SELECT COALESCE(SUM(money_value_exchange), 0) FROM `account_details` a1 WHERE billable_id = account_details.invoiceable_id  AND billable_type=account_details.invoiceable_type AND type = 2 AND account_id = 22) as sum_has"),
    //             DB::raw("(SELECT COALESCE(SUM(money_value_exchange), 0) FROM `account_details` a2 WHERE billable_id = account_details.invoiceable_id  AND billable_type=account_details.invoiceable_type AND type = 1 AND account_id = 22) as sum_debt")
    //         ])
    //         ->where([
    //             'account_id' => 22,
    //             'contract_type' => 3,
    //             'invoiceable_type' => BorrowSell::class
    //         ])
    //         ->whereHasMorph('contractable', [Contract::class],
    //             function ($q) {
    //                 $q->where('created_by', auth()->id());
    //             })
    //         ->whereRaw(DB::raw('
    //         (contractable_id, contractable_type, invoiceable_id) NOT IN (
    //             SELECT contractable_id, contractable_type, borrow_sell_id FROM settlement_contracts WHERE borrow_sell_id is not NULL AND created_by = '.auth()->id().'
    //         )'))
    //         ->groupBy('contractable_id', 'contractable_type', 'invoiceable_id', 'invoiceable_type')
    //         ->havingRaw('sum_has >= (total_payable + sum_debt)')
    //         ->get();

    //     foreach ($row_rule_contracts as $row) {
    //         $contractable = $row->contractable;
    //         $invoiceable = $row->invoiceable;
    //         $contract_waiting = new ContractWaitingSettlement();
    //         $employee_create_info = $contractable->employee_create->info;
    //         $contract_waiting->fill([
    //             'contractable_id' => $contractable->id,
    //             'contractable_type' => $row->contractable_type,
    //             'contractable_code' => $contractable->code,
    //             'customer_id' => $contractable->customer_id,
    //             'customer_code' => $contractable->customer->code,
    //             'customer_name' => $contractable->customer_name,
    //             'employee_id' => $contractable->created_by,
    //             'employee_name' => $employee_create_info->fullname,
    //             'valid_date' => $invoiceable->approved_time ?: $contractable->approved_date,
    //             'company_id' => $employee_create_info->company_id,
    //             'department_id' => $employee_create_info->department_id,
    //             'part_id' => $employee_create_info->part_id
    //         ]);
    //         $contract_waiting->borrow_sell_id = $row->invoiceable_id;
    //         $contract_waiting->borrow_sell_code = $invoiceable->code;
    //         $contract_waiting->borrow_sell_request_id = $invoiceable->borrow_sell_request_id;
    //         $contract_waiting->borrow_sell_request_code = $invoiceable->parent->code;

    //         $contract_waiting->save();
    //     }
    // }

    /**
     * lấy các hợp đồng/đơn hàng đã hết công nợ ở tk 1311, chưa quyết toán hoặc ko có trong danh sách đợi quyết toán
     * @return void
     */
    public static function handleFirmContract()
    {
        $rows = AccountDetail::query()->from('account_details as ac')
            ->with('contractable.employee_create.info', 'contractable.final_products', 'contractable.costs',
                'contractable.customer')
            ->select([
                'ac.contractable_id',
                'ac.contractable_type',
                DB::raw("SUM(CASE WHEN ac.type = 1 THEN ac.money_value_exchange ELSE 0 END) as sum_debt"),
                DB::raw("SUM(CASE WHEN ac.type = 2 THEN ac.money_value_exchange ELSE 0 END) as sum_has")
            ])
            ->where('ac.account_id', 22)
            ->leftJoin('firm_contracts as firm', function ($q) {
                $q->on('firm.id', '=', 'ac.contractable_id')->where('ac.contractable_type', FirmContract::class);
            })
            ->where('ac.contractable_type', FirmContract::class)
            ->where('firm.created_by', auth()->id())
            ->whereRaw(DB::raw('(ac.contractable_id, ac.contractable_type) NOT IN (SELECT contractable_id, contractable_type FROM settlement_contracts WHERE created_by = '.auth()->id().')'))
            ->groupBy('ac.contractable_id', 'ac.contractable_type')
            ->havingRaw('sum_has >= sum_debt AND sum_debt > 0')
            ->get();
        $data = [];
        foreach ($rows as $row) {
            $contractable = $row->contractable;
            if ($contractable->need_install) {
                $record = HandoverAcceptanceRecord::query()
                    ->where([
                        'contractable_id' => $contractable->id,
                        'contractable_type' => FirmContract::class
                    ])
                    ->first();
                if (!$record) {
                    continue;
                }
            }


            list ($status, $message) = FirmContractService::isExportedAndAccounted($contractable);
            if (!$status) continue;

            list ($status, $message) = FirmContractService::isApprovedAllAnnex($contractable);
            if (!$status) continue;
            $employee_create_info = $contractable->employee_create->info;
            array_push($data, [
                'contractable_id' => $contractable->id,
                'contractable_type' => $row->contractable_type,
                'contractable_code' => $contractable->code,
                'customer_id' => $contractable->customer_id,
                'customer_code' => $contractable->customer->code,
                'customer_name' => $contractable->customer_name,
                'employee_id' => $contractable->created_by,
                'employee_name' => $employee_create_info->fullname,
                'valid_date' => $contractable->approved_time,
                'company_id' => $employee_create_info->company_id,
                'department_id' => $employee_create_info->department_id,
                'part_id' => $employee_create_info->part_id
            ]);
        }
        DB::table('contract_waiting_settlements')->insert($data);
    }

    public static function handleWrServiceContract ()
    {
        $rows = AccountDetail::query()->from('account_details as ac')
            ->with('contractable.employee_create.info', 'contractable.costs',
                'contractable.customer')
            ->select([
                'ac.contractable_id',
                'ac.contractable_type',
                DB::raw("SUM(CASE WHEN ac.type = 1 THEN ac.money_value_exchange ELSE 0 END) as sum_debt"),
                DB::raw("SUM(CASE WHEN ac.type = 2 THEN ac.money_value_exchange ELSE 0 END) as sum_has")
            ])
            ->where('ac.account_id', 22)
            ->leftJoin('wr_service_contracts as wr', function ($q) {
                $q->on('wr.id', '=', 'ac.contractable_id')->where('ac.contractable_type', WrServiceContract::class);
            })
            ->where('ac.contractable_type', WrServiceContract::class)
            ->where('wr.created_by', auth()->id())
            ->whereRaw(DB::raw('(ac.contractable_id, ac.contractable_type) NOT IN (SELECT contractable_id, contractable_type FROM settlement_contracts WHERE created_by = '.auth()->id().')'))
            ->groupBy('ac.contractable_id', 'ac.contractable_type')
            ->havingRaw('sum_has >= sum_debt AND sum_debt > 0')
            ->get();
        $data = [];
        foreach ($rows as $row) {
            $contractable = $row->contractable;
            list ($status, $message) = WrSettlementContractService::isCompletedAllAssignTask($contractable);
            if (!$status) continue;

            list ($status, $message) = WrSettlementContractService::isExportedAndAccounted($contractable);
            if (!$status) continue;

            list ($status, $message) = WrSettlementContractService::isApprovedAllAnnex($contractable);
            if (!$status) continue;

            $employee_create_info = $contractable->employee_create->info;
            array_push($data, [
                'contractable_id' => $contractable->id,
                'contractable_type' => $row->contractable_type,
                'contractable_code' => $contractable->code,
                'customer_id' => $contractable->customer_id,
                'customer_code' => $contractable->customer->code,
                'customer_name' => $contractable->customer_name,
                'employee_id' => $contractable->created_by,
                'employee_name' => $employee_create_info->fullname,
                'valid_date' => $contractable->approved_time,
                'company_id' => $employee_create_info->company_id,
                'department_id' => $employee_create_info->department_id,
                'part_id' => $employee_create_info->part_id
            ]);

        }
        DB::table('contract_waiting_settlements')->insert($data);
    }
}
