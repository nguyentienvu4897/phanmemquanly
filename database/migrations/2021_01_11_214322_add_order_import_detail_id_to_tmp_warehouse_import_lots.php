<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOrderImportDetailIdToTmpWarehouseImportLots extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tmp_warehouse_import_lots', function (Blueprint $table) {
            $table->unsignedBigInteger('order_import_detail_id')->nullable();
            $table->foreign('order_import_detail_id', 'twil_oirpd')->references('id')->on('order_import_request_product_details');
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
            $table->dropForeign('twil_oirpd');
            $table->dropColumn('order_import_detail_id');
        });
    }
}
