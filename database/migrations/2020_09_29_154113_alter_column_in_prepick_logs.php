<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterColumnInPrepickLogs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('prepick_logs', function (Blueprint $table) {
            $table->dropForeign(['tmp_prepick_change_id']);
            $table->dropColumn('tmp_prepick_change_id');
            $table->unsignedBigInteger('product_export_detail_id');
            $table->foreign('product_export_detail_id')->references('id')->on('product_export_details');
            $table->integer('qty_before');
            $table->integer('change');
            $table->integer('qty_after');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('prepick_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('tmp_prepick_change_id');
            $table->foreign('tmp_prepick_change_id')->references('id')->on('tmp_prepick_change_details');
            $table->dropForeign(['product_export_details']);
            $table->dropColumn('product_export_details');
            $table->dropColumn('qty_before');
            $table->dropColumn('change');
            $table->dropColumn('qty_after');
        });
    }
}
