<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnIsManufacturerSalesEmployeePlanCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sales_employee_plan_customers', function (Blueprint $table) {
            $table->tinyInteger('is_manufacturer')->default(0)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sales_employee_plan_customers', function (Blueprint $table) {
            $table->dropColumn('is_manufacturer');
        });
    }
}
