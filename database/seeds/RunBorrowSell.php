<?php

use App\Model\Accounting\AccountDetail;
use App\Model\Warehouse\BorrowSell;
use Illuminate\Database\Seeder;

class RunBorrowSell extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $borrow_sells = BorrowSell::query()->where('created_at', '>=', '2022-01-01 00:00:00')->where('status', 1)->get();
        foreach ($borrow_sells as $borrow_sell) {
            if (count($borrow_sell->accounting) == 0) {
                list($status, $data) = $borrow_sell->getDataCreateDept();
                if ($status) {
                    AccountDetail::saveAccountDetail($data, $borrow_sell->id, BorrowSell::class, $borrow_sell->contractable_id, $borrow_sell->contractable_type,
                    null, null, $borrow_sell->created_at);
                }
            }
        }
    }
}
