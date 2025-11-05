<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWrServiceQuotationProductDeviceErrorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_service_quotation_product_device_errors', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('wr_service_quotation_id')->nullable();
            $table->bigInteger('wr_service_quotation_product_id')->nullable();
            $table->bigInteger('device_error_id')->nullable();
            $table->string('device_error_name')->nullable();
            $table->float('engineering_work')->nullable();
            $table->float('sell_engineering_work')->nullable();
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
        Schema::dropIfExists('wr_service_quotation_product_device_errors');
    }
}
