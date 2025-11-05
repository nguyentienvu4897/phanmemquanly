<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWrAssignP12Works extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_assign_task_p12_works', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('wr_assign_task_id');
            $table->bigInteger('employee_id');
            $table->string('employee_name')->nullable();
            $table->bigInteger('road_id');
            $table->bigInteger('transport_type_id');
            $table->float('rate_effort')->default(0);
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
        Schema::dropIfExists('wr_assign_task_p12_works');
    }
}
