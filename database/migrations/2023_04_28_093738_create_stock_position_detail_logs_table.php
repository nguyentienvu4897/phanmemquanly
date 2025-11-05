<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStockPositionDetailLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('stock_position_detail_logs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('stock_position_detail_id');
            $table->integer('product_id');
            $table->integer('position_id');
            $table->integer('import_lot_id');
            $table->decimal('qty_before',12,2);
            $table->decimal('change',12,2);
            $table->decimal('qty_after',12,2);
            $table->tinyInteger('type');
            $table->integer('objectable_id');
            $table->string('objectable_type');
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
        Schema::dropIfExists('stock_position_detail_logs');
    }
}
