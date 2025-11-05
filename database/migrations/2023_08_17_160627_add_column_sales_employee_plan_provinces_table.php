<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnSalesEmployeePlanProvincesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sales_employee_plan_provinces', function (Blueprint $table) {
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
