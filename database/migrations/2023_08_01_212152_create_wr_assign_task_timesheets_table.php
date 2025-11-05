<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWrAssignTaskTimesheetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_assign_task_timesheets', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('wr_assign_task_id');
            $table->date('day');
            $table->time('checkin')->nullable();
            $table->time('checkout')->nullable();
            $table->time('checkin_actual')->nullable();
            $table->time('checkout_actual')->nullable();
            $table->decimal('time', 4, 1)->nullable();
            $table->decimal('time_actual', 4, 1)->nullable();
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
        Schema::dropIfExists('wr_assign_task_timesheets');
    }
}
