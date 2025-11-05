<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRateEffortApproveColumnToWrAssignTaskRevenueCosts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_assign_task_revenue_costs', function (Blueprint $table) {
            $table->decimal('benefit_rate', 8, 2)->after('rate_effort')->default(1);
            $table->decimal('rate_effort_approve', 8, 2)->nullable()->after('benefit_rate');
            $table->decimal('rate_effort_result', 8, 2)->nullable()->after('rate_effort_approve');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_assign_task_revenue_costs', function (Blueprint $table) {
            $table->dropColumn('benefit_rate');
            $table->dropColumn('rate_effort_approve');
            $table->dropColumn('rate_effort_result');
        });
    }
}
