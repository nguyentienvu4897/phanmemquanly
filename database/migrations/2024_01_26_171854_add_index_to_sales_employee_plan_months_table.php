<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexToSalesEmployeePlanMonthsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sales_employee_plan_months', function (Blueprint $table) {
            $table->index('month');
            $table->index('year');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sales_employee_plan_months', function (Blueprint $table) {
            $table->dropIndex(['month']);
            $table->dropIndex(['year']);
        });
    }
}
