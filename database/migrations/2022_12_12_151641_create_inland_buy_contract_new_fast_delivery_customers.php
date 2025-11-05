<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandBuyContractNewFastDeliveryCustomers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_buy_contract_new_fast_delivery_customers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('customer_id');
            $table->string('customer_name')->nullable();
            $table->string('customer_code')->nullable();
            $table->float('amount', 16, 2)->default(0);
            $table->text('attachment')->nullable();
            $table->bigInteger('inland_buy_contract_new_id');
            $table->bigInteger('inland_buy_contract_new_fast_delivery_id');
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
        Schema::dropIfExists('inland_buy_contract_fast_delivery_customers');
    }
}
