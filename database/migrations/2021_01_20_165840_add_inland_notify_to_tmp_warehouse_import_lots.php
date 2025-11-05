<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddInlandNotifyToTmpWarehouseImportLots extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tmp_warehouse_import_lots', function (Blueprint $table) {
            $table->unsignedBigInteger('inland_notify_detail_id')->nullable();
            $table->foreign('inland_notify_detail_id', 'twil_ipanpd')->references('id')->on('inland_product_arrived_notify_product_details');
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
            $table->dropForeign('twil_ipanpd');
            $table->dropColumn('inland_notify_detail_id');
        });
    }
}
