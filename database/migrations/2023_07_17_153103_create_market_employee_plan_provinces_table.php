<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMarketEmployeePlanProvincesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('market_employee_plan_provinces', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('market_employee_plan_id');
            $table->bigInteger('market_employee_plan_month_id')->nullable();
            $table->bigInteger('province_id');
            $table->string('province_name')->nullable();
            $table->integer('product_order_quantity')->nullable();
            $table->integer('product_order_quantity_value')->nullable();
            $table->integer('service_order_quantity')->nullable();
            $table->integer('service_order_quantity_value')->nullable();
            $table->integer('total_order_quantity')->nullable();
            $table->integer('total_order_quantity_value');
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
        Schema::dropIfExists('market_employee_plan_provinces');
    }
}
