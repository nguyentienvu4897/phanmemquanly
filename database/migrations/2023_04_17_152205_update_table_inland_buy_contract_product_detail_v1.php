<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableInlandBuyContractProductDetailV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_buy_contract_product_details', function (Blueprint $table) {
            $table->float('arrived_qty', 16, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inland_buy_contract_product_details', function (Blueprint $table) {
            $table->dropColumn('arrived_qty');
        });
    }
}
