<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAccountingToDepartments extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('departments', function (Blueprint $table) {
            $table->decimal('month_department_percent', 5, 2)->default(0);
            $table->decimal('month_department_lead_percent', 5, 2)->default(0);
            $table->decimal('month_part_lead_percent', 5, 2)->default(0);
            $table->decimal('department_year_reward_percent', 5, 2)->default(0);
            $table->decimal('part_year_reward_percent', 5, 2)->default(0);
            $table->decimal('exceed_quota_percent', 5, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('departments', function (Blueprint $table) {
            $table->dropColumn('month_department_percent');
            $table->dropColumn('month_department_lead_percent');
            $table->dropColumn('month_part_lead_percent');
            $table->dropColumn('department_year_reward_percent');
            $table->dropColumn('part_year_reward_percent');
            $table->dropColumn('exceed_quota_percent');
        });
    }
}
