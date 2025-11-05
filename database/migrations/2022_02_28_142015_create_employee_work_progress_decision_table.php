<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeeWorkProgressDecisionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employee_work_progress_decisions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('tv_position')->nullable();
            $table->date('tv_sign_day')->nullable();
            $table->string('receive_position')->nullable();
            $table->date('receive_sign_day')->nullable();
            $table->string('transfer_position')->nullable();
            $table->date('transfer_sign_day')->nullable();
            $table->string('appoint_position')->nullable();
            $table->date('appoint_sign_day')->nullable();
            $table->string('dismissed_position')->nullable();
            $table->date('dismissed_sign_day')->nullable();
            $table->string('remunerative')->nullable();
            $table->string('discipline')->nullable();
            $table->string('salary_adjustments')->nullable();
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('employee_info_id')->nullable();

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
        Schema::dropIfExists('employee_work_progress_decision');
    }
}
