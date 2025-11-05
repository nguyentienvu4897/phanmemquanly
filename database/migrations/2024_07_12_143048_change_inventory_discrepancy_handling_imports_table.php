<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeInventoryDiscrepancyHandlingImportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventory_discrepancy_handling_imports', function (Blueprint $table) {
            $table->text('template_insurance')->nullable()->change();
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
            $table->text('template_insurance')->nullable()->change();
        });
    }
}
