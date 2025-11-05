<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWarrantyRepairHandleRequestProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warranty_repair_handle_request_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('product_id')->nullable();
            $table->unsignedBigInteger('device_error_id')->nullable();
            $table->unsignedBigInteger('action_id')->nullable();
            $table->foreign('product_id')->references('id')->on('products');
            $table->foreign('device_error_id')->references('id')->on('device_errors');
            $table->unsignedBigInteger('warranty_repair_handle_request_id');
            $table->foreign('warranty_repair_handle_request_id', 'wrrhq_p')->references('id')->on('warranty_repair_handle_requests');
            $table->string('product_name')->nullable();
            $table->unsignedBigInteger('brand_id')->nullable();
            $table->string('brand_name')->nullable();
            $table->string('handover_acceptance_record_code')->nullable();
            $table->unsignedBigInteger('model_id')->nullable();
            $table->string('model_name')->nullable();
            $table->string('product_type')->nullable();
            $table->string('product_type_name')->nullable();
            $table->string('request_description')->nullable();
            $table->string('serial')->nullable();
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->string('supplier_name')->nullable();
            $table->string('type')->nullable();
            $table->text('attachments')->nullable();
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
        Schema::dropIfExists('warranty_repair_handle_request_products');
    }
}
