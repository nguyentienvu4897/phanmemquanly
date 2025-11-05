<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableHandOverWorkDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hand_over_work_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('contractable_id');
            $table->string('contractable_type');
            $table->string('contractable_code')->nullable();
            $table->bigInteger('objectable_id');
            $table->string('objectable_type');
            $table->string('objectable_code')->nullable();
            $table->string('objectable_name')->nullable();
            $table->tinyInteger('method');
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
        Schema::dropIfExists('hand_over_work_details');
    }
}
