<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRuleInlandToWarehouseImportRequestDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_import_request_details', function (Blueprint $table) {
            $table->unsignedBigInteger('rule_inland_notify_detail_id')->nullable();
            $table->foreign('rule_inland_notify_detail_id', 'wird_ripanpd')->references('id')->on('rule_inland_product_arrived_notify_product_details');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_import_request_details', function (Blueprint $table) {
            $table->dropForeign('wird_ripanpd');
            $table->dropColumn('inland_notify_detail_id');
        });
    }
}
