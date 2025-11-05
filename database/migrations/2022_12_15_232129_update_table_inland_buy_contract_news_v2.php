<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableInlandBuyContractNewsV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_buy_contract_news', function (Blueprint $table) {
            $table->string('pi_number')->nullable();
            $table->string('pi_date')->nullable();
            $table->bigInteger('inland_purchase_invoice_new_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inland_buy_contract_news', function (Blueprint $table) {
            $table->dropColumn('pi_number');
            $table->dropColumn('pi_date');
            $table->dropColumn('inland_purchase_invoice_new_id');
        });
    }
}
