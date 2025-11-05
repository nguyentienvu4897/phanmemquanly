<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterInlandOrderRequestSuppliers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_order_request_suppliers', function (Blueprint $table) {
            $table->unsignedBigInteger('inland_buy_contract_id')->nullable();
            $table->foreign('inland_buy_contract_id')->references('id')->on('inland_buy_contracts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inland_order_request_suppliers', function (Blueprint $table) {
            $table->dropForeign(['inland_buy_contract_id']);
            $table->dropColumn('inland_buy_contract_id');
        });
    }
}
