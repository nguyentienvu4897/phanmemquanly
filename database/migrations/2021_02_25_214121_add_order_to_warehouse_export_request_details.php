<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOrderToWarehouseExportRequestDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_export_request_details', function (Blueprint $table) {
            $table->unsignedBigInteger('order_import_detail_id')->nullable();
            $table->foreign('order_import_detail_id', 'werd_oirpd')->references('id')->on('order_import_request_product_details');
            $table->unsignedBigInteger('inland_notify_detail_id')->nullable();
            $table->foreign('inland_notify_detail_id', 'werd_ipanpd')->references('id')->on('inland_product_arrived_notify_product_details');
            $table->unsignedBigInteger('rule_inland_notify_detail_id')->nullable();
            $table->foreign('rule_inland_notify_detail_id', 'werd_ripanpd')->references('id')->on('rule_inland_product_arrived_notify_product_details');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_export_request_details', function (Blueprint $table) {
            $table->dropForeign('werd_oirpd');
            $table->dropColumn('order_import_detail_id');
            $table->dropForeign('werd_ipanpd');
            $table->dropColumn('inland_notify_detail_id');
            $table->dropForeign('werd_ripanpd');
            $table->dropColumn('inland_notify_detail_id');
        });
    }
}
