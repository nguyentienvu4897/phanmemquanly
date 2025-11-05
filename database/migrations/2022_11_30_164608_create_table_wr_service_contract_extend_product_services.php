<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableWrServiceContractExtendProductServices extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_service_contract_extend_product_services', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('wr_service_contract_extend_product_id');
            $table->bigInteger('level_id');
            $table->bigInteger('service_id');
            $table->string('service_name');
            $table->string('level_name');
            $table->integer('quantity');
            $table->float('price', 16, 2)->default(0);
            $table->float('discount_cost', 16, 2)->default(0);
            $table->float('total_sell_price', 16, 2)->default(0);
            $table->float('total_price', 16, 2)->default(0);


            $table->float('price_extra', 16, 2)->default(0);
            $table->float('price_after_extra')->default(0);
            $table->float('sale_percent')->default(0);
            $table->float('price_after_discount', 16, 2)->default(0);
            $table->float('amount_discount', 16, 2)->default(0);
            $table->float('amount_after_extra', 16, 2)->default(0);
            $table->float('amount_after_discount', 16, 2)->default(0);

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
        Schema::dropIfExists('wr_service_contract_extend_product_services');
    }
}
