<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldToOrderImportContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_import_contracts', function (Blueprint $table) {
            $table->unsignedBigInteger('product_import_request_id')->nullable();
            $table->foreign('product_import_request_id')->references('id')->on('product_import_requests');
            $table->unsignedBigInteger('product_import_id')->nullable();
            $table->foreign('product_import_id')->references('id')->on('product_imports');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_import_contracts', function (Blueprint $table) {
            $table->dropForeign(['product_import_request_id']);
            $table->dropColumn('product_import_request_id');
            $table->dropForeign(['product_import_id']);
            $table->dropColumn('product_import_id');
        });
    }
}
