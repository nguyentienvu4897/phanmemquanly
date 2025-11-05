<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddWrServiceContractIdToWrServiceContractExtendProductServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_contract_extend_product_services', function (Blueprint $table) {
            $table->integer('wr_service_contract_id')->after('id');
        });

        Schema::table('wr_service_contract_extend_product_service_items', function (Blueprint $table) {
            $table->integer('wr_service_contract_id')->after('id');
            $table->renameColumn('wr_service_quotation_extend_product_service_id', 'wr_service_contract_extend_product_service_id');
        });



    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_service_contract_extend_product_services', function (Blueprint $table) {
            $table->dropColumn('wr_service_contract_id');
        });

        Schema::table('wr_service_contract_extend_product_service_items', function (Blueprint $table) {
            $table->dropColumn('wr_service_contract_id');
            $table->renameColumn('wr_service_contract_extend_product_service_id', 'wr_service_quotation_extend_product_service_id');
        });
    }
}
