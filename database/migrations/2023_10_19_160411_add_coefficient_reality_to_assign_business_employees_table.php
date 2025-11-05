<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCoefficientRealityToAssignBusinessEmployeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assign_business_employees', function (Blueprint $table) {
            $table->decimal('coefficient_reality', 16)->after('work_coefficient')->nullable();
            $table->decimal('coefficient_satisfy', 16)->after('coefficient_reality')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('assign_business_employees', function (Blueprint $table) {
            //
        });
    }
}
