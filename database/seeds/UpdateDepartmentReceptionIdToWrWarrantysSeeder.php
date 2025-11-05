<?php

use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceQuotation;
use Illuminate\Database\Seeder;

class UpdateDepartmentReceptionIdToWrWarrantysSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $wr_warrantys = \DB::table('wr_service_contracts')->where('type', WrServiceContract::BAO_HANH)->whereNotNull('wr_information_id')->whereNull('department_reception_id')->get();
        foreach ($wr_warrantys as $wr_warranty) {
            $wr_information = WrServiceQuotation::where('id', $wr_warranty->wr_information_id)->first();
            \DB::table('wr_service_contracts')->where('id', $wr_warranty->id)->update(['department_reception_id' => $wr_information->employee_create->info->department_id]);
        }
    }
}
