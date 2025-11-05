<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateAssignBusinessEmployeeDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assign_business_employees', function (Blueprint $table) {
            $table->dropColumn('road_id');
            $table->dropColumn('is_road_enter');
            $table->dropColumn('road_name');
            $table->dropColumn('type_car');
            $table->dropColumn('transport_type_id');
            $table->dropColumn('license_plates');
            $table->dropColumn('license_plate_id');
            $table->dropColumn('km');
            $table->dropColumn('norm_fuel');
            $table->dropColumn('ticket_price');
            $table->dropColumn('cost_trip');
            $table->dropColumn('is_2_way');
            $table->dropColumn('note');
        });

        Schema::create('assign_business_employee_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('assign_business_employee_id');
            $table->integer('road_id')->nullable();
            $table->tinyInteger('is_road_enter')->default(0);
            $table->string('road_name')->nullable();
            $table->tinyInteger('type_car')->nullable();
            $table->integer('transport_type_id')->nullable();
            $table->string('license_plates')->nullable();
            $table->integer('license_plate_id')->nullable();
            $table->integer('km')->nullable();
            $table->decimal('norm_fuel',16)->nullable();
            $table->decimal('price_fuel',16)->nullable();
            $table->decimal('total_price_fuel',16)->nullable();
            $table->decimal('ticket_price',16)->nullable();
            $table->decimal('approved_ticket_price',16)->nullable();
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
        //
    }
}
