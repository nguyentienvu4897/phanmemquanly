<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBuyContractAnnexProductDetail2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buy_contract_annex_product_detail2', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id');
            $table->bigInteger('buy_contract_annex2_id');
            $table->bigInteger('buy_contract_detail2_id');
            $table->bigInteger('order_request2_id')->nullable();
            $table->bigInteger('product_id');
            $table->bigInteger('unit_id');
            $table->float('contract_qty');
            $table->float('qty');
            $table->bigInteger('customer_id');
            $table->string('customer_name')->nullable();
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
        Schema::dropIfExists('buy_contract_annex_product_detail2');
    }
}
