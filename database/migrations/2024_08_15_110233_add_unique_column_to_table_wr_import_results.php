<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUniqueColumnToTableWrImportResults extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Schema::table('wr_import_results', function (Blueprint $table) {
        //     $table->unique('wr_assign_task_id');
        // });
        // Schema::table('wr_assign_tasks', function (Blueprint $table) {
        //     $table->unique('parent_id');
        // });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Schema::table('wr_import_results', function (Blueprint $table) {
        //     $table->dropUnique('wr_assign_task_id');
        // });
        // Schema::table('wr_assign_tasks', function (Blueprint $table) {
        //     $table->dropUnique('parent_id');
        // });
    }
}
