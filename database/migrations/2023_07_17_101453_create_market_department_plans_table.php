<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMarketDepartmentPlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('market_department_plans', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('market_company_plan_id')->nullable();
            $table->string('code')->nullable();
            $table->integer('year');
            $table->integer('product_order_quantity');
            $table->integer('product_order_quantity_value');
            $table->integer('service_order_quantity');
            $table->integer('service_order_quantity_value');
            $table->integer('total_order_quantity');
            $table->integer('total_order_quantity_value');
            $table->integer('number_employee_old')->nullable();
            $table->integer('number_employee_new')->nullable();
            $table->integer('number_customer_old')->nullable();
            $table->integer('number_customer_new')->nullable();
            $table->integer('number_customer_common')->nullable();
            $table->integer('number_province')->nullable();
            $table->bigInteger('employee_id')->nullable();
            $table->tinyInteger('status');
            $table->string('approver_comment')->nullable();
            $table->bigInteger('created_by');
            $table->bigInteger('company_id')->nullable();
            $table->bigInteger('department_id')->nullable();
            $table->bigInteger('part_id')->nullable();
            $table->bigInteger('approved_by')->nullable();
            $table->dateTime('received_time')->nullable();
            $table->dateTime('approved_time')->nullable();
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
        Schema::dropIfExists('market_department_plans');
    }
}
