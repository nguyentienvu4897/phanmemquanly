<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableWrServiceContractProductServices extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_service_contract_product_services', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('wr_service_contract_product_id');
            $table->bigInteger('wr_service_contract_id');

            $table->string('cost_name');
            $table->bigInteger('cost_id')->nullable();
            $table->float('discount_cost', 16, 2)->default(0);

            $table->float('price', 16, 2)->default(0);
            $table->float('sell_price', 16, 2)->default(0);
            $table->float('total_cost', 16, 2)->default(0);
            $table->float('total_sell_price', 16, 2)->default(0);

            $table->integer('quantity')->default(0);
            $table->float('price_extra', 16, 2)->default(0);
            $table->float('sale_percent')->default(0);

            $table->float('price_after_extra', 16, 2)->default(0);
            $table->float('price_after_discount', 16, 2)->default(0);
            $table->float('amount_discount', 16, 2)->default(0);
            $table->float('amount_after_extra', 16, 2)->default(0);
            $table->float('amount_after_discount', 16, 2)->default(0);


            $table->string('time_to_has')->nullable();
            $table->string('note')->nullable();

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
        Schema::dropIfExists('wr_service_contract_product_services');
    }
}
