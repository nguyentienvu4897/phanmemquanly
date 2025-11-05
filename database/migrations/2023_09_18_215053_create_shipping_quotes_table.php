<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShippingQuotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('shipping_quotes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('buy_contract2_id')->notnull();
            $table->bigInteger('invoice2_id')->nullable();
            $table->bigInteger('start_port_id')->nullable()->comment('Cảng đi');
            $table->bigInteger('end_port_id')->nullable()->comment('Cảng đến');
            $table->string('delivery_time')->nullable();
            $table->bigInteger('delivery_condition_id')->nullable()->comment('Điều khoản giao hàng');
            $table->string('address')->nullable()->comment('Địa chỉ lấy hàng');
            $table->bigInteger('order_shipping_id')->nullable()->comment('Phương thức giao');
            $table->date('date_deadline')->nullable()->comment('Hạn báo giá');
            $table->text('note')->nullable()->comment('Ghi chú');
            $table->integer('type')->nullable()->comment('Loại quy cách (Nguyên cont hoặc hàng rời lẽ)');
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->bigInteger('approver_id')->nullable();
            $table->timestamp('approved_time')->nullable();
            $table->timestamp('received_time')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('shipping_quotes');
    }
}
