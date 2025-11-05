<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableContractProductV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contract_products', function (Blueprint $table) {
            $table->float('net_price', 12, 2)->nullable();
            $table->float('liquidation_net_price', 12, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contract_products', function (Blueprint $table) {
            $table->dropColumn('net_price');
            $table->dropColumn('liquidation_net_price');
        });
    }
}
