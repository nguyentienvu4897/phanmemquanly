<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnSalesEmployeePlanCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sales_employee_plan_customers', function (Blueprint $table) {
            $table->string('customer_contact')->nullable();
            $table->integer('settlement_standard_value')->nullable();
            $table->integer('service_quantity')->nullable();
            $table->integer('service_quantity_value')->nullable();
            $table->integer('service_standard_sale')->nullable();
            $table->integer('order_quantity')->nullable()->change();
            $table->integer('order_quantity_value')->nullable()->change();
            $table->integer('standard_sale')->nullable()->change();
            $table->integer('total_quantity')->nullable();
            $table->integer('total_quantity_value')->nullable();
            $table->integer('total_standard_sale')->nullable();
            $table->integer('b_settlement_standard_value')->nullable();
            $table->integer('b_service_quantity')->nullable();
            $table->integer('b_service_quantity_value')->nullable();
            $table->integer('b_service_standard_sale')->nullable();
            $table->integer('b_order_quantity')->nullable();
            $table->integer('b_order_quantity_value')->nullable();
            $table->integer('b_standard_sale')->nullable();
            $table->integer('b_total_quantity')->nullable();
            $table->integer('b_total_quantity_value')->nullable();
            $table->integer('b_total_standard_sale')->nullable();
            $table->integer('t_settlement_standard_value')->nullable();
            $table->integer('t_service_quantity')->nullable();
            $table->integer('t_service_quantity_value')->nullable();
            $table->integer('t_service_standard_sale')->nullable();
            $table->integer('t_order_quantity')->nullable();
            $table->integer('t_order_quantity_value')->nullable();
            $table->integer('t_standard_sale')->nullable();
            $table->integer('t_total_quantity')->nullable();
            $table->integer('t_total_quantity_value')->nullable();
            $table->integer('t_total_standard_sale')->nullable();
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
