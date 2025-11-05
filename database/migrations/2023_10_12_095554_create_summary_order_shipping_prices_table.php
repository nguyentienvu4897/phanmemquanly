<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSummaryOrderShippingPricesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('summary_order_shipping_prices', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('summary_shipping_prices_id');
            $table->bigInteger('summary_shipping_supplier_prices_id');
            $table->string('code');
            $table->tinyInteger('status');
            $table->bigInteger('company_id')->nullable();
            $table->bigInteger('department_id')->nullable();
            $table->bigInteger('part_id')->nullable();
            $table->bigInteger('created_by');
            $table->bigInteger('updated_by');
            $table->timestamp('received_time')->nullable();
            $table->timestamp('approved_time')->nullable();
            $table->bigInteger('approved_by')->nullable();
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
        Schema::dropIfExists('summary_order_shipping_prices');
    }
}
