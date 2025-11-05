<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWrServiceContractItemV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_contract_items', function (Blueprint $table) {
            $table->float('net_price', 16, 2)->default(0);
            $table->float('standard_price', 16, 2)->default(0);
            $table->float('price_list_after_discount', 16, 2)->default(0);
            $table->float('sale_max_percent', 8, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_service_contract_items', function (Blueprint $table) {
            $table->dropColumn('net_price');
            $table->dropColumn('standard_price');
            $table->dropColumn('sale_max_percent');
        });
    }
}
