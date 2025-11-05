<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInventoryDiscrepancyHandlingImportProductPlanHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_discrepancy_handling_import_product_plan_histories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('inventory_discrepancy_handling_import_id')->nullable();
            $table->bigInteger('inventory_discrepancy_handling_import_product_id')->nullable();
            $table->integer('insurance_plan_id')->nullable();
            $table->double('insurance_qty', 12, 6)->nullable();
            $table->integer('insurance_plan_history_id')->nullable();
            $table->double('insurance_history_qty', 12, 6)->nullable();
            $table->text('note')->nullable();
            $table->tinyInteger('type')->nullable();
            $table->tinyInteger('process')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inventory_discrepancy_handling_import_product_plan_histories');
    }
}
