<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableInvoicePayment2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoice_payment2', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('invoice2_id');
            $table->integer('index');
            $table->float('percent');
            $table->float('amount', 16, 2);
            $table->string('payment_method', 16, 2);
            $table->text('note')->nullable();
            $table->text('payment_time')->nullable();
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
        Schema::dropIfExists('invoice_payment2');
    }
}
