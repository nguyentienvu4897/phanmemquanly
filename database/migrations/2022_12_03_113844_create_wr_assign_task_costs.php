<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWrAssignTaskCosts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_assign_task_costs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('wr_assign_task_id');
            $table->bigInteger('cost_id');
            $table->string('cost_name');
            $table->float('total_price', 16, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('wr_assign_task_costs');
    }
}
