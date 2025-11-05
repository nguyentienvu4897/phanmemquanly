<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableHandOverWorkDetailEmployees extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hand_over_work_detail_employees', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('hand_over_work_id');
            $table->bigInteger('hand_over_work_detail_id');
            $table->bigInteger('receiver_id')->nullable();
            $table->bigInteger('department_receiver_id')->nullable();
            $table->float('department_percent', 8, 2)->nullable();
            $table->float('employee_percent', 8, 2)->nullable();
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
        Schema::dropIfExists('hand_over_detail_employees');
    }
}
