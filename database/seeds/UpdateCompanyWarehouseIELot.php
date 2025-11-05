<?php

use App\Model\Warehouse\WarehouseExportLot;
use App\Model\Warehouse\WarehouseImportLot;
use Illuminate\Database\Seeder;

class UpdateCompanyWarehouseIELot extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $import_lots = WarehouseImportLot::query()->with(['parent'])->get();
        foreach ($import_lots as $import_lot) {
            if ($import_lot->beginning_accounting_stock_id) {
                $import_lot->delete();
            } else if ($import_lot->parent) {
                $import_lot->company_id = $import_lot->parent->company_id;
                $import_lot->save();
            } else if ($import_lot->beginning_stock_id) {
                $import_lot->company_id = $import_lot->beginning_stock->company_id;
                $import_lot->save();
            } 
        }

        $export_lots = WarehouseExportLot::query()->with(['parent'])->get();
        foreach ($export_lots as $export_lot) {
            $export_lot->company_id = $export_lot->parent->company_id;
            $export_lot->save();
        }
    }
}
