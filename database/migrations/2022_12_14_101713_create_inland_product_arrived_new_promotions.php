<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandProductArrivedNewPromotions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_product_arrived_new_promotions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('inland_product_arrived_new_id');
            $table->bigInteger('product_id');
            $table->string('product_name')->nullable();
            $table->string('product_code')->nullable();
            $table->string('all_barcodes')->nullable();
            $table->bigInteger('unit_id');
            $table->string('unit_name');
            $table->bigInteger('model_id');
            $table->string('model_name')->nullable();
            $table->float('qty')->default(0);
            $table->float('price', 16, 2)->default(0);
            $table->float('amount', 16, 2)->default(0);
            $table->float('price_after_discount', 16, 2)->default(0);
            $table->float('amount_after_discount', 16, 2)->default(0);
            $table->float('vat_percent', 16, 2)->default(0);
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
        Schema::dropIfExists('inland_product_arrived_new_promotions');
    }
}
