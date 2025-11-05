<?php

use Illuminate\Database\Seeder;
use App\Model\Warehouse\WarehouseImport;
use App\Model\Warehouse\WarehouseExport;

class WarehouseStep extends Seeder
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
            $imports = WarehouseImport::all();
            foreach($imports as $i) {
                $i->step = $i->old_step;
                $i->save();
            }
            $exports = WarehouseExport::all();
            foreach($exports as $e) {
                $e->step = $e->old_step;
                $e->save();
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}
