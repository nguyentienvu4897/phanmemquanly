<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssignBusinessEmployeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assign_business_employees', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('assign_business_id');
            $table->integer('employee_id');
            $table->tinyInteger('is_leader')->default(0);
            $table->integer('road_id')->nullable();
            $table->tinyInteger('is_road_enter')->default(0);
            $table->string('road_name')->nullable();
            $table->tinyInteger('type_car')->nullable();
            $table->integer('transport_type_id')->nullable();
            $table->string('license_plates')->nullable();
            $table->integer('license_plate_id')->nullable();
            $table->integer('km')->nullable();
            $table->decimal('norm_fuel',16)->nullable();
            $table->decimal('ticket_price',16)->nullable();
            $table->decimal('cost_trip',16)->nullable();
            $table->tinyInteger('is_2_way')->nullable();
            $table->string('note')->nullable();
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
        Schema::dropIfExists('assign_business_employees');
    }
}
