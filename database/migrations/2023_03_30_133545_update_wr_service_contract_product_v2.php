<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateWrServiceContractProductV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_contract_products', function (Blueprint $table) {
            $table->dropColumn('sale_max_percent');
        });
        Schema::table('wr_service_contract_extend_products', function (Blueprint $table) {
            $table->dropColumn('sale_max_percent');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Schema::table('wr_service_contract_products', function (Blueprint $table) {
            //
        // });
    }
}
