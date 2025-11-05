<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBuyContract2FastDeliveryCustomer extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buy_contract2_fast_delivery_customers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('customer_id');
            $table->string('customer_name')->nullable();
            $table->string('customer_code')->nullable();
            $table->float('amount', 16, 2)->default(0);
            $table->text('attachment')->nullable();
            $table->bigInteger('buy_contract2_id');
            $table->bigInteger('buy_contract2_fast_delivery_id');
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
        Schema::dropIfExists('buy_contract2_fast_delivery_customers');
    }
}
