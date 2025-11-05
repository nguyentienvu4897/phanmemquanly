<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWrImportResultProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_import_result_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('wr_import_result_id');
            $table->string('product_name');
            $table->string('product_code');
            $table->bigInteger('product_id');
            $table->tinyInteger('type');
            $table->string('device_error_name')->nullable();
            $table->bigInteger('device_error_id');
            $table->string('serial')->nullable();
            $table->string('model_name')->nullable();
            $table->bigInteger('model_id')->nullable();
            $table->float('rate_effort')->default(0);
            $table->string('note')->nullable();
            $table->tinyInteger('is_completed')->nullable();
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
        Schema::dropIfExists('wr_import_result_products');
    }
}
