<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductExportDetailV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_export_details', function (Blueprint $table) {
            $table->float('inland_cost', 12, 2)->nullable();
            $table->float('total_inland_cost', 16, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_export_details', function (Blueprint $table) {
            $table->dropColumn('inland_cost');
            $table->dropColumn('total_inland_cost');
        });
    }
}
