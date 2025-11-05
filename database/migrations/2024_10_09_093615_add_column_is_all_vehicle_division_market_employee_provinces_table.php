<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnIsAllVehicleDivisionMarketEmployeeProvincesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('division_market_employee_provinces', function (Blueprint $table) {
            $table->tinyInteger('is_all_vehicle')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('division_market_employee_provinces', function (Blueprint $table) {
            $table->dropColumn('is_all_vehicle');
        });
    }
}
