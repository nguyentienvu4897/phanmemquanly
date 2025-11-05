<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSplitExportRequestToProductExports extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_exports', function (Blueprint $table) {
            $table->unsignedBigInteger('split_export_request_id')->nullable();
            $table->foreign('split_export_request_id', 'ser_pe')->references('id')->on('split_export_requests');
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
            $table->dropForeign('ser_pe');
            $table->dropColumn('split_export_request_id');
        });
    }
}
