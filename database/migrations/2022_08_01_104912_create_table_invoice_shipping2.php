<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableInvoiceShipping2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoice_shipping2', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('invoice2_id');
            $table->bigInteger('condition_id')->nullable();
            $table->text('address')->nullable();
            $table->bigInteger('start_port_id')->nullable();
            $table->bigInteger('end_port_id')->nullable();
            $table->dateTime('delivery_expected_time')->nullable();
            $table->dateTime('expected_port')->nullable();
            $table->dateTime('expected_time')->nullable();
            $table->integer('method')->nullable();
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
        Schema::dropIfExists('invoice_shipping2');
    }
}
