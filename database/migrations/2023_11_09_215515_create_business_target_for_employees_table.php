<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBusinessTargetForEmployeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('business_target_for_employees', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('business_target_for_department_id')->nullable();
            $table->bigInteger('business_target_for_province_id')->nullable();
            $table->bigInteger('employee_id')->nullable();
            $table->string('employee_name')->nullable();
            $table->string('employee_code')->nullable();
            $table->string('fullname')->nullable();
            $table->tinyInteger('type')->default(0)->nullable();
            $table->decimal('corporate_product_customer_number', 16, 2)->nullable();
            $table->decimal('corporate_product_quantity_value', 16, 2)->nullable();
            $table->decimal('corporate_service_customer_number', 16, 2)->nullable();
            $table->decimal('corporate_service_quantity_value', 16, 2)->nullable();
            $table->decimal('external_product_customer_number', 16, 2)->nullable();
            $table->decimal('external_product_quantity_value', 16, 2)->nullable();
            $table->decimal('external_service_customer_number', 16, 2)->nullable();
            $table->decimal('external_service_quantity_value', 16, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('business_target_for_employees');
    }
}
