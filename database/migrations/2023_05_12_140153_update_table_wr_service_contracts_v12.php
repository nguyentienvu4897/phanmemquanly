<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWrServiceContractsV12 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_contract_products', function (Blueprint $table) {
            $table->tinyInteger('is_completed')->default(0);
        });
        Schema::table('wr_service_contract_extend_product_services', function (Blueprint $table) {
            $table->tinyInteger('is_completed')->default(0);
        });
        Schema::table('wr_service_contract_product_services', function (Blueprint $table) {
            $table->tinyInteger('is_completed')->default(0);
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
            $table->dropColumn('is_completed');
        });
        Schema::table('wr_service_contract_extend_product_services', function (Blueprint $table) {
            $table->dropColumn('is_completed');
        });
        Schema::table('wr_service_contract_product_services', function (Blueprint $table) {
            $table->dropColumn('is_completed');
        });
    }
}
