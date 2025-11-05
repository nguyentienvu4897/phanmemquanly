<?php

use Illuminate\Database\Seeder;
use App\Model\Warehouse\ImportCost;

class AddVATToImportCost extends Seeder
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
            $costs = ImportCost::all();
            foreach($costs as $c) {
                $c->value_before_vat = $c->value;
                $c->save();
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}
