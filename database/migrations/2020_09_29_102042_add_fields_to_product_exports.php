<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToProductExports extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_exports', function (Blueprint $table) {
            $table->unsignedBigInteger('product_export_request_id')->nullable();
            $table->foreign('product_export_request_id')->references('id')->on('product_export_requests');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_exports', function (Blueprint $table) {
            $table->dropForeign(['product_export_request_id']);
            $table->dropColumn('product_export_request_id');
        });
    }
}
