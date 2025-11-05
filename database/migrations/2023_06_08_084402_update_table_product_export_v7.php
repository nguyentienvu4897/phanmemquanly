<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductExportV7 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_export_details', function (Blueprint $table) {
            $table->float('export_from_hold', 12, 2)->default(0);
        });
        Schema::table('product_export_detail_accounting', function (Blueprint $table) {
            $table->float('export_from_hold', 12, 2)->default(0);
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
            $table->dropColumn('export_from_hold');
        });
        Schema::table('product_export_detail_accounting', function (Blueprint $table) {
            $table->dropColumn('export_from_hold');
        });
    }
}
