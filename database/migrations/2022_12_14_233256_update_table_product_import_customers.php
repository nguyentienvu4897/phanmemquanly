<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductImportCustomers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_import_detail_customers', function (Blueprint $table) {
            $table->bigInteger('inland_buy_contract_new_detail_id')->nullable();
            $table->bigInteger('inland_order_request_new_id')->nullable();
            $table->bigInteger('inland_product_arrived_new_detail_id')->nullable();
            $table->bigInteger('contract_detail2_id')->nullable()->change();
            $table->bigInteger('order_request2_id')->nullable()->change();
            $table->bigInteger('order_import_detail_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_import_detail_customers', function (Blueprint $table) {
            $table->dropColumn('inland_buy_contract_new_detail_id');
            $table->dropColumn('inland_order_request_new_id');
            $table->dropColumn('inland_product_arrived_new_detail_id');
            $table->bigInteger('contract_detail2_id')->change();
            $table->bigInteger('order_request2_id')->change();
            $table->bigInteger('order_import_detail_id')->change();
        });
    }
}
