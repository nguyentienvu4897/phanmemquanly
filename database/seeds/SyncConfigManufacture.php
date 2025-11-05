<?php

use App\Model\Product\Manufacture;
use App\Model\Product\ManufactureConfigEmployee;
use Illuminate\Database\Seeder;

class SyncConfigManufacture extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $manufactures = Manufacture::query()->get();
        foreach ($manufactures as $manufacture) {
            $object = new ManufactureConfigEmployee();
            $object->manufacture_id = $manufacture->id;
            $object->company_id = 1;
            $object->buyer_id = $manufacture->buyer_id ?? 0;
            $object->deputy_id = $manufacture->deputy_id ?? 0;
            $object->represent_id = $manufacture->represent_id ?? 0;
            $object->save();
        }
    }
}
