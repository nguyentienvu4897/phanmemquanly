<?php

namespace App\Services\Sale;

use App\Model\Accounting\AccountDetail;
use App\Model\Sale\ContractWaitingMonthlyAccounting;
use App\Model\Sale\MonthlyCommissionAccountingRequestDetail;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ContractWaitingMonthlyAccountingService
{
    /**
     * @return array
     */
    public static function getSelectRaw($table_name)
    {
        return [
            "*",
            DB::raw(str_replace("{table_name}", $table_name, "
                (
                    IF(product_export_id IS NOT NULL, (
                        SELECT COALESCE(SUM(money_value_exchange), 0)
                        FROM `account_details`
                        WHERE contractable_id = {table_name}.contractable_id
                            AND contractable_type = {table_name}.contractable_type
                            AND (
                                (invoiceable_id = {table_name}.product_export_id AND
                                invoiceable_type = 'App\\\Model\\\Warehouse\\\ProductExport')
                                OR
                                (billable_id = {table_name}.product_export_id AND
                                billable_type = 'App\\\Model\\\Warehouse\\\ProductExport')
                            )
                            AND account_id = 22
                            AND type = 2
                        ),
                        IF(borrow_sell_id IS NOT NULL, (
                            SELECT COALESCE(SUM(money_value_exchange), 0)
                            FROM `account_details`
                            WHERE contractable_id = {table_name}.contractable_id
                                AND contractable_type = {table_name}.contractable_type
                                AND (
                                    (invoiceable_id = {table_name}.borrow_sell_id AND
                                    invoiceable_type = 'App\\\Model\\\Warehouse\\\BorrowSell')
                                    OR
                                    (billable_id = {table_name}.borrow_sell_id AND
                                    billable_type = 'App\\\Model\\\Warehouse\\\BorrowSell')
                                )
                                AND account_id = 22
                                AND type = 2
                            ),
                            (
                                SELECT COALESCE(SUM(money_value_exchange), 0)
                                FROM `account_details`
                                WHERE contractable_id = {table_name}.contractable_id
                                    AND contractable_type = {table_name}.contractable_type
                                    AND account_id = 22
                                    AND type = 2
                            )
                        )
                    )
               ) as amount_paid
            ")),
            DB::raw(str_replace("{table_name}", $table_name, "
                (
                    IF(product_export_id IS NOT NULL, (
                        SELECT COALESCE(SUM(money_value_exchange), 0)
                        FROM `account_details`
                        WHERE contractable_id = {table_name}.contractable_id
                            AND contractable_type = {table_name}.contractable_type
                            AND (
                                (invoiceable_id = {table_name}.product_export_id AND
                                invoiceable_type = 'App\\\Model\\\Warehouse\\\ProductExport')
                                OR
                                (billable_id = {table_name}.product_export_id AND
                                billable_type = 'App\\\Model\\\Warehouse\\\ProductExport')
                            )
                            AND account_id = 148
                            AND work_id = 4
                            AND type = 2
                        ),
                        IF(borrow_sell_id IS NOT NULL, (
                            SELECT COALESCE(SUM(money_value_exchange), 0)
                            FROM `account_details`
                            WHERE contractable_id = {table_name}.contractable_id
                                AND contractable_type = {table_name}.contractable_type
                                AND (
                                    (invoiceable_id = {table_name}.borrow_sell_id AND
                                    invoiceable_type = 'App\\\Model\\\Warehouse\\\BorrowSell')
                                    OR
                                    (billable_id = {table_name}.borrow_sell_id AND
                                    billable_type = 'App\\\Model\\\Warehouse\\\BorrowSell')
                                )
                                AND account_id = 148
                                AND work_id = 4
                                AND type = 2
                            ),
                            (
                                SELECT COALESCE(SUM(money_value_exchange), 0)
                                FROM `account_details`
                                WHERE contractable_id = {table_name}.contractable_id
                                    AND contractable_type = {table_name}.contractable_type
                                    AND account_id = 148
                                    AND work_id = 4
                                    AND type = 2
                            )
                        )
                    )
               ) as sum_has_3524
            ")),
            DB::raw(str_replace("{table_name}", $table_name, "
                (
                    IF(product_export_id IS NOT NULL, (
                        SELECT COALESCE(SUM(money_value_exchange), 0)
                        FROM `account_details`
                        WHERE contractable_id = {table_name}.contractable_id
                            AND contractable_type = {table_name}.contractable_type
                            AND (
                                (invoiceable_id = {table_name}.product_export_id AND
                                invoiceable_type = 'App\\\Model\\\Warehouse\\\ProductExport')
                                OR
                                (billable_id = {table_name}.product_export_id AND
                                billable_type = 'App\\\Model\\\Warehouse\\\ProductExport')
                            )
                            AND account_id = 148
                            AND work_id = 4
                            AND type = 1
                        ),
                        IF(borrow_sell_id IS NOT NULL, (
                            SELECT COALESCE(SUM(money_value_exchange), 0)
                            FROM `account_details`
                            WHERE contractable_id = {table_name}.contractable_id
                                AND contractable_type = {table_name}.contractable_type
                                AND (
                                    (invoiceable_id = {table_name}.borrow_sell_id AND
                                    invoiceable_type = 'App\\\Model\\\Warehouse\\\BorrowSell')
                                    OR
                                    (billable_id = {table_name}.borrow_sell_id AND
                                    billable_type = 'App\\\Model\\\Warehouse\\\BorrowSell')
                                )
                                AND account_id = 148
                                AND work_id = 4
                                AND type = 1
                            ),
                            (
                                SELECT COALESCE(SUM(money_value_exchange), 0)
                                FROM `account_details`
                                WHERE contractable_id = {table_name}.contractable_id
                                    AND contractable_type = {table_name}.contractable_type
                                    AND account_id = 148
                                    AND work_id = 4
                                    AND type = 1
                            )
                        )
                    )
               ) as sum_debt_3524
            "))
        ];
    }

    /**x
     * @param $ids
     * @param $check_can_request
     * @param $parent_id
     * @return Builder[]|Collection|\Illuminate\Database\Query\Builder[]|\Illuminate\Support\Collection
     */
    public static function getListByCurrentEmployee($ids = [], $check_can_request = false, $parent_id = null)
    {
        $employee_id = Auth::id();
        $q = ContractWaitingMonthlyAccounting::query()
            ->select(self::getSelectRaw("contract_waiting_monthly_accounting"))
            ->where('employee_id', $employee_id)
            ->whereNotIn('id', function ($query) {
                $query->select('request_id')->from('monthly_commission_accounting_request_details');
            });

        if ($ids) {
            $q->whereIn('id', $ids);
        }

        $rows = $q->havingRaw(DB::raw("ROUND(sum_has_3524 - sum_debt_3524) > 0 AND amount_paid >= amount_commission_condition"))
            ->orderBy('valid_date', 'DESC')
            ->get();

        foreach ($rows as $row) {
            if ($check_can_request) {
                // nếu hợp đồng đang ở trong 1 phiếu yêu cầu khác mà chưa được duyệt thì ko được phép tạo yc mới
                $condition = [
                    'contractable_id' => $row->contractable_id,
                    'contractable_type' => $row->contractable_type,
                    'monthly_commission_balance' => 0
                ];
                if ($row->product_export_request_id) {
                    $condition['product_export_request_id'] = $row->product_export_request_id;
                }
                $q = MonthlyCommissionAccountingRequestDetail::query()
                    ->where($condition);
                if ($parent_id) {
                    $q->where('parent_id', '<>', $parent_id);
                }
                $row->can_request = !$q->first();
            } else {
                $row->can_request = true;
            }
            $row->checked = true;

            $row->employees = self::getContractEmployeeDebt3524($row->contractable_type, $row->contractable_id, $row->product_export_id, $row->borrow_sell_id);
        }

        return $rows;
    }

    /**
     * @param $contractable_type
     * @param $contractble_id
     * @param null $product_export_id
     * @param null $borrow_sell_id
     * @return array
     */
    public static function getContractEmployeeDebt3524($contractable_type, $contractble_id, $product_export_id = null, $borrow_sell_id = null)
    {
        $query = AccountDetail::query()
            ->selectRaw("employee_id, type, COALESCE(SUM(money_value_exchange), 0) as debt")
            ->with('employee.info')
            ->where([
                'contractable_type' => $contractable_type,
                'contractable_id' => $contractble_id,
                'account_id' => 148,
                'work_id' => 4
            ]);

        if ($product_export_id) {
            $query->where(function($q) use ($product_export_id) {
                $q->where(function($q_) use ($product_export_id) {
                    $q_->where('invoiceable_id', $product_export_id)
                        ->where('invoiceable_type', ProductExport::class);
                })->orWhere(function($q_) use ($product_export_id) {
                    $q_->where('billable_id', $product_export_id)
                        ->where('billable_type', ProductExport::class);
                });
            });
        } elseif ($borrow_sell_id) {
            $query->where(function($q) use ($borrow_sell_id) {
                $q->where(function ($q_) use ($borrow_sell_id) {
                    $q_->where('invoiceable_id', $borrow_sell_id)
                        ->where('invoiceable_type', BorrowSell::class);
                })->orWhere(function ($q_) use ($borrow_sell_id) {
                    $q_->where('billable_id', $borrow_sell_id)
                        ->where('billable_type', BorrowSell::class);
                });
            });
        }

        $details = $query->groupBy('employee_id', 'type')
            ->get()
            ->toArray();
        $employees = [];
        foreach ($details as $detail) {
            if (!isset($employees[$detail['employee_id']])) {
                $employees[$detail['employee_id']] = [
                    'id' => $detail['employee_id'],
                    'code' => $detail['employee']['info']['code'] ?? '',
                    'fullname' => $detail['employee']['info']['fullname'] ?? '',
                    'debt' => 0
                ];
            }

            if ($detail['type'] == 1) {
                $employees[$detail['employee_id']]['debt'] -= floatval($detail['debt']);
            } else {
                $employees[$detail['employee_id']]['debt'] += floatval($detail['debt']);
            }
        }
        return array_values($employees);
    }
}
