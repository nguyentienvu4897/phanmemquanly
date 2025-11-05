<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSummaryShippingSpecificationPricesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('summary_shipping_specification_prices', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('summary_shipping_price_id');
            $table->bigInteger('summary_shipping_supplier_price_id');
            $table->tinyInteger('type_id'); // 1: Nguyên cont, 2: Hàng rời, lẽ
            $table->tinyInteger('fee_id');  // 1: Phí quốc tế, 2: Phí tại cảng
            $table->string('name'); // Example: Cont 20 feet
            $table->string('unit_name')->nullable();
            $table->bigInteger('unit_id')->nullable();
            $table->integer('quantity')->nullable();
            $table->bigInteger('delivery_specification_id')->nullable();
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
        Schema::dropIfExists('summary_shipping_specification_prices');
    }
}
