<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterProductExportRequestDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_export_request_details', function (Blueprint $table) {
            $table->dropForeign(['quotation_product_id']);
            $table->dropColumn('quotation_product_id');
            $table->unsignedBigInteger('model_id');
            $table->foreign('model_id')->references('id')->on('product_models');
            $table->dropColumn('max_qty');
            $table->dropColumn('contract_qty');
            $table->renameColumn('quantity', 'qty');
            $table->renameColumn('name', 'product_name');
            $table->renameColumn('model', 'model_name');
            $table->string('brand_name');
            $table->string('unit_name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_export_request_details', function (Blueprint $table) {
            $table->integer('quotation_product_id')->nullable();
            $table->foreign('quotation_product_id')->references('id')->on('quotation_products');
            $table->dropForeign(['model_id']);
            $table->dropColumn('model_id');
            $table->integer('max_qty');
            $table->integer('contract_qty');
            $table->renameColumn('qty', 'quantity');
            $table->renameColumn('product_name', 'name');
            $table->renameColumn('model_name', 'model');
            $table->dropColumn('brand_name');
            $table->dropColumn('unit_name');
        });
    }
}
