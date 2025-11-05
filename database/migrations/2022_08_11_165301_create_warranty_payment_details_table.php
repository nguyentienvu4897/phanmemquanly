<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWarrantyPaymentDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warranty_payment_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('warranty_payment_id');
            $table->integer('customer_id')->nullable();
            $table->string('customer_code')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('description');
            $table->string('costtable_type');
            $table->bigInteger('costtable_id');
            $table->string('warranty_report_code')->nullable();
            $table->string('note')->nullable();
            $table->integer('account_dept');
            $table->integer('cost_debt_id')->nullable();
            $table->integer('work_id')->nullable();
            $table->float('payment_money_request', 16, 2)->default(0);
            $table->float('payment_money', 16, 2)->default(0);
            $table->float('payment_money_request_exchange', 16, 2)->default(0);
            $table->float('payment_money_approve', 16, 2)->default(0);
            $table->float('payment_money_approve_exchange', 16, 2)->default(0);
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
        Schema::dropIfExists('warranty_payment_details');
    }
}
