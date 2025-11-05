<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMarketEmployeePlanMonthsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('market_employee_plan_months', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('market_employee_plan_id');
            $table->integer('month');
            $table->integer('year');
            $table->date('date_plan')->nullable();
            $table->integer('product_order_quantity')->nullable();
            $table->integer('product_order_quantity_value')->nullable();
            $table->integer('service_order_quantity')->nullable();
            $table->integer('service_order_quantity_value')->nullable();
            $table->integer('total_order_quantity')->nullable();
            $table->integer('total_order_quantity_value')->nullable();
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
        Schema::dropIfExists('market_employee_plan_months');
    }
}
