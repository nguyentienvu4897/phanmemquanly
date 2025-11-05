<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterWarehouseImportLots extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_import_lots', function (Blueprint $table) {
            $table->unsignedBigInteger('brand_id');
            $table->foreign('brand_id')->references('id')->on('brands');
            $table->string('brand_name');
            $table->renameColumn('product_code', 'code');
            $table->unsignedBigInteger('model_id');
            $table->foreign('model_id')->references('id')->on('product_models');
            $table->string('model_name');
            $table->integer('unit_coefficient');
            $table->integer('import_qty');
            $table->integer('remain_qty');
            $table->string('unit_name');
            $table->string('lot_number')->unique();
            $table->string('product_name');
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
            $table->dropForeign(['brand_id']);
            $table->dropColumn('brand_id');
            $table->dropColumn('brand_name');
            $table->dropForeign(['model_id']);
            $table->dropColumn('model_id');
            $table->dropColumn('model_name');
            $table->renameColumn('code', 'product_code');
            $table->dropColumn('unit_coefficient');
            $table->dropColumn('import_qty');
            $table->dropColumn('remain_qty');
            $table->dropColumn('unit_name');
            $table->dropColumn('lot_number');
            $table->dropColumn('product_name');
        });
    }
}
