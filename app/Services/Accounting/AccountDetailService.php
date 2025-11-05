<?php

namespace App\Services\Accounting;

use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\DeclareDebtBeginning;
use App\Model\Customers\WrServiceContract;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductImport;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\HigherOrderBuilderProxy;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AccountDetailService
{
    /**
     * @param $number_account
     * @param $contractable_id
     * @param $contractable_type
     * @param null $product_export
     * @param null $borrow_sell
     * @return bool
     */
    public static function checkDebtIsOverByAccountNumber(
        $number_account,
        $contractable_id,
        $contractable_type,
        $product_export = null,
        $borrow_sell = null
    ) {

        // if ($product_export || $borrow_sell) {
        //     $select = [
        //         'invoiceable_id',
        //         'invoiceable_type',
        //         DB::raw("SUM(money_value_exchange) as total_payable"),
        //         DB::raw("(SELECT COALESCE(SUM(money_value_exchange), 0) FROM `account_details` a1 WHERE billable_id = account_details.invoiceable_id  AND billable_type=account_details.invoiceable_type AND type = 2 AND account_id = 22) as sum_has"),
        //         DB::raw("(SELECT COALESCE(SUM(money_value_exchange), 0) FROM `account_details` a2 WHERE billable_id = account_details.invoiceable_id  AND billable_type=account_details.invoiceable_type AND type = 1 AND account_id = 22) as sum_debt")
        //     ];
        //     if ($product_export) {
        //         $condition = [
        //             'account_id' => $account->id,
        //             'contractable_id' => $contractable_id,
        //             'contractable_type' => $contractable_type,
        //             'invoiceable_type' => ProductExport::class,
        //             'invoiceable_id' => $product_export->id
        //         ];
        //     } else {
        //         $condition = [
        //             'account_id' => $account->id,
        //             'contractable_id' => $contractable_id,
        //             'contractable_type' => $contractable_type,
        //             'invoiceable_type' => BorrowSell::class,
        //             'invoiceable_id' => $borrow_sell->id
        //         ];
        //     }
        // } else {
            $select = [
                DB::raw("SUM(CASE WHEN type = 1 THEN money_value_exchange ELSE 0 END) as sum_debt"),
                DB::raw("SUM(CASE WHEN type = 2 THEN money_value_exchange ELSE 0 END) as sum_has")
            ];
            $condition = [
                'contractable_id' => $contractable_id,
                'contractable_type' => $contractable_type
            ];
            $account = Account::query()->where('identify_number', $number_account)->first();
            $account_child = Account::query()->where('identify_number_parent', $number_account)->pluck('id')->toArray();
            $accounts_search = array_merge($account_child, [$account->id]);
        // }

        $query = AccountDetail::query()
            ->select($select)
            ->where($condition)
            ->whereIn('account_id', $accounts_search);

        $acc = $query->first();
        $total_debt = floatval(($acc->total_payable ?: 0) + $acc->sum_debt);

        if ($total_debt && $acc->sum_has >= $total_debt) {
            return true;
        }
        return false;
    }

    /**
     * @param $number_account
     * @param $contractable_id
     * @param $contractable_type
     * @param $product_export
     * @param $borrow_sell
     * @return HigherOrderBuilderProxy|mixed|null
     */
    public static function getLatestDateDebtDue(
        $number_account,
        $contractable_id,
        $contractable_type,
        $product_export = null,
        $borrow_sell = null
    ) {
        $account = Account::query()->where('identify_number', $number_account)->first();
        $condition = [
            'account_id' => $account->id,
            'contractable_id' => $contractable_id,
            'contractable_type' => $contractable_type
        ];
        $query =  AccountDetail::query()->where($condition);

        if ($product_export) {
            $query->where(function ($q) use ($product_export) {
                $q->orWhere(function ($q) use ($product_export) {
                    $q->where([
                        'invoiceable_id' => $product_export->id,
                        'invoiceable_type' => ProductExport::class
                    ]);
                })->orWhere(function ($q) use ($product_export) {
                    $q->where([
                        'billable_id' => $product_export->id,
                        'billable_type' => ProductExport::class
                    ]);
                });
            });
        } elseif ($borrow_sell) {
            $query->where(function ($q) use ($borrow_sell) {
                $q->orWhere(function ($q) use ($borrow_sell) {
                    $q->where([
                        'invoiceable_id' => $borrow_sell->id,
                        'invoiceable_type' => BorrowSell::class
                    ]);
                })->orWhere(function ($q) use ($borrow_sell) {
                    $q->where([
                        'billable_id' => $borrow_sell->id,
                        'billable_type' => BorrowSell::class
                    ]);
                });
            });
        }

        $rows = $query
            ->orderBy('invoiceable_date_accounting')
            ->get();
        $totalDebt = 0;
        $debtDays = [];
        foreach ($rows as $row) {
            if ($row->type == 1) {
                $totalDebt += $row->money_value_exchange;
            } else {
                if (in_array($row->invoiceable_type, [BillIncome::class, BillIncomeReport::class, BillAdjustDept::class, DeclareDebtBeginning::class, ProductImport::class])) {
                    $debtDays[] = [
                        'value' => $row->money_value_exchange,
                        'day' => $row->invoiceable_date_accounting
                    ];
                }
            }
        }

        // tính nợ hợp đồng thực tế: min (tổng nợ trên sổ kế toán, nợ trên hợp đồng)
        if ($contractable_type == FirmContract::class) {
            $contractable = FirmContract::query()->where('id', $contractable_id)->first();
            $annexes = $contractable->decrease_annexes;
        } else {
            $contractable = WrServiceContract::query()->where('id', $contractable_id)->first();
            $annexes = $contractable->annexes;
        }
        $total_after_vat = $contractable->total_after_vat;
        foreach ($contractable->addition_annexes as $addition_annex) {
            $total_after_vat += $addition_annex->total_after_vat;
        }
        foreach ($annexes as $annex) {
            $total_after_vat -= $annex->total_after_vat;
        }


        $totalDebt = min(floor($total_after_vat), $totalDebt);

        foreach ($debtDays as $debtDay) {
            $totalDebt -= floatval($debtDay['value']);
            if (round($totalDebt) <= 1) {
                return $debtDay['day'];
            }
        }
        return new Carbon();
    }

    /**
     * @param $corporationPermission
     * @param $companyPermission
     * @return array|bool[]|false
     */
    public static function getSelectionCanShow($corporationPermission, $companyPermission)
    {
        $user = Auth::user();
        if ($user->can($corporationPermission)) {
            return [
                'company' => true,
                'department' => true,
                'part' => true,
                'employee' => true
            ];
        } elseif ($user->can($companyPermission)) {
            return [
                'company' => false,
                'department' => true,
                'part' => true,
                'employee' => true
            ];
        } else {
            return false;
        }
    }
}
