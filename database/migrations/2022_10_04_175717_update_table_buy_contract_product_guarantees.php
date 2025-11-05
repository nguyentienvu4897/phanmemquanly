<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBuyContractProductGuarantees extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('buy_contract2_product_guarantees', function (Blueprint $table) {
            $table->tinyInteger('customs_declaration')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        SSchema::table('buy_contract2_product_guarantees', function (Blueprint $table) {
            $table->dropColumn('customs_declaration');
        });
    }
}
