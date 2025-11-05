<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWarrantyRepairHandleRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warranty_repair_handle_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('warranty_repair_request_id');
            $table->foreign('warranty_repair_request_id', 'wrrhwq_p')->references('id')->on('warranty_repair_requests');
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->string('code')->nullable();
            $table->string('customer_address')->nullable();
            $table->string('customer_mobile')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('customer_type')->nullable();
            $table->unsignedBigInteger('customer_contact_id')->nullable();
            $table->string('customer_contact_name')->nullable();
            $table->string('note')->nullable();
            $table->unsignedBigInteger('receiver_department_id')->nullable();
            $table->unsignedBigInteger('receiver_id')->nullable();
            $table->string('receiver_department_name')->nullable();
            $table->string('receiver_name')->nullable();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->integer('status');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('employees');
            $table->foreign('updated_by')->references('id')->on('employees');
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
        Schema::dropIfExists('warranty_repair_handle_requests');
    }
}
