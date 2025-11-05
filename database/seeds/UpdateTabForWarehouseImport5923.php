<?php

use App\Model\Warehouse\WarehouseImportRequestTab;
use Illuminate\Database\Seeder;

class UpdateTabForWarehouseImport5923 extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \Illuminate\Support\Facades\DB::beginTransaction();
        try{
            $warehouseImportRequests = \App\Model\Warehouse\WarehouseImportRequest::query()->with([
                'warehouse_import' => function($q) {
                    $q->with(['tabs']);
                },
                'product_import_request.tabs'])->get();

            foreach ($warehouseImportRequests as $importRequest) {

                if( $importRequest->product_import_request) {
                    if(!$importRequest->tabs()->count() && $importRequest->product_import_request->tabs()->count()) {
//                   // th warehouse_import_request ko có tab
                   $parent = $importRequest->product_import_request;
                   $tabs = $parent->tabs()->with(['products' => function ($q) {
                       $q->where('qty', '>', 0);
                   }])->get();
                   foreach ($tabs as $key => $tab) {
                       if (!count($tab->products)) {
                           unset($tabs[$key]);
                       }
                   }
                   foreach ($tabs as $tab) {
                       $t = new WarehouseImportRequestTab();
                       $t->parent_id = $importRequest->id;
                       $t->firm_contract_id = $tab->firm_contract_id;
                       $t->firm_contract_tab_id = $tab->firm_contract_tab_id;
                       $t->name = $tab->name;
                       $t->save();
                       $t->syncTabProducts($tab->products);
                   }
                }

                    $warehouse_import = \App\Model\Warehouse\WarehouseImport::query()->with(['tabs'])
                        ->where('warehouse_import_request_id', $importRequest->id)->first();

                    if($warehouse_import && !$warehouse_import->tabs()->count()) {
                        $tabs = $importRequest->tabs;
                        $warehouse_import->syncTabs($tabs);
                    }


                }

            }

            \Illuminate\Support\Facades\DB::commit();
        }catch (Exception $exception) {
            \Illuminate\Support\Facades\DB::rollBack();
            dd($exception);
        }


    }
}
