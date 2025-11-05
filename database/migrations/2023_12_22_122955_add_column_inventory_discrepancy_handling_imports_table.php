<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnInventoryDiscrepancyHandlingImportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventory_discrepancy_handling_imports', function (Blueprint $table) {
            $table->tinyInteger('accounting')->nullable();
            $table->string('lang2')->nullable();
            $table->string('lang3')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inventory_discrepancy_handling_imports', function (Blueprint $table) {
            $table->dropColumn('accounting');
            $table->dropColumn('lang2');
            $table->dropColumn('lang3');
        });
    }
}
