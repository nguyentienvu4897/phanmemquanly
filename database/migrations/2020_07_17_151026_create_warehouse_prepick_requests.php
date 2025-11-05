<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWarehousePrepickRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warehouse_prepick_requests', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->integer('type');
            $table->integer('status');
            $table->string('code')->unique();

            $table->unsignedBigInteger('product_prepick_request_id')->nullable();
            $table->foreign('product_prepick_request_id')->references('id')->on('product_prepick_requests');

            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('employees');
            $table->foreign('updated_by')->references('id')->on('employees');

            $table->unsignedBigInteger('approver_id')->nullable();
            $table->foreign('approver_id')->references('id')->on('employees');
            $table->dateTime('approved_time')->nullable();

            $table->unsignedBigInteger('customer_id')->nullable();
            $table->foreign('customer_id')->references('id')->on('customers');

            $table->integer('customer_type')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('customer_address')->nullable();
            $table->string('customer_mobile')->nullable();
            $table->string('customer_contact_name')->nullable();
            $table->string('contact_address')->nullable();

            $table->string('department')->nullable();
            $table->string('employee_phone')->nullable();
            $table->string('employee_email')->nullable();
            $table->string('note')->nullable();
            $table->string('gara_name')->nullable();

            $table->date('expire_date');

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
        Schema::dropIfExists('warehouse_prepick_requests');
    }
}
