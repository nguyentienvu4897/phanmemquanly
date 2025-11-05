<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWrAssignTaskCostsV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_assign_task_costs', function (Blueprint $table) {
            $table->float('real_price', 16, 2)->default(0);
            $table->float('suggest_price', 16, 2)->default(0);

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
            $table->dropColumn('real_price');
            $table->dropColumn('suggest_price');
        });
    }
}
