<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInventoryDiscrepancyHandlingImportProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_discrepancy_handling_import_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('inventory_discrepancy_handling_import_id')->nullable();
            $table->bigInteger('exc_shortage_warehouse_import_lot_id')->nullable();
            $table->bigInteger('product_id')->nullable();
            $table->bigInteger('unit_id')->nullable();
            $table->string('code')->nullable();
            $table->double('request_qty', 12, 6)->nullable();
            $table->double('qty', 12, 6)->nullable();
            $table->bigInteger('qrand_id')->nullable();
            $table->string('brand_name')->nullable();
            $table->bigInteger('model_id')->nullable();
            $table->string('model_name')->nullable();
            $table->string('product_name')->nullable();
            $table->string('product_code')->nullable();
            $table->string('unit_name')->nullable();
            $table->double('exc_qty', 12, 6)->nullable();
            $table->double('price', 12, 6)->nullable();
            $table->double('amount', 12, 6)->nullable();
            $table->string('currency')->nullable();
            $table->text('note')->nullable();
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
        Schema::dropIfExists('inventory_discrepancy_handling_import_products');
    }
}
