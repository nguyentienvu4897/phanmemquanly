<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesEmployeePlanCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sales_employee_plan_customers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('sale_employee_plan_id');
            $table->bigInteger('sale_employee_plan_province_id');
            $table->bigInteger('sale_employee_plan_month_id')->nullable();
            $table->bigInteger('customer_id')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('customer_code')->nullable();
            $table->integer('order_quantity')->nullable();
            $table->integer('order_quantity_value')->nullable();
            $table->integer('standard_sale')->nullable();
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
        Schema::dropIfExists('sales_employee_plan_customers');
    }
}
