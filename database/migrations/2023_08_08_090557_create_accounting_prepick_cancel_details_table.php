<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccountingPrepickCancelDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('accounting_prepick_cancel_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('accounting_prepick_cancel_id');
            $table->integer('product_id');
            $table->string('product_name');
            $table->integer('brand_id');
            $table->string('brand_name');
            $table->integer('model_id');
            $table->string('model_name');
            $table->string('product_code');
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
        Schema::dropIfExists('accounting_prepick_cancel_details');
    }
}
