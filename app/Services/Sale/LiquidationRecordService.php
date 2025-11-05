<?php

namespace App\Services\Sale;

use App\Contract;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\DeclareDebtBeginning;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\Sale\ContractCost;
use App\Model\Sale\LiquidationRecord;
use App\Model\Sale\ServiceAccounting;
use App\Model\Sale\ServiceContract;
use App\Model\Warehouse\ProductExport;
use App\Services\Accounting\AccountDetailService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LiquidationRecordService
{
    /**
     * @param $contractable_id
     * @param $contractable_type
     * @return array
     */
    public static function canCreateLiquidationRecord($contractable_id, $contractable_type)
    {
        $record = LiquidationRecord::query()
            ->where(['contractable_id' => $contractable_id, 'contractable_type' => $contractable_type])
            ->first();
        if ($record) {
            return [false, "Hợp đồng đã có biên bản thanh lý"];
        }

        $select = [
            'id', 'customer_id', 'customer_name', 'identity_card_number', 'customer_address',
            'customer_mobile', 'note', 'code', 'payed_cost', 'created_by'

        ];
        if ($contractable_type === ServiceContract::class) {
            $contract = ServiceContract::query()
                ->select($select)
                ->with(['employee_create.info.department', 'products', 'items', 'costs'])
                ->where('id', $contractable_id)
                ->first();
            $products = $contract->products;
            $costs = $contract->costs;
        } else {
            $contract = Contract::query()
                ->select($select)
                ->with(['employee_create.info.department', 'final_products'])
                ->where('id', $contractable_id)
                ->first();
            $products = $contract->final_products;
            $costs = ContractCost::query()->where('parent_id', $contract->id)->get();
        }
        if ($contract->created_by != Auth::id()) {
            return [false, "Bạn không có quyền tạo biên bản thanh lý cho hợp đồng này."];
        }

        if ((floatval($contract->delivery_cost) || floatval($contract->delivery_cost_extra) || floatval($contract->delivery_cost_discount)) && !$contract->accounted_delivery_cost)
        {
            return [false, "Hợp đồng chưa hạch toán hết chi phí vận chuyển."];
        }

        $services_accounting = ServiceAccounting::query()
            ->where([
                'contractable_id' => $contractable_id,
                'contractable_type' => $contractable_type,
                'status' => 2
            ])
            ->with('items', 'costs')
            ->get();
        $service_accounting_cost_ids = [];
        $service_accounting_items_ids = [];
        foreach ($services_accounting as $service_accounting) {
            foreach ($service_accounting->costs as $c) {
                $service_accounting_cost_ids[] = $c->cost_id;
            }
            foreach ($service_accounting->items as $i) {
                $service_accounting_items_ids[] = $i->service_id;
            }
        }

        $isOK = true;
        foreach ($costs as $cost) {
            if (in_array($cost->cost_id, $service_accounting_cost_ids) || $cost->is_decrease) {

            } else {
                $isOK = false;
                break;
            }
        }
        if (!$isOK) return [false, "Hợp đồng chưa hạch toán hết dịch vụ sửa chữa, chi phí"];

        if ($contract->items) {
            foreach ($contract->items as $item) {
                if (!in_array($item->service_id, $service_accounting_items_ids) && floatval($item->qty)) {
                    $isOK = false;
                    break;
                }
            }
            if (!$isOK) return [false, "Hợp đồng chưa hạch toán hết gói dịch vụ bảo dưỡng - sửa chữa"];
        }

        foreach ($products as $p) {
            if ($p->qty > 0 && $p->qty != ($p->exported_qty + $p->returned_qty)) {
                $isOK = false;
                break;
            }
        }
        if (!$isOK) return [false, "Hợp đồng chưa hạch toán xuất hàng"];

        $is_over_debt = AccountDetailService::checkDebtIsOverByAccountNumber(1311, $contractable_id, $contractable_type);

        if ($is_over_debt)
        {
            return [true, $contract];
        }
        return [false, "Hợp đồng chưa thanh toán hết công nợ"];
    }

    /**
     * @param $contract
     * @param $contractable_type
     * @return mixed
     */
    public static function getDataForLiquidationRecord($contract, $contractable_type)
    {
        $result = $contract->toArray();
        $result['payed_cost'] = floatval($result['payed_cost']);
        $result['employee_name'] = $contract->employee_create->info->fullname;
        $result['department_name'] = $contract->employee_create->info->department->name ?? '';

        $account_id = 22; // tài khoản 1311

        /**
         * Tổng đã thực hiện = Tổng phát sinh nợ 1311 theo khách hàng, hợp đồng (Nhặt theo phiếu xuất hàng, Phiếu xuất bán hàng mượn, Phiếu hạch toán liên quan đến gói dịch vụ, dịch vụ sửa chữa, chi phí khác, công nợ đầu kỳ khách hàng hợp đồng, phiếu kế toán)
         *                  - Tổng phát sinh có 1311 theo khách hàng, hợp đồng (Nhặt theo phiếu xuất hàng, Phiếu xuất bán hàng mượn, Phiếu hạch toán liên quan đến gói dịch vụ, dịch vụ sửa chữa, chi phí khác)
         *                  - Tổng Phát sinh có 1311 (Nhặt theo phiếu nhập hàng bán trả lại, nhập hàng bán khi mượn trả lại)
         *                  + Tổng phát sinh nợ 1311 (Nhặt theo phiếu nhập hàng bán trả lại, nhập hàng bán khi mượn trả lại)
         */
        $rsl = AccountDetail::query()
            ->select([
                DB::raw("SUM(CASE WHEN type = 1 AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell', 'App\\\Model\\\Sale\\\ServiceAccounting', 'App\\\Model\\\Accounting\\\DeclareDebtBeginning',  'App\\\Model\\\IncomeExpenditure\\\BillAdjustDept') THEN money_value_exchange ELSE 0 END) as total_payable"),
                DB::raw("SUM(CASE WHEN type = 2 AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell', 'App\\\Model\\\Sale\\\ServiceAccounting') THEN money_value_exchange ELSE 0 END) as total_payable_has"),
                DB::raw("SUM(CASE WHEN type = 2 AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport') THEN money_value_exchange ELSE 0 END) as total_returned"),
                DB::raw("SUM(CASE WHEN type = 1 AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport') THEN money_value_exchange ELSE 0 END) as total_returned_debt"),
            ])
            ->where([
                'contractable_id' => $contract->id,
                'contractable_type' => $contractable_type,
                'account_id' => $account_id
            ])
            ->first();
        $result['total_amount_processed'] = $rsl->total_payable - $rsl->total_payable_has - $rsl->total_returned + $rsl->total_returned_debt;

        /**
         * total_amount_paid = Tổng phát sinh có 1311 theo khách hàng, hợp đồng trên các phiếu (Phiếu thu, Phiếu báo có, Phiếu kế toán, công nợ đầu kỳ khách hàng hợp đồng)
         *                   - Tổng Phát sinh nợ 1311(Nhặt theo Phiếu Chi, Uỷ nhiệm chi)
         */
        $result['total_amount_paid'] = AccountDetail::query()
            ->where([
                'contractable_id' => $contract->id,
                'contractable_type' => $contractable_type,
                'account_id' => $account_id,
                'type' => 2
            ])
            ->whereIn('invoiceable_type', [BillIncome::class, BillAdjustDept::class, DeclareDebtBeginning::class, BillIncomeReport::class])
            ->where('money_value_exchange', '>', 0)
            ->sum('money_value_exchange');

        $result['total_amount_paid'] -= AccountDetail::query()
            ->where([
                'contractable_id' => $contract->id,
                'contractable_type' => $contractable_type,
                'account_id' => $account_id,
                'type' => 1
            ])
            ->whereIn('invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class])
            ->where('money_value_exchange', '>', 0)
            ->sum('money_value_exchange');

        return $result;
    }
}
