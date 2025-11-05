<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldIsExportImportDirect extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('accounting_warehouses', function (Blueprint $table) {
            $table->tinyInteger('is_import_export_direct')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('accounting_warehouses', function (Blueprint $table) {
            $table->dropColumn('is_import_export_direct');
        });
    }
}
