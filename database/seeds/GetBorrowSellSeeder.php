<?php

use App\Model\Accounting\AccountDetail;
use App\Model\Warehouse\BorrowSell;
use Illuminate\Database\Seeder;

class GetBorrowSellSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $borrow_sells = BorrowSell::where('status', 1)->get();
        $arr = [];
        foreach ($borrow_sells as $item) {
            $account_detail = AccountDetail::where('invoiceable_id', $item->id)->where('invoiceable_type', BorrowSell::class)->exists();
            if (!$account_detail) {
                $arr[] = [
                    'id' => $item->id,
                    'code' => $item->code
                ];
            }
        }
        dd($arr);
    }
}
