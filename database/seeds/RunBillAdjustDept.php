<?php

use App\Model\Accounting\AccountDetail;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillAdjustDeptDetail;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RunBillAdjustDept extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::beginTransaction();
        try {
            $bills = BillAdjustDept::query()->where('created_at', '<=', '2021-12-13 23:59:59')->get();
            $array_execute = [];
            foreach ($bills as $bill) {
                array_push($array_execute, $bill->id);
                $ad_debt = AccountDetail::query()->where('invoiceable_id', $bill->id)
                    ->where('invoiceable_type', BillAdjustDept::class)->where('type', AccountDetail::TYPE_DEPT)->first();
                if ($ad_debt) {
                    $record_first = BillAdjustDeptDetail::query()->where('bill_adjust_dept_id', $bill->id)->first();
                    $record_first->money_value_dept = $ad_debt->money_value;
                    $record_first->money_value_dept_exchange = $ad_debt->money_value_exchange;
                    $record_first->money_value_has = null;
                    $record_first->money_value_has_exchange = null;
                    $record_first->save();
                }

                $ad_has = AccountDetail::query()->where('invoiceable_id', $bill->id)
                    ->where('invoiceable_type', BillAdjustDept::class)->where('type', AccountDetail::TYPE_HAS)->first();
                if ($ad_has) {
                    $record_last = BillAdjustDeptDetail::query()->where('bill_adjust_dept_id', $bill->id)->skip(1)->limit(1)->first();
                    $record_last->money_value_dept = null;
                    $record_last->money_value_dept_exchange = null;
                    $record_last->money_value_has = $ad_has->money_value;
                    $record_last->money_value_has_exchange = $ad_has->money_value_exchange;
                    $record_last->save();
                }
                if (count($bill->account_details) > 2) {
                    $account_detail_ids = AccountDetail::query()->where('invoiceable_id', $bill->id)->where('invoiceable_type', BillAdjustDept::class)
                        ->skip(2)->limit(10)->pluck('id');
                    AccountDetail::query()->whereIn('id', $account_detail_ids)->delete();
                }
            }
            Log::info('chạy lại phiếu kế toán: '.implode(',', $array_execute));
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
        }


    }
}
