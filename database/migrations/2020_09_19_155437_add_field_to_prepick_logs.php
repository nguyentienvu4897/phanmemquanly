<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldToPrepickLogs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('prepick_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('inland_product_allocation_detail_id')->nullable();
            $table->foreign('inland_product_allocation_detail_id')->references('id')->on('inland_product_allocation_details');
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
            $table->dropForeign(['inland_product_allocation_detail_id']);
            $table->dropColumn('inland_product_allocation_detail_id');
        });
    }
}
