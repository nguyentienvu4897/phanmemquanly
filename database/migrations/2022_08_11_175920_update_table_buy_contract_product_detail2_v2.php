<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBuyContractProductDetail2V2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('buy_contract_product_detail2', function (Blueprint $table) {
            $table->float('annex_qty')->default(0);
            $table->float('available_qty')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('buy_contract_product_detail2', function (Blueprint $table) {
            $table->dropColumn('annex_qty');
            $table->dropColumn('available_qty');
        });
    }
}
