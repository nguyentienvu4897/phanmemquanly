<?php

use App\Contract;
use App\Model\Customers\HandoverAcceptanceRecord;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ServiceContract;
use Illuminate\Database\Seeder;

class UpdateColumnEmployeeIdToHandoverAcceptanceRecordsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $objects = HandoverAcceptanceRecord::where('employee_id', null)->get();
        foreach ($objects as $obj) {
            if ($obj->contractable_type === ServiceContract::class) {
                $contract = ServiceContract::query()->where('id', $obj->contractable_id)
                    ->firstOrFail();
            }
            else if ($obj->contractable_type === FirmContract::class) {
                $contract = FirmContract::query()->where('id', $obj->contractable_id)
                    ->firstOrFail();
            }
            else {
                $contract = Contract::query()->where('id', $obj->contractable_id)
                    ->firstOrFail();
            }
            $obj->employee_id = $contract->created_by;
            $obj->save();
        }
    }
}
