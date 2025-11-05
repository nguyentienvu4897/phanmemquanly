<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangePriceSalesEmployeePlanCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sales_employee_plan_customers', function (Blueprint $table) {
            $table->decimal('settlement_standard_value', 16, 2)->nullable()->change();
            $table->decimal('service_quantity', 16, 2)->nullable()->change();
            $table->decimal('service_quantity_value', 16 ,2)->nullable()->change();
            $table->decimal('service_standard_sale', 16, 2)->nullable()->change();
            $table->decimal('order_quantity', 16, 2)->nullable()->change();
            $table->decimal('order_quantity_value', 16, 2)->nullable()->change();
            $table->decimal('standard_sale', 16, 2)->nullable()->change();
            $table->decimal('total_quantity', 16, 2)->nullable()->change();
            $table->decimal('total_quantity_value', 16, 2)->nullable()->change();
            $table->decimal('total_standard_sale', 16, 2)->nullable()->change();
            $table->decimal('t_settlement_standard_value', 16, 2)->nullable()->change();
            $table->decimal('t_service_quantity', 16, 2)->nullable()->change();
            $table->decimal('t_service_quantity_value', 16 ,2)->nullable()->change();
            $table->decimal('t_service_standard_sale', 16, 2)->nullable()->change();
            $table->decimal('t_order_quantity', 16, 2)->nullable()->change();
            $table->decimal('t_order_quantity_value', 16, 2)->nullable()->change();
            $table->decimal('t_standard_sale', 16, 2)->nullable()->change();
            $table->decimal('t_total_quantity', 16, 2)->nullable()->change();
            $table->decimal('t_total_quantity_value', 16, 2)->nullable()->change();
            $table->decimal('t_total_standard_sale', 16, 2)->nullable()->change();
            $table->decimal('b_settlement_standard_value', 16, 2)->nullable()->change();
            $table->decimal('b_service_quantity', 16, 2)->nullable()->change();
            $table->decimal('b_service_quantity_value', 16 ,2)->nullable()->change();
            $table->decimal('b_service_standard_sale', 16, 2)->nullable()->change();
            $table->decimal('b_order_quantity', 16, 2)->nullable()->change();
            $table->decimal('b_order_quantity_value', 16, 2)->nullable()->change();
            $table->decimal('b_standard_sale', 16, 2)->nullable()->change();
            $table->decimal('b_total_quantity', 16, 2)->nullable()->change();
            $table->decimal('b_total_quantity_value', 16, 2)->nullable()->change();
            $table->decimal('b_total_standard_sale', 16, 2)->nullable()->change();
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
