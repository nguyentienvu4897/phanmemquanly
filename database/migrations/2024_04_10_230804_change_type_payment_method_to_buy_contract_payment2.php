<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeTypePaymentMethodToBuyContractPayment2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('buy_contract_payment2', function (Blueprint $table) {
            $table->string('payment_method', 255)->nullable()->change();
        });
        Schema::table('inland_buy_contract_new_payments', function (Blueprint $table) {
            $table->string('payment_method', 255)->nullable()->change();
            $table->string('payment_time', 255)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('buy_contract_payment2', function (Blueprint $table) {
            $table->string('payment_method', 255)->change();
        });
        Schema::table('inland_buy_contract_new_payments', function (Blueprint $table) {
            $table->string('payment_method', 255)->change();
            $table->string('payment_time', 255)->change();
        });
    }
}
