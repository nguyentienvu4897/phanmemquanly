<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWarehouseExportRequestTabProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_export_request_tab_products', function (Blueprint $table) {
            $table->bigInteger('firm_contract_tab_combo_product_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_export_tab_products', function (Blueprint $table) {
            $table->dropColumn('firm_contract_tab_combo_product_id');
        });
    }
}
