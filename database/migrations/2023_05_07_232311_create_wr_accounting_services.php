<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWrAccountingServices extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_accounting_services', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->unique();
            $table->unsignedBigInteger('wr_service_contract_id');
            $table->unsignedBigInteger('wr_approve_result_id');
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

        Schema::create('wr_accounting_service_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('wr_accounting_service_id');
            $table->bigInteger('service_id')->nullable();
            $table->string('service_name')->nullable();
            $table->float('qty')->default(0);
            $table->float('price', 16 ,2)->default(0);
            $table->float('amount', 16 ,2)->default(0);
            $table->float('price_extra', 16 ,2)->default(0);
            $table->float('price_after_extra', 16 ,2)->default(0);
            $table->float('amount_after_extra', 16 ,2)->default(0);
            $table->float('rebate_price', 16 ,2)->default(0);
            $table->float('price_after_discount', 16 ,2)->default(0);
            $table->float('amount_after_discount', 16 ,2)->default(0);
            $table->float('discount_price', 16 ,2)->default(0);
            $table->float('amount_cost_price', 16 ,2)->default(0);
            $table->timestamps();
        });

        Schema::create('wr_accounting_service_costs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('wr_accounting_service_id');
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
        Schema::dropIfExists('wr_accounting_services');
        Schema::dropIfExists('wr_accounting_service_items');
        Schema::dropIfExists('wr_accounting_service_costs');
    }
}
