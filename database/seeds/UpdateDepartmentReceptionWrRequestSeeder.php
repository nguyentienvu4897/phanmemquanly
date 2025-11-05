<?php

use Illuminate\Database\Seeder;

class UpdateDepartmentReceptionWrRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Model\Customers\WarrantyRepairRequest::query()->where('status', 2)
            ->whereNull('department_reception_id')->update(['department_reception_id' => 50]);
    }
}
