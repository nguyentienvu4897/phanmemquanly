<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWarrantyRepairHandleRequestProductManageDeviceErrorTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warranty_repair_handle_request_product_manage_device_errors', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('warranty_repair_handle_request_product_id')->nullable();
            $table->bigInteger('device_error_id')->nullable();
            $table->bigInteger('warranty_repair_handle_request_id')->nullable();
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
        Schema::dropIfExists('warranty_repair_handle_request_product_manage_device_errors');
    }
}
