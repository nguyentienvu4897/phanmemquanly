<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToWarrantyRequestProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warranty_request_products', function (Blueprint $table) {
            $table->unsignedBigInteger('base_product_id')->nullable();
            $table->unsignedBigInteger('handover_acceptance_record_product_serial_id')->nullable();
            $table->foreign('base_product_id')->references('id')->on('products');
            $table->foreign('handover_acceptance_record_product_serial_id', 'harps_id')->references('id')->on('handover_acceptance_record_product_serials');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warranty_request_products', function (Blueprint $table) {
            $table->dropForeign(['base_product_id']);
            $table->dropForeign(['harps_id']);
            $table->dropColumn('base_product_id');
            $table->dropColumn('handover_acceptance_record_product_serial_id');
        });
    }
}
