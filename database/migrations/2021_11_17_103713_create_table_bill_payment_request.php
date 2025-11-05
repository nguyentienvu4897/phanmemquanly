<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBillPaymentRequest extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bill_payment_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->integer('type')->comment('loại thanh toán');
            $table->integer('type_payment')->comment('hình thức thanh toán');
            $table->text('reason')->comment('lý do chi');
            $table->integer('created_by');
            $table->integer('updated_by');
            $table->integer('type_money_id');
            $table->float('exchange_rate', 16, 2);
            $table->integer('status');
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
        Schema::dropIfExists('bill_payment_requests');
    }
}
