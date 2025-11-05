<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBenefitRateColumnToWrAssignTaskProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_assign_task_products', function (Blueprint $table) {
            $table->decimal('benefit_rate', 8, 2)->after('rate_effort');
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
            $table->dropColumn('benefit_rate');
        });
    }
}
