<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWrServiceQuotationExtendProductServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_service_quotation_extend_product_services', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('wr_service_quotation_extend_product_id');
            
            $table->bigInteger('level_id');
            $table->bigInteger('service_id');
            $table->string('service_name');
            $table->string('level_name');
            $table->integer('quantity');
            $table->decimal('price', 16, 2)->default(0);
            $table->decimal('total_sell_price', 16, 2)->default(0);
            $table->decimal('total_price', 16, 2)->default(0);
            $table->decimal('discount_cost', 16, 2)->default(0);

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
        Schema::dropIfExists('wr_service_quotation_extend_product_services');
    }
}
