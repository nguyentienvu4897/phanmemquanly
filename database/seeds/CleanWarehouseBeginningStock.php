<?php

use Illuminate\Database\Seeder;
use App\Model\Warehouse\BeginningStock;

class CleanWarehouseBeginningStock extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $warehouse_id = 1;
        $objects = BeginningStock::where('warehouse_id', $warehouse_id)->get();
        foreach($objects as $object) {
            if (!$object->canEdit()) {
                dd("Không thể xóa");
                return;
            }
        }
        DB::beginTransaction();
        try {

            foreach($objects as $object) {
                $object->removeFromWarehouse();
            }

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}
