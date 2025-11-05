<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldInlandBuyContractPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_buy_contract_payments', function (Blueprint $table) {
            $table->integer('method')->nullable();
            $table->string('payment_time')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inland_buy_contract_payments', function (Blueprint $table) {
            $table->dropColumn('method');
            $table->dropColumn('payment_time');
        });
    }
}
