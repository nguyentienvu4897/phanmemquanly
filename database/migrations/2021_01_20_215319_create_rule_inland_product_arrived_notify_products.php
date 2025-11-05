<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRuleInlandProductArrivedNotifyProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rule_inland_product_arrived_notify_products', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'ripanp_ripan')->references('id')->on('rule_inland_product_arrived_notifies');
            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id', 'ripanp_p')->references('id')->on('products');
            $table->string('product_name');
            $table->unsignedBigInteger('model_id');
            $table->foreign('model_id', 'ripanp_pm')->references('id')->on('product_models');
            $table->string('model_name');
            $table->unsignedBigInteger('brand_id');
            $table->foreign('brand_id', 'ripanp_b')->references('id')->on('brands');
            $table->string('brand_name');
            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id', 'ripanp_u')->references('id')->on('units');
            $table->string('unit_name');
            $table->string('code');
            $table->decimal('qty', 10, 2);
            $table->date('expected_time');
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
        Schema::dropIfExists('rule_inland_product_arrived_notify_products');
    }
}
