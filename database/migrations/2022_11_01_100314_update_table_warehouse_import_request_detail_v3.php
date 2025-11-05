<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWarehouseImportRequestDetailV3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_import_request_details', function (Blueprint $table) {
            $table->bigInteger('product_import_request_detail_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_import_request_details', function (Blueprint $table) {
            $table->dropColumn('product_import_request_detail_id');
        });
    }
}
