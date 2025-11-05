<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWarrantyPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warranty_payments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->integer('warranty_payment_request_id');
            $table->bigInteger('receiver_id')->comment('người nhận');
            $table->integer('account_has')->comment('tài khoản có');
            $table->date('date_accounting')->comment('ngày hạch toán')->nullable();
            $table->integer('status');
            $table->integer('created_by');
            $table->integer('updated_by');
            $table->integer('company_id')->nullable();
            $table->integer('department_id')->nullable();
            $table->integer('part_id')->nullable();
            $table->integer('approved_id')->nullable();
            $table->decimal('sum_payment_money_request_exchange', 16, 2)->default(0);
            $table->decimal('sum_payment_money_approve_exchange', 16, 2)->default(0);
            $table->integer('type')->nullable()->comment('loại chi');
            $table->integer('type_payment')->nullable()->comment('hinh thức thanh toán');
            $table->integer('type_money_id')->nullable()->comment('loại tiền');
            $table->float('exchange_rate', 16,2)->nullable()->comment('Tỷ giá');
            $table->text('reason')->nullable()->comment('Lý do chi');
            $table->bigInteger('payment_department_id')->nullable();
            $table->bigInteger('accounting_approved_id')->nullable();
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
        Schema::dropIfExists('warranty_payments');
    }
}
