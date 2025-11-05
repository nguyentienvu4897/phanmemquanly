<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddServiceContractToTmpWarehouseExportLots extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tmp_warehouse_export_lots', function (Blueprint $table) {
            $table->unsignedBigInteger('service_contract_item_product_id')->nullable();
            $table->foreign('service_contract_item_product_id', 'twel_scip')->references('id')->on('service_contract_item_products');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tmp_warehouse_export_lots', function (Blueprint $table) {
            $table->dropForeign('twel_scip');
            $table->dropColumn('service_contract_item_product_id');
        });
    }
}
