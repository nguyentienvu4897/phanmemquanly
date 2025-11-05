<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillPaymentRequestV4 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_payment_requests', function (Blueprint $table) {
            $table->integer('supplier_id')->nullable();
            $table->string('supplier_code')->nullable();
            $table->string('supplier_name')->nullable();
            $table->integer('cost')->nullable();
            $table->integer('bank_id')->nullable();
            $table->string('swift_code')->nullable();
            $table->string('iban_number')->nullable();
            $table->string('bank_address')->nullable();
            $table->integer('mid_bank_id')->nullable();
            $table->string('mid_account_number')->nullable();
            $table->string('mid_account_name')->nullable();
            $table->string('mid_bank_name')->nullable();
            $table->string('mid_swift_code')->nullable();
            $table->string('mid_iban_number')->nullable();
            $table->string('mid_bank_address')->nullable();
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
            $table->dropColumn('supplier_id');
            $table->dropColumn('supplier_code');
            $table->dropColumn('supplier_name');
            $table->dropColumn('cost');
            $table->dropColumn('bank_id');
            $table->dropColumn('swift_code');
            $table->dropColumn('iban_number');
            $table->dropColumn('bank_address');
            $table->dropColumn('mid_bank_id');
            $table->dropColumn('mid_account_number');
            $table->dropColumn('mid_account_name');
            $table->dropColumn('mid_bank_name');
            $table->dropColumn('mid_swift_code');
            $table->dropColumn('mid_iban_number');
            $table->dropColumn('mid_bank_address');
        });
    }
}
