<?php

use Illuminate\Database\Seeder;

class UpdateCompanyIdPrepickDetail extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $prepickDetails = \App\Model\Warehouse\PrepickDetail::query()
            ->with(['objectable.employee_create'])
            ->whereNull('company_id')->get();

        foreach ($prepickDetails as $prepickDetail){
            if($prepickDetail->objectable && get_class($prepickDetail->objectable) == \App\Model\Warehouse\WarehousePrepickRequest::class) {
                $employeeCreateObjectAble = $prepickDetail->objectable->employee_create;
                $prepickDetail->company_id = $employeeCreateObjectAble->info->company_id;

                $prepickDetail->save();
            }
        }
    }
}
