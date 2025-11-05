<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillPaymentAuthorization extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_payment_authorizations', function (Blueprint $table) {
            $table->string('bank_from_name')->nullable();
            $table->integer('account_from')->nullable();
            $table->string('account_from_name')->nullable();
            $table->string('account_from_number')->nullable();
            $table->integer('source_money')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_payment_authorizations', function (Blueprint $table) {
            $table->dropColumn('bank_from_name');
            $table->dropColumn('account_from');
            $table->dropColumn('account_from_name');
            $table->dropColumn('account_from_number');
            $table->dropColumn('source_money');
        });
    }
}
