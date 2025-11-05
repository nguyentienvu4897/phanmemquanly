<?php

use App\Model\Order\InlandBuyContractNew;
use Illuminate\Database\Seeder;

class UpdateDepartmentToInlandBuyContractNewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $inlandBuyContractNew = InlandBuyContractNew::where('type', InlandBuyContractNew::DON_HANG)->get();
        foreach ($inlandBuyContractNew as $item) {
            $item->department_id = $item->employee_create->info->department_id;
            $item->save();
        }
    }
}
