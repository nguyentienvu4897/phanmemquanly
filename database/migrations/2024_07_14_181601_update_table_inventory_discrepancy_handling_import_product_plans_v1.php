<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableInventoryDiscrepancyHandlingImportProductPlansV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventory_discrepancy_handling_import_product_plans', function (Blueprint $table) {
            $table->float('contracted_qty', 16, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inventory_discrepancy_handling_import_product_plans', function (Blueprint $table) {
            $table->dropColumn('contracted_qty');
        });
    }
}
