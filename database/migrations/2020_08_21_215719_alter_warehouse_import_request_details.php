<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterWarehouseImportRequestDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_import_request_details', function (Blueprint $table) {
            $table->unsignedBigInteger('brand_id');
            $table->foreign('brand_id')->references('id')->on('brands');
            $table->string('brand_name');
            $table->renameColumn('product_code', 'code');
            $table->unsignedBigInteger('model_id');
            $table->foreign('model_id')->references('id')->on('product_models');
            $table->string('model_name');
            $table->dropColumn('request_qty');
            $table->dropForeign(['parent_id']);
            $table->foreign('parent_id')->references('id')->on('warehouse_import_requests');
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
            $table->dropForeign(['brand_id']);
            $table->dropColumn('brand_id');
            $table->dropColumn('brand_name');
            $table->dropForeign(['model_id']);
            $table->dropColumn('model_id');
            $table->dropColumn('model_name');
            $table->renameColumn('code', 'product_code');
            $table->integer('request_qty');
        });
    }
}
