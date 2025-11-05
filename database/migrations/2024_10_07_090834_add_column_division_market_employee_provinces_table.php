<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnDivisionMarketEmployeeProvincesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('division_market_employee_provinces', function (Blueprint $table) {
            $table->text('vehicleManufacts')->nullable();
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
            $table->dropColumn('vehicleManufacts');
        });
    }
}
