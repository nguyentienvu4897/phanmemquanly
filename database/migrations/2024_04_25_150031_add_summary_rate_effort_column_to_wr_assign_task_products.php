<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSummaryRateEffortColumnToWrAssignTaskProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_assign_task_products', function (Blueprint $table) {
            $table->decimal('rate_effort_approve', 8, 2)->after('rate_effort');
            $table->decimal('rate_effort_result', 8, 2)->after('rate_effort_approve');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_assign_task_products', function (Blueprint $table) {
            $table->dropColumn('rate_effort_approve');
            $table->dropColumn('rate_effort_result');
        });
    }
}
