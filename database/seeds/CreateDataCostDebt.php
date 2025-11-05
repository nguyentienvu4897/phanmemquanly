<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CreateDataCostDebt extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('cost_debts')->truncate();
        $data = [
            [
                'code' => 'DCSDCNKH',
                'name' => 'Điều chỉnh số dư công nợ khách hàng'
            ],
        ];

        DB::table('cost_debts')->insert($data);
    }
}
