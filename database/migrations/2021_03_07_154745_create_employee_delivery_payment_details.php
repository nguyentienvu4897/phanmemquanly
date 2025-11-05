<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeeDeliveryPaymentDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employee_delivery_payment_details', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('employee_delivery_payments');
            $table->boolean('approved')->nullable();

            $table->unsignedBigInteger('warehouse_export_id')->nullable();
            $table->foreign('warehouse_export_id')->references('id')->on('warehouse_exports');
            $table->unsignedBigInteger('warehouse_import_id')->nullable();
            $table->foreign('warehouse_import_id')->references('id')->on('warehouse_imports');

            $table->unsignedBigInteger('contract_id')->nullable();
            $table->foreign('contract_id')->references('id')->on('contracts');
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->foreign('customer_id')->references('id')->on('customers');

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
        Schema::dropIfExists('employee_delivery_payment_details');
    }
}
