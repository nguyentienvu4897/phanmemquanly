<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSummaryShippingDetailSpecificationPricesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('summary_shipping_detail_specification_prices', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('summary_shipping_price_id');
            $table->bigInteger('summary_shipping_supplier_price_id');
            $table->bigInteger('summary_shipping_specification_id');
            $table->bigInteger('cost_id');
            $table->string('name'); // Name of the cost type
            $table->integer('quantity')->nullable();
            $table->double('unit_price', 8, 2)->nullable();
            $table->double('price_before_vat', 8, 2)->nullable();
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
        Schema::dropIfExists('summary_shipping_detail_specification_prices');
    }
}
