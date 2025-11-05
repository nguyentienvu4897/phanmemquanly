<?php

use Illuminate\Database\Seeder;

class UpdateDepartmentReceptionWrContractSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       \App\Model\Customers\WrServiceContract::query()->where('status', 3)
           ->whereNull('department_reception_id')->update(['department_reception_id' => 50]);
    }
}
