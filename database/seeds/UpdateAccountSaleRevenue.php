<?php

use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\AccountDetailRef;
use Illuminate\Database\Seeder;

class UpdateAccountSaleRevenue extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        AccountDetail::query()->where('account_id', 190)
            ->whereHas('refs', function ($q) {
                $q->where('account_ref_id', 22);
            })->update([
                'account_id' => 192
            ]);

        AccountDetailRef::query()->where('account_ref_id', 190)
            ->whereHas('account_detail', function ($sql) {
                $sql->where('account_id', 22);
            })->update([
                'account_ref_id' => 192
            ]);
    }
}
