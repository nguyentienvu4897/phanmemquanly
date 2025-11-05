<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnInventoryDiscrepancyHandlingImportProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventory_discrepancy_handling_import_products', function (Blueprint $table) {
            $table->double('shrtg_qty', 12, 6)->nullable();
            $table->text('note1')->nullable();
            $table->text('note2')->nullable();
            $table->text('note3')->nullable();
            $table->text('note4')->nullable();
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
            $table->dropColumn('shrtg_qty');
            $table->dropColumn('note1');
            $table->dropColumn('note2');
            $table->dropColumn('note3');
            $table->dropColumn('note4');
        });
    }
}
