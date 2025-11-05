<?php

use App\Model\Accounting\Account;
use Illuminate\Database\Seeder;

class UpdateIsAccountFollowDeptToAccountsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $identify_numbers = [333, 337, 343, 344];
        $accounts = Account::whereIn('identify_number', $identify_numbers)->where('level', 1)->get();

        foreach ($accounts as $acc) {
            $acc->is_account_follow_dept = 1;
            $acc->save();

            $level_1 = Account::where('identify_number_parent', $acc->identify_number)->where('level', 2)->get();
            foreach ($level_1 as $child_1) {
                $child_1->is_account_follow_dept = 1;
                $child_1->save();

                $level_2 = Account::where('identify_number_parent', $child_1->identify_number)->where('level', 3)->get();
                foreach ($level_2 as $child_2) {
                    $child_2->is_account_follow_dept = 1;
                    $child_2->save();
                }
            }
        }
    }
}
