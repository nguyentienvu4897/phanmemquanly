<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExcShortageWarehouseImportLotsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('exc_shortage_warehouse_import_lots', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('exc_shortage_warehouse_import_id')->nullable();
            $table->bigInteger('product_id')->nullable();
            $table->bigInteger('unit_id')->nullable();
            $table->string('code')->nullable();
            $table->double('request_qty', 16, 2)->nullable();
            $table->double('qty', 16, 2)->nullable();
            $table->bigInteger('brand_id')->nullable();
            $table->string('brand_name')->nullable();
            $table->bigInteger('model_id')->nullable();
            $table->string('model_name')->nullable();
            $table->string('product_name')->nullable();
            $table->string('product_code')->nullable();
            $table->string('unit_name')->nullable();
            $table->double('exc_qty', 16, 2)->nullable();
            $table->double('shrtg_qty', 16, 2)->nullable();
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
        Schema::dropIfExists('exc_shortage_warehouse_import_lots');
    }
}
