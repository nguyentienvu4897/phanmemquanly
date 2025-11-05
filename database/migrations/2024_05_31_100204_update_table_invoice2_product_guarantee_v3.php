<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableInvoice2ProductGuaranteeV3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('invoice2_product_guarantees', function (Blueprint $table) {
            $table->bigInteger('buy_contract_guarantee_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('invoice2_product_guarantees', function (Blueprint $table) {
            $table->dropColumn('buy_contract_guarantee_id');
        });
    }
}
