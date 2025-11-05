<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMarketEmployeePlanCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('market_employee_plan_customers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('market_employee_plan_id');
            $table->bigInteger('market_employee_plan_month_id')->nullable();
            $table->bigInteger('market_employee_plan_province_id')->nullable();
            $table->bigInteger('customer_id')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('customer_code')->nullable();
            $table->integer('product_order_quantity')->nullable();
            $table->integer('product_order_quantity_value')->nullable();
            $table->integer('service_order_quantity')->nullable();
            $table->integer('service_order_quantity_value')->nullable();
            $table->integer('total_order_quantity')->nullable();
            $table->integer('total_order_quantity_value');
            $table->integer('b_product_order_quantity')->nullable();
            $table->integer('b_product_order_quantity_value')->nullable();
            $table->integer('b_service_order_quantity')->nullable();
            $table->integer('b_service_order_quantity_value')->nullable();
            $table->integer('b_total_order_quantity')->nullable();
            $table->integer('b_total_order_quantity_value');
            $table->string('customer_contract')->nullable();
            $table->string('customer_type')->nullable();
            $table->string('type_code')->nullable();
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
        Schema::dropIfExists('market_employee_plan_customers');
    }
}
