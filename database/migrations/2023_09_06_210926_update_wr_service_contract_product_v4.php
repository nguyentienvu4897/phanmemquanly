<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateWrServiceContractProductV4 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_contract_product_items', function (Blueprint $table) {
            $table->float('allocated_price')->default(0);
        });

        Schema::table('wr_service_contract_extend_product_service_items', function (Blueprint $table) {
            $table->float('allocated_price')->default(0);
        });

        Schema::table('wr_service_contract_merchandises', function (Blueprint $table) {
            $table->float('allocated_price')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_service_contract_product_items', function (Blueprint $table) {
            $table->dropColumn('allocated_price');
        });

        Schema::table('wr_service_contract_extend_product_service_items', function (Blueprint $table) {
            $table->dropColumn('allocated_price');
        });

        Schema::table('wr_service_contract_merchandises', function (Blueprint $table) {
            $table->dropColumn('allocated_price');
        });
    }
}
