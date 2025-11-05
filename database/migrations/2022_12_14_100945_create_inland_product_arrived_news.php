<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandProductArrivedNews extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_product_arrived_news', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('inland_buy_contract_new_id');
            $table->string('inland_buy_contract_new_code');
            $table->string('code');
            $table->bigInteger('warehouse_id');
            $table->dateTime('expected_time');
            $table->string('note')->nullable();
            $table->tinyInteger('status')->default(0);
            $table->bigInteger('created_by');
            $table->bigInteger('updated_by');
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
        Schema::dropIfExists('inland_product_arrived_news');
    }
}
