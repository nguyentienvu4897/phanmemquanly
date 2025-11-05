<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTmpPrepickChangeDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tmp_prepick_change_details', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('export_detail_id');
            $table->foreign('export_detail_id')->references('id')->on('warehouse_export_request_details');

            $table->unsignedBigInteger('prepick_stock_detail_id');
            $table->foreign('prepick_stock_detail_id')->references('id')->on('prepick_stock_details');

            $table->integer('qty');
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
        Schema::dropIfExists('tmp_prepick_change_details');
    }
}
