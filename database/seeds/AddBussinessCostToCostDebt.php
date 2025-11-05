<?php

use Illuminate\Database\Seeder;

class AddBussinessCostToCostDebt extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $cost = new \App\Model\Accounting\CostDebt();
        $cost->code = 'CPCT';
        $cost->name = 'Chi phí công tác';
        $cost->status = 1;
        $cost->created_by = 13;
        $cost->updated_by = 13;

        $cost->save();
    }
}
