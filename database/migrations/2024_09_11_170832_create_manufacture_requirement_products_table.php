<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateManufactureRequirementProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('manufacture_requirement_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('manufacture_requirement_id')->nullable();
            $table->bigInteger('product_id')->nullable();
            $table->string('product_name')->nullable();
            $table->string('code')->nullable();
            $table->string('unit_name')->nullable();
            $table->bigInteger('unit_id')->nullable();
            $table->float('quantity', 12, 2)->nullable();
            $table->float('price', 12, 2)->nullable();
            $table->float('total_amount', 12, 2)->nullable();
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
        Schema::dropIfExists('manufacture_requirement_products');
    }
}
