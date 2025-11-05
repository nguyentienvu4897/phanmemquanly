<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWrServiceQuotationProductItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_service_quotation_product_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('wr_service_quotation_product_id');
            $table->string('product_name');
            $table->bigInteger('product_id');
            $table->string('unit_name');
            $table->bigInteger('unit_id');

            $table->decimal('discount_cost', 16, 2)->default(0);
            $table->decimal('price', 16, 2)->nullable()->default(0);
            $table->decimal('sell_price', 16, 2)->default(0);
            $table->decimal('total_cost', 16, 2)->default(0);
            $table->decimal('total_sell_price', 16, 2)->default(0);
            $table->integer('quantity')->default(0);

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
        Schema::dropIfExists('wr_service_quotation_product_items');
    }
}
