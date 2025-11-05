<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesEmployeePlanMonthsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sales_employee_plan_months', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('sale_employee_plan_id');
            $table->integer('month');
            $table->integer('year');
            $table->date('date_plan');
            $table->integer('order_quantity');
            $table->integer('order_quantity_value');
            $table->integer('standard_sale');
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
        Schema::dropIfExists('sales_employee_plan_months');
    }
}
