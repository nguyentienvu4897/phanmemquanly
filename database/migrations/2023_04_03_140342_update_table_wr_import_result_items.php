<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWrImportResultItems extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_import_result_items', function (Blueprint $table) {
            $table->string('unit_name')->nullable();
            $table->bigInteger('unit_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_import_result_items', function (Blueprint $table) {
            $table->dropColumn('unit_id');
            $table->dropColumn('unit_name');
        });
    }
}
