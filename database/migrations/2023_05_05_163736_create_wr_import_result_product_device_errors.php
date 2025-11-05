<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWrImportResultProductDeviceErrors extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_import_result_product_device_errors', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('wr_import_result_product_id');
            $table->unsignedBigInteger('wr_import_result_id');
            $table->unsignedBigInteger('device_error_id');
            $table->string('device_error_name');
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
        Schema::dropIfExists('wr_import_result_product_device_errors');
    }
}
