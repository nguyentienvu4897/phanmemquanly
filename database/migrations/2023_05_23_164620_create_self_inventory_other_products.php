<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSelfInventoryOtherProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('self_inventory_other_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('self_inventory_id');
            $table->bigInteger('product_id')->nullable();
            $table->string('product_name')->nullable();
            $table->string('code')->nullable();
            $table->bigInteger('model_id')->nullable();
            $table->string('model_name')->nullable();
            $table->string('unit_name')->nullable();
            $table->bigInteger('unit_id')->nullable();
            $table->float('qty', 12, 2)->default(0);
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
        Schema::dropIfExists('self_inventory_other_products');
    }
}
