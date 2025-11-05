<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddApprovedTotalPriceFuelToAssignBusinessEmployeeDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assign_business_employee_details', function (Blueprint $table) {
            $table->decimal('approved_total_price_fuel',16,2)->after('total_price_fuel')->nullable();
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
