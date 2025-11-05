<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableModuleWrAssignTasks extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_assign_task_products', function (Blueprint $table) {
            $table->tinyInteger('is_completed')->default(0);
            $table->string('note_approve_result')->nullable();
            $table->string('note_import_result')->nullable();
        });
        Schema::table('wr_assign_task_product_services', function (Blueprint $table) {
            $table->tinyInteger('is_completed')->default(0);
            $table->string('note_approve_result')->nullable();
        });
        Schema::table('wr_assign_task_product_items', function (Blueprint $table) {
            $table->tinyInteger('is_completed')->default(0);
            $table->string('note_approve_result')->nullable();
        });
        Schema::table('wr_import_result_products', function (Blueprint $table) {
            $table->bigInteger('device_error_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_assign_tasks', function (Blueprint $table) {
            $table->dropColumn('is_completed');
            $table->dropColumn('note_approve_result');
            $table->dropColumn('note_import_result');
        });
        Schema::table('wr_assign_task_product_services', function (Blueprint $table) {
            $table->dropColumn('is_completed');
            $table->dropColumn('note_approve_result');
        });
        Schema::table('wr_assign_task_product_items', function (Blueprint $table) {
            $table->dropColumn('is_completed');
            $table->dropColumn('note_approve_result');
        });
        Schema::table('wr_import_result_products', function (Blueprint $table) {
            $table->bigInteger('device_error_id')->change();
        });
    }
}
