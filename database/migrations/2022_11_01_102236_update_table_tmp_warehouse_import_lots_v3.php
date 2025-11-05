<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableTmpWarehouseImportLotsV3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tmp_warehouse_import_lots', function (Blueprint $table) {
            $table->bigInteger('product_import_request_detail_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tmp_warehouse_import_lots', function (Blueprint $table) {
            $table->dropColumn('product_import_request_detail_id');
        });
    }
}
