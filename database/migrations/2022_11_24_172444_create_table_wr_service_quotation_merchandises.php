<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableWrServiceQuotationMerchandises extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_service_quotation_merchandises', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('wr_service_quotation_id');
            $table->bigInteger('product_id');
            $table->string('product_name')->nullable();
            $table->bigInteger('model_id')->nullable();
            $table->string('model_name')->nullable();
            $table->bigInteger('brand_id')->nullable();
            $table->string('brand_name')->nullable();
            $table->bigInteger('origin_id')->nullable();
            $table->string('origin_name')->nullable();
            $table->bigInteger('unit_id')->nullable();
            $table->float('qty');
            $table->float('price', 16, 2);
            $table->float('amount', 16, 2);
            $table->float('in_stock', 16, 2)->nullable();
            $table->float('prepick_qty', 16, 2)->nullable();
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
        Schema::dropIfExists('wr_service_quotation_merchandises');
    }
}
