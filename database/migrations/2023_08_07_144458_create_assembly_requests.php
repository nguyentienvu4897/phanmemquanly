<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssemblyRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assembly_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->unique();
            $table->bigInteger('customer_id');
            $table->string('customer_code');
            $table->string('customer_name');
            $table->string('customer_address')->nullable();
            $table->bigInteger('customer_contact_id')->nullable();
            $table->bigInteger('customer_contact_name')->nullable();
            $table->bigInteger('customer_contact_phones')->nullable();
            $table->bigInteger('firm_contract_id');
            $table->string('firm_contract_code')->nullable();
            $table->bigInteger('exportable_id');
            $table->string('exportable_code');
            $table->string('exportable_type');
            $table->dateTime('date_expected');
            $table->string('delivery_place')->nullable();
            $table->string('note')->nullable();
            $table->tinyInteger('status');
            $table->bigInteger('department_reception_id');
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->bigInteger('company_id');
            $table->bigInteger('department_id');
            $table->timestamps();
        });

        Schema::create('assembly_request_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('assembly_request_id');
            $table->string('product_code');
            $table->bigInteger('product_id');
            $table->string('product_name');
            $table->string('model_name');
            $table->bigInteger('model_id');
            $table->bigInteger('unit_id');
            $table->string('unit_name');
            $table->float('unit_coefficient')->default(1);
            $table->float('qty', 12, 2)->default(0);
            $table->bigInteger('brand_id');
            $table->string('brand_name')->nullable();
            $table->tinyInteger('need')->default(0);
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
        Schema::dropIfExists('assembly_requests');
        Schema::dropIfExists('assembly_request_details');
    }
}
