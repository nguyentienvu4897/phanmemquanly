<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductArrivedNotify2ProductDiscrepanciesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_arrived_notify2_product_discrepancies', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('product_arrived_notify2_id');
            $table->bigInteger('product_id');
            $table->string('product_name')->nullable();
            $table->string('product_code')->nullable();
            $table->string('all_barcodes')->nullable();
            $table->bigInteger('unit_id');
            $table->string('unit_name')->nullable();
            $table->bigInteger('model_id');
            $table->string('model_name')->nullable();
            $table->float('qty', 16, 2);
            $table->text('annex_addition_json')->nullable();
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
        Schema::dropIfExists('product_arrived_notify2_product_discrepancies');
    }
}
