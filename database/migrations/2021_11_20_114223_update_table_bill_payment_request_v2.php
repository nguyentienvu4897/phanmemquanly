<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillPaymentRequestV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_payment_requests', function (Blueprint $table) {
            $table->string('customer_id')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('customer_code')->nullable();
            $table->string('account_number')->nullable();
            $table->string('account_name')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('bank_branch')->nullable();
            $table->string('bank_province_name')->nullable();
            $table->integer('bank_province_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_payment_requests', function (Blueprint $table) {
            $table->dropColumn('customer_id');
            $table->dropColumn('customer_name');
            $table->dropColumn('customer_code');
            $table->dropColumn('account_number');
            $table->dropColumn('account_name');
            $table->dropColumn('bank_name');
            $table->dropColumn('bank_branch');
            $table->dropColumn('bank_province_id');
            $table->dropColumn('bank_province_name');
        });
    }
}
