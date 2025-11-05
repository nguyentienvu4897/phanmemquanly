<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangePriceSalesEmployeePlanProvincesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sales_employee_plan_provinces', function (Blueprint $table) {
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
