<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldSalesDepartmentPlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sales_department_plans', function (Blueprint $table) {
            $table->bigInteger('sales_company_plan_id')->nullable();
            $table->integer('settlement_standard_value')->nullable();
            $table->integer('number_customer_common')->nullable();
            $table->integer('service_quantity')->nullable();
            $table->integer('service_quantity_value')->nullable();
            $table->integer('service_standard_sale')->nullable();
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
