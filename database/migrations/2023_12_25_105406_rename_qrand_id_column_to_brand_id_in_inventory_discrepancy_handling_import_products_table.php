<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameQrandIdColumnToBrandIdInInventoryDiscrepancyHandlingImportProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventory_discrepancy_handling_import_products', function (Blueprint $table) {
            $table->renameColumn('qrand_id', 'brand_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inventory_discrepancy_handling_import_products', function (Blueprint $table) {
            $table->renameColumn('brand_id', 'qrand_id');
        });
    }
}
