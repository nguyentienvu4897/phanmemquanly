<?php

use Illuminate\Database\Seeder;
use App\Model\Warehouse\Warehouse;

class WarehouseStockerSeeder extends Seeder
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
            $warehouses = Warehouse::all();
            foreach($warehouses as $w) {
                $w->stockers()->sync($w->stocker_id);
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}
