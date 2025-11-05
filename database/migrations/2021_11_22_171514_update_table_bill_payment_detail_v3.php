<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillPaymentDetailV3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_payment_details', function (Blueprint $table) {
            $table->string('supplier_code')->nullable()->change();
            $table->string('contract_code')->nullable()->change();
            $table->float('payment_money_approve', 16, 2)->change();
            $table->float('payment_money_approve_exchange', 16, 2)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_payment_details', function (Blueprint $table) {
            $table->integer('supplier_code')->nullable()->change();
            $table->integer('contract_code')->nullable()->change();
            $table->float('payment_money_approve')->change();
            $table->float('payment_money_approve_exchange')->change();
        });
    }
}
