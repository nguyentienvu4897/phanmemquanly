<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillPaymentAuthorizationV3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_payment_authorizations', function (Blueprint $table) {
            $table->bigInteger('bill_payment_request_id')->nullable()->change();
            $table->integer('type');
            $table->integer('type_payment');
            $table->integer('type_money_id');
            $table->float('exchange_rate', 16, 2);
            $table->text('reason');
            $table->bigInteger('payment_department_id');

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
            $table->dropColumn('type');
            $table->dropColumn('type_payment');
            $table->dropColumn('type_money_id');
            $table->dropColumn('exchange_rate');
            $table->dropColumn('reason');
            $table->dropColumn('payment_department_id');

        });
    }
}
