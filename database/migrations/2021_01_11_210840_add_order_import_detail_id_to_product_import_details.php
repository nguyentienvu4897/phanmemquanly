<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOrderImportDetailIdToProductImportDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_import_details', function (Blueprint $table) {
            $table->unsignedBigInteger('order_import_detail_id')->nullable();
            $table->foreign('order_import_detail_id', 'pid_oirpd')->references('id')->on('order_import_request_product_details');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_import_details', function (Blueprint $table) {
            $table->dropForeign('pid_oirpd');
            $table->dropColumn('order_import_detail_id');
        });
    }
}
