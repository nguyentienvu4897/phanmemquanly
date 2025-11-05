<?php

use App\Model\Accounting\AccountDetail;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\Sale\SettlementContract;
use Illuminate\Database\Seeder;

class UpdateDataSettlementContract extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $settlements = SettlementContract::query()->whereIn('code', ['TPE.QTHD.00907', 'TPE.QTHD.03024'])->get();
        foreach ($settlements as $settlement) {
            $settlement->date_accounting = '2022-05-31 00:00:00';
            $settlement->save();

            AccountDetail::query()->where('invoiceable_id', $settlement->id)->where('invoiceable_type', SettlementContract::class)
                ->update(['invoiceable_date_accounting' => '2022-05-31 00:00:00']);
        }

    }
}
