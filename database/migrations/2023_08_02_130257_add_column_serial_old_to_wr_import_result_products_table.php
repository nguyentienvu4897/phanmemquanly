<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnSerialOldToWrImportResultProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_import_result_products', function (Blueprint $table) {
            $table->string('serial_old', 225)->nullable()->after('serial');
        });

        Schema::table('wr_assign_task_products', function (Blueprint $table) {
            $table->string('serial_old', 225)->nullable()->after('serial');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wwr_import_result_products', function (Blueprint $table) {
            //
        });
    }
}
