<?php

use App\Model\Order\InlandOrderRequest;
use Illuminate\Database\Seeder;

class UpdateCompanyInfoToInlandOrderRequestsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::beginTransaction();
        try {
            $inlandOrRequests = InlandOrderRequest::with(['employee_create'=> withInfo(true)])->get();
            foreach ($inlandOrRequests as $key => $inlandOrRequest) {
                $inlandOrRequest->company_id = $inlandOrRequest->employee_create->info->company_id;
                $inlandOrRequest->department_id = $inlandOrRequest->employee_create->info->department_id;
                $inlandOrRequest->part_id = $inlandOrRequest->employee_create->info->part_id;
                
                $inlandOrRequest->save();
            }

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}
