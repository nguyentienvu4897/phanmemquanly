<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWrAssignTaskCostsV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_assign_task_costs', function (Blueprint $table) {
            $table->string('note_import_result')->nullable();
            $table->string('note_approve_result')->nullable();
            $table->string('approve_price')->default(0)->after('suggest_price');
            $table->string('attachment')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_assign_task_costs', function (Blueprint $table) {
            $table->dropColumn('note_approve_result');
            $table->dropColumn('note_import_result');
            $table->dropColumn('attachment');
            $table->dropColumn('approve_price');
        });
    }
}
