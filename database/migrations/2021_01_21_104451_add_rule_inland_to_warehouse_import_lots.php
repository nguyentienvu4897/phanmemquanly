<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRuleInlandToWarehouseImportLots extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_import_lots', function (Blueprint $table) {
            $table->unsignedBigInteger('rule_inland_notify_detail_id')->nullable();
            $table->foreign('rule_inland_notify_detail_id', 'wil_ripanpd')->references('id')->on('rule_inland_product_arrived_notify_product_details');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_import_lots', function (Blueprint $table) {
            $table->dropForeign('wil_ripanpd');
            $table->dropColumn('inland_notify_detail_id');
        });
    }
}
