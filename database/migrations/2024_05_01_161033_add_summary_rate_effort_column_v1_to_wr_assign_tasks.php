<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSummaryRateEffortColumnV1ToWrAssignTasks extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_assign_tasks', function (Blueprint $table) {
            $table->decimal('sum_amount_rate_effort_sub_approve', 8, 2)->after('sum_amount_rate_effort_result');
            $table->decimal('sum_amount_rate_effort_sub_result', 8, 2)->after('sum_amount_rate_effort_sub_approve');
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
            $table->dropColumn('sum_amount_rate_effort_sub_approve');
            $table->dropColumn('sum_amount_rate_effort_sub_result');
        });
    }
}
