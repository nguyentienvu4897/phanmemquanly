<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWrAccountingServiceRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_accounting_service_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->unique();
            $table->unsignedBigInteger('wr_service_contract_id');
            $table->unsignedBigInteger('customer_id');
            $table->string('customer_name')->nullable();
            $table->tinyInteger('status');
            $table->unsignedInteger('company_id');
            $table->unsignedBigInteger('department_id');
            $table->unsignedBigInteger('created_by');
            $table->text('total_service')->nullable();
            $table->text('total_cost')->nullable();
            $table->timestamps();
        });

        Schema::create('wr_accounting_service_request_costs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('wr_accounting_service_request_id');
            $table->bigInteger('cost_id')->nullable();
            $table->string('cost_name')->nullable();
            $table->float('price', 16 ,2)->default(0);
            $table->float('price_extra', 16 ,2)->default(0);
            $table->float('price_after_extra', 16 ,2)->default(0);
            $table->float('discount_value', 16 ,2)->default(0);
            $table->float('price_after_discount', 16 ,2)->default(0);
            $table->float('cost_price', 16 ,2)->default(0);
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
        Schema::dropIfExists('wr_accounting_service_requests');
        Schema::dropIfExists('wr_accounting_service_request_costs');
    }
}
