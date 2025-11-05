<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateCreateTableOrderRequestDetailHistories extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_request_detail_histories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('column_key');
            $table->string('column_name')->nullable();
            $table->bigInteger('order_request_detail2_id')->nullable();
            $table->dateTime('date_old')->nullable();
            $table->dateTime('date_new')->nullable();
            $table->string('module_change');
            $table->bigInteger('created_by');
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
        Schema::dropIfExists('order_request_detail_histories');
    }
}
