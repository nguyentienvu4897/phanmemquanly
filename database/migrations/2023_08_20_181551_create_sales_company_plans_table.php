<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesCompanyPlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sales_company_plans', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->nullable();
            $table->integer('year');
            $table->integer('settlement_standard_value')->nullable();
            $table->integer('service_quantity')->nullable();
            $table->integer('service_quantity_value')->nullable();
            $table->integer('service_standard_sale')->nullable();
            $table->integer('order_quantity')->nullable();
            $table->integer('order_quantity_value')->nullable();
            $table->integer('standard_sale')->nullable();
            $table->integer('total_quantity')->nullable();
            $table->integer('total_quantity_value')->nullable();
            $table->integer('total_standard_sale')->nullable();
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
        Schema::dropIfExists('sales_company_plans');
    }
}
