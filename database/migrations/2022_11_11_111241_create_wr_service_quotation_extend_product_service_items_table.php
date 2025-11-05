<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWrServiceQuotationExtendProductServiceItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_service_quotation_extend_product_service_items', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->bigInteger('wr_service_quotation_extend_product_service_id');
            
            $table->bigInteger('product_id');
            $table->bigInteger('unit_id');

            $table->integer('qty');
            $table->decimal('discount_cost', 16, 2)->default(0);
            $table->decimal('price', 16, 2)->default(0);
            $table->decimal('total_price', 16, 2)->default(0);
            $table->decimal('origin_price', 16, 2)->default(0);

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
        Schema::dropIfExists('wr_service_quotation_extend_product_service_items');
    }
}
