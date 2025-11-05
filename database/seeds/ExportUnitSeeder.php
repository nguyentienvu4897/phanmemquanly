<?php

use Illuminate\Database\Seeder;
use App\Model\Warehouse\TmpWarehouseExportLot;
use App\Model\Warehouse\WarehouseExportLot;

class ExportUnitSeeder extends Seeder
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
            $tmp_lots = TmpWarehouseExportLot::all();
            foreach($tmp_lots as $l) {
                if (!$l->export_unit_id) $l->export_unit_id = $l->unit_id;
                if (!$l->export_unit_coefficient) $l->export_unit_coefficient = $l->unit_coefficient;
                if (!$l->export_unit_qty) $l->export_unit_qty = $l->qty;
                $l->save();
            }
            $lots = WarehouseExportLot::all();
            foreach($lots as $l) {
                if (!$l->export_unit_id) $l->export_unit_id = $l->unit_id;
                if (!$l->export_unit_coefficient) $l->export_unit_coefficient = $l->unit_coefficient;
                if (!$l->export_unit_qty) $l->export_unit_qty = $l->qty;
                $l->save();
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}
