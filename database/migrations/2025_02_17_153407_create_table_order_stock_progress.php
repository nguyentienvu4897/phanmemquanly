<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableOrderStockProgress extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_stock_progress', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('orderable_id');
            $table->string('orderable_type');
            $table->bigInteger('product_id');
            $table->float('qty')->default(0);
            $table->bigInteger('objectable_id');
            $table->string('objectable_type');
            $table->date('expected_time');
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
        Schema::dropIfExists('order_stock_progress');
    }
}
