<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRoadTravelAllowanceToAssignBusinessEmployeeDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assign_business_employee_details', function (Blueprint $table) {
            $table->decimal('road_travel_allowance')->after('is_2_way')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('assign_business_employee_details', function (Blueprint $table) {
            //
        });
    }
}
