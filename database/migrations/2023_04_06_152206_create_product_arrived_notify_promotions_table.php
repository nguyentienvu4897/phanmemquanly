<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductArrivedNotifyPromotionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_arrived_notify_promotions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('product_arrived_notify_id');
            $table->bigInteger('inland_buy_contract_promotion_id');
            $table->bigInteger('product_id');
            $table->string('product_name')->nullable();
            $table->string('product_code')->nullable();
            $table->bigInteger('unit_id')->nullable();
            $table->string('unit_name');
            $table->bigInteger('model_id')->nullable();
            $table->string('model_name')->nullable();
            $table->float('qty')->default(0);
            $table->float('qty_arrvied')->default(0);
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
        Schema::dropIfExists('product_arrived_notify_promotions');
    }
}
