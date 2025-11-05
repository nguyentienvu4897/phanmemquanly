<?php

use Illuminate\Database\Seeder;

class VehicleLifeTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $years = range(1970, 2030);
        foreach ($years as $year) {
            $vehicleLife = \App\Model\Common\VehicleLife::query()->firstOrNew(['name' => $year]);
            $vehicleLife->name = $year;
            $vehicleLife->created_by = config('admin');
            $vehicleLife->updated_by = config('admin');

            $vehicleLife->save();
        }

    }
}
