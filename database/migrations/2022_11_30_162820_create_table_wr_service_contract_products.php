<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableWrServiceContractProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_service_contract_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('wr_service_contract_id');
            $table->bigInteger('device_error_id');
            $table->string('device_error_name');
            $table->string('type');
            $table->string('handover_acceptance_record_code')->nullable();
            $table->string('serial')->nullable();
            $table->string('product_name');
            $table->bigInteger('product_id');
            $table->decimal('discount_cost', 16, 2)->default(0);
            $table->decimal('engineering_work', 16, 2)->default(0);
            $table->decimal('sell_engineering_work', 16, 2)->default(0);
            $table->decimal('total_cost', 16, 2)->default(0);
            $table->decimal('total_sell_engineering_work', 16, 2)->default(0);
            $table->integer('engineering_work_qty')->default(0);
            $table->integer('handle_type')->default(0);
            
            $table->float('sale_percent')->default(0);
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
        Schema::dropIfExists('wr_service_contract_products');
    }
}
