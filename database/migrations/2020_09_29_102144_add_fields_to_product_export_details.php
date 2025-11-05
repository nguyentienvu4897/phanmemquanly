<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToProductExportDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_export_details', function (Blueprint $table) {
            $table->decimal('price', 16, 2)->nullable();
            $table->decimal('export_price', 16, 2)->nullable();
            $table->integer('unit_coefficient');
            $table->unsignedBigInteger('base_unit_id');
            $table->foreign('base_unit_id')->references('id')->on('units');
            $table->string('base_unit_name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_export_details', function (Blueprint $table) {
            $table->dropColumn('price');
            $table->dropColumn('export_price');
            $table->dropColumn('unit_coefficient');
            $table->dropForeign(['base_unit_id']);
            $table->dropColumn('base_unit_id');
            $table->dropColumn('base_unit_name');
        });
    }
}
