<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterProductPrepickRequestDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_prepick_request_details', function (Blueprint $table) {
            $table->unsignedBigInteger('model_id');
            $table->foreign('model_id')->references('id')->on('product_models');
            $table->dropColumn('contract_qty');
            $table->dropColumn('max_qty');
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
        Schema::table('product_prepick_request_details', function (Blueprint $table) {
            $table->dropForeign(['model_id']);
            $table->dropColumn('model_id');
            $table->integer('contract_qty');
            $table->integer('max_qty');
            $table->renameColumn('qty', 'quantity');
            $table->renameColumn('product_name', 'name');
            $table->renameColumn('model_name', 'model');
            $table->dropColumn('brand_name');
            $table->dropColumn('unit_name');
        });
    }
}
