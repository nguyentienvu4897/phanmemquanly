<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnNetPriceHddv extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {


        Schema::table('wr_service_contract_products', function (Blueprint $table) {
            $table->float('net_price', 16, 2)->default(0);
            $table->float('standard_price', 16, 2)->default(0);
            $table->float('price_type_coefficient', 16, 2)->default(0);
            $table->float('product_type_coefficient', 16, 2)->default(0);
        });

        Schema::table('wr_service_contract_product_items', function (Blueprint $table) {
            $table->float('net_price', 16, 2)->default(0);
            $table->float('standard_price', 16, 2)->default(0);
            $table->float('price_type_coefficient', 16, 2)->default(0);
            $table->float('product_type_coefficient', 16, 2)->default(0);
        });

        Schema::table('wr_service_contract_product_services', function (Blueprint $table) {
            $table->float('net_price', 16, 2)->default(0);
            $table->float('standard_price', 16, 2)->default(0);
            $table->float('price_type_coefficient', 16, 2)->default(0);
            $table->float('product_type_coefficient', 16, 2)->default(0);
        });

        Schema::table('wr_service_contract_extend_product_services', function (Blueprint $table) {
            $table->float('net_price', 16, 2)->default(0);
            $table->float('standard_price', 16, 2)->default(0);
            $table->float('price_type_coefficient', 16, 2)->default(0);
            $table->float('product_type_coefficient', 16, 2)->default(0);
        });

        Schema::table('wr_service_contract_extend_product_service_items', function (Blueprint $table) {
            $table->float('net_price', 16, 2)->default(0);
            $table->float('standard_price', 16, 2)->default(0);
            $table->float('price_type_coefficient', 16, 2)->default(0);
            $table->float('product_type_coefficient', 16, 2)->default(0);
        });

        Schema::table('wr_service_contract_merchandises', function (Blueprint $table) {
            $table->float('net_price', 16, 2)->default(0);
            $table->float('standard_price', 16, 2)->default(0);
            $table->float('price_type_coefficient', 16, 2)->default(0);
            $table->float('product_type_coefficient', 16, 2)->default(0);
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_service_contract_products', function (Blueprint $table) {
            $table->dropColumn('net_price');
            $table->dropColumn('standard_price');
            $table->dropColumn('price_type_coefficient');
            $table->dropColumn('product_type_coefficient');
        });

        Schema::table('wr_service_contract_product_items', function (Blueprint $table) {
            $table->dropColumn('net_price');
            $table->dropColumn('standard_price');
            $table->dropColumn('price_type_coefficient');
            $table->dropColumn('product_type_coefficient');
        });

        Schema::table('wr_service_contract_product_services', function (Blueprint $table) {
            $table->dropColumn('net_price');
            $table->dropColumn('standard_price');
            $table->dropColumn('price_type_coefficient');
            $table->dropColumn('product_type_coefficient');
        });

        Schema::table('wr_service_contract_extend_product_services', function (Blueprint $table) {
            $table->dropColumn('net_price');
            $table->dropColumn('standard_price');
            $table->dropColumn('price_type_coefficient');
            $table->dropColumn('product_type_coefficient');
        });

        Schema::table('wr_service_contract_extend_product_service_items', function (Blueprint $table) {
            $table->dropColumn('net_price');
            $table->dropColumn('standard_price');
            $table->dropColumn('price_type_coefficient');
            $table->dropColumn('product_type_coefficient');
        });

        Schema::table('wr_service_contract_merchandises', function (Blueprint $table) {
            $table->dropColumn('net_price');
            $table->dropColumn('standard_price');
            $table->dropColumn('price_type_coefficient');
            $table->dropColumn('product_type_coefficient');
        });

    }
}
