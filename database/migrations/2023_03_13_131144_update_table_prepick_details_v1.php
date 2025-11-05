<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTablePrepickDetailsV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('prepick_details', function (Blueprint $table) {
            $table->bigInteger('product_id')->nullable();
            $table->bigInteger('warehouse_export_request_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('prepick_details', function (Blueprint $table) {
            $table->dropColumn('product_id');
            $table->dropColumn('warehouse_export_request_id');
        });
    }
}
