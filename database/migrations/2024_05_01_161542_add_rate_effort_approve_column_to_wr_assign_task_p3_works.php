<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRateEffortApproveColumnToWrAssignTaskP3Works extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_assign_task_p3_works', function (Blueprint $table) {
            $table->decimal('rate_effort_approve', 8, 2)->after('rate_effort');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_assign_task_p3_works', function (Blueprint $table) {
            $table->dropColumn('rate_effort_approve');
        });
    }
}
