<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBusinessTargetDepartmentDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('business_target_department_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('business_target_company_id')->nullable();
            $table->bigInteger('business_target_department_group_id')->nullable();
            $table->bigInteger('business_target_province_id')->nullable();
            $table->bigInteger('business_target_department_id')->nullable();
            $table->bigInteger('customer_id')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('customer_code')->nullable();
            $table->decimal('corporate_product_quantity_value', 16, 2)->nullable();
            $table->decimal('corporate_service_quantity_value', 16, 2)->nullable();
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
        Schema::dropIfExists('business_target_department_details');
    }
}
