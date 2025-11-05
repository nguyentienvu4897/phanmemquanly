<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWrServiceQuotationProductItemDeviceErrorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_service_quotation_product_item_device_errors', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('wr_service_quotation_id')->nullable();
            $table->bigInteger('wr_service_quotation_product_id')->nullable();
            $table->bigInteger('wr_service_quotation_product_item_id')->nullable();
            $table->bigInteger('device_error_id')->nullable();
            $table->bigInteger('product_id')->nullable();
            $table->float('price')->nullable();
            $table->float('sell_price')->nullable();
            $table->bigInteger('unit_id')->nullable();
            $table->string('unit_name')->nullable();
            $table->string('product_name')->nullable();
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
        Schema::dropIfExists('wr_service_quotation_product_item_device_errors');
    }
}
