<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExportableIdColumnToWrImportResultProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_import_result_products', function (Blueprint $table) {
            $table->unsignedBigInteger('exportable_id')->nullable();
            $table->string('exportable_code')->nullable();
            $table->string('exportable_type')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_import_result_products', function (Blueprint $table) {
            $table->dropColumn('exportable_id');
            $table->dropColumn('exportable_code');
            $table->dropColumn('exportable_type');
        });
    }
}
