<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWarrantyWorksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warranty_works', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('warranty_request_id')->nullable();
            $table->foreign('warranty_request_id')->references('id')->on('warranty_requests');
            $table->string('code')->unique()->nullable();
            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->string('customer_name');
            $table->string('customer_mobile')->nullable();
            $table->string('customer_address')->nullable();
            $table->text('description')->nullable();
            $table->text('note')->nullable();
            $table->dateTime('request_time')->nullable();
            $table->dateTime('approved_time')->nullable();
            $table->smallInteger('status')->default(1);
            $table->unsignedBigInteger('company_id')->nullable();
            $table->foreign('company_id')->references('id')->on('companies');
            $table->unsignedBigInteger('department_id')->nullable();
            $table->foreign('department_id')->references('id')->on('departments');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('employees');
            $table->foreign('updated_by')->references('id')->on('employees');
            $table->timestamps();
        });
        Schema::create('warranty_work_employees', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('warranty_work_id');
            $table->foreign('warranty_work_id')->references('id')->on('warranty_works');
            $table->unsignedBigInteger('employee_id');
            $table->foreign('employee_id')->references('id')->on('employees');
        });

        Schema::create('warranty_work_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('warranty_work_id');
            $table->foreign('warranty_work_id')->references('id')->on('warranty_works');
            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products');
            $table->string('product_name')->nullable();
            $table->string('product_code')->nullable();
            $table->string('model_name')->nullable();
            $table->string('contract_code')->nullable();
            $table->string('product_export_code')->nullable();
            $table->date('product_export_date')->nullable();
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
        Schema::dropIfExists('warranty_work_products');
        Schema::dropIfExists('warranty_work_employees');
        Schema::dropIfExists('warranty_works');
    }
}
