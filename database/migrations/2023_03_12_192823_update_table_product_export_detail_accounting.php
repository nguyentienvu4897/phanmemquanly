<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductExportDetailAccounting extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_export_detail_accounting', function (Blueprint $table) {
            $table->float('export_from_prepick', 12, 2)->default(0);
            $table->float('export_from_stock', 12, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_export_detail_accounting', function (Blueprint $table) {
            $table->dropColumn('export_from_prepick');
            $table->dropColumn('export_from_stock');
        });
    }
}
