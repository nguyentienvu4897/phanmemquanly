<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableAccountDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('account_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('account_id')->comment('tài khoản');
            $table->integer('product_id')->nullable()->comment('id sản phẩm');
            $table->integer('customer_id')->nullable()->comment('id khách hàng');
            $table->float('money_value', 12, 2)->comment('số tiền');
            $table->float('money_value_exchange', 12, 2)->comment('số tiền quy đổi');
            $table->tinyInteger('type')->comment('1: nợ, 2: có');
            $table->tinyInteger('currency_id')->comment('loại tiền');
            $table->float('exchange_rate')->comment('giá trị quy đổi');
            $table->float('invoiceable_id')->comment('id phiếu đa hình');
            $table->string('invoiceable_type')->comment('loại phiếu đa hình');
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
        Schema::dropIfExists('account_details');
    }
}
