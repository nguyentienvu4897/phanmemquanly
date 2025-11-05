<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropPrepickStockDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('prepick_stock_details');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::create('prepick_stock_details', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('prepick_stock_id');
            $table->foreign('prepick_stock_id')->references('id')->on('prepick_stocks');
            $table->unsignedBigInteger('employee_id');
            $table->foreign('employee_id')->references('id')->on('employees');
            $table->integer('qty');

            $table->timestamps();
        });
    }
}
