<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWarehouseImportRequestV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_import_requests', function (Blueprint $table) {
            $table->bigInteger('wr_service_contract_id')->nullable();
        });
        Schema::table('warehouse_imports', function (Blueprint $table) {
            $table->bigInteger('wr_service_contract_id')->nullable();
        });
        Schema::table('product_imports', function (Blueprint $table) {
            $table->bigInteger('wr_service_contract_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_import_requests', function (Blueprint $table) {
            $table->dropColumn('wr_service_contract_id');
        });
        Schema::table('warehouse_imports', function (Blueprint $table) {
            $table->dropColumn('wr_service_contract_id');
        });
        Schema::table('product_imports', function (Blueprint $table) {
            $table->dropColumn('wr_service_contract_id');
        });
    }
}
