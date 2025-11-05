<?php

use Illuminate\Database\Seeder;

class updateCreatedAtAssignDepartmentManufacturesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = \App\Model\Order\AssignDepartmentBallot\AssignDepartmentManufacture::query()->whereNull('created_at')->whereNull('updated_at')->get();

        foreach ($data as $item) {
            $item->created_at = \Carbon\Carbon::now();
            $item->updated_at = \Carbon\Carbon::now();

            $item->save();
        }

    }
}
