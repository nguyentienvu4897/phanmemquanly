<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBuyContractCostV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('buy_contract_costs', function (Blueprint $table) {
            $table->float('discount_value', 16, 2)->default(0);
            $table->float('value_after_discount', 16, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('buy_contract_costs', function (Blueprint $table) {
            $table->dropColumn('discount_value');
            $table->dropColumn('value_after_discount');

        });
    }
}
