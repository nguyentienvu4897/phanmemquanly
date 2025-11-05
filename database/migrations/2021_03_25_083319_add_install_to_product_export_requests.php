<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddInstallToProductExportRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_export_requests', function (Blueprint $table) {
            $table->integer('install_status')->nullable();
            $table->boolean('need_install')->default(0);
            $table->unsignedBigInteger('install_request_id')->nullable();
            $table->foreign('install_request_id')->references('id')->on('install_requests');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_export_requests', function (Blueprint $table) {
            $table->dropColumn('install_status');
            $table->dropColumn('need_install');
            $table->dropForeign(['install_request_id']);
            $table->dropColumn('install_request_id');
        });
    }
}
