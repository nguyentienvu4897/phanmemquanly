<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandOrderSummaryNewProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_order_summary_new_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id');
            $table->bigInteger('unit_id');
            $table->string('unit_name');
            $table->float('price', 16, 2)->default(0);
            $table->bigInteger('product_id');
            $table->string('product_name')->nullable();
            $table->bigInteger('model_id');
            $table->string('model_name')->nullable();
            $table->string('code')->nullable();
            $table->string('all_barcodes')->nullable();
            $table->float('qty')->default(0);
            $table->float('adjusted_qty')->default(0);
            $table->float('addition')->default(0);
            $table->float('reduction')->default(0);
            $table->float('total_qty')->default(0);
            $table->float('order_company_qty')->default(0);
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
        Schema::dropIfExists('inland_order_summary_new_products');
    }
}
