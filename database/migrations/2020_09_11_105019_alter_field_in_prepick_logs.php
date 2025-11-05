<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterFieldInPrepickLogs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('prepick_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('tmp_prepick_change_id')->nullable();
            $table->foreign('tmp_prepick_change_id')->references('id')->on('tmp_prepick_change_details');
            $table->dropForeign(['product_export_detail_id']);
            $table->dropColumn('product_export_detail_id');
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
            $table->unsignedBigInteger('product_export_detail_id')->nullable();
            $table->foreign('product_export_detail_id')->references('id')->on('product_export_details');
            $table->dropForeign(['tmp_prepick_change_id']);
            $table->dropColumn('tmp_prepick_change_id');
        });
    }
}
