<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSummaryShippingPricesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('summary_shipping_prices', function (Blueprint $table) {
            $table->bigInteger('buy_contract2_id')->notnull();
            $table->bigInteger('invoice2_id')->nullable();
            $table->bigInteger('start_port_id')->nullable()->comment('Cảng đi');
            $table->bigInteger('end_port_id')->nullable()->comment('Cảng đến');
            $table->string('delivery_time')->nullable();
            $table->bigInteger('delivery_condition_id')->nullable()->comment('Điều khoản giao hàng');
            $table->string('address')->nullable()->comment('Địa chỉ lấy hàng');
            $table->bigInteger('order_shipping_id')->nullable()->comment('Phương thức giao');
            $table->date('date_deadline')->nullable()->comment('Hạn báo giá');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
