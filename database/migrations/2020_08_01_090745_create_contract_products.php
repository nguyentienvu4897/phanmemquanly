<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContractProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contract_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('contract_id');
            $table->foreign('contract_id')->references('id')->on('contracts');
            $table->string('product_name');
            $table->string('model_name');
            $table->text('product_attributes')->nullable();
            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id')->references('id')->on('units');

            $table->decimal('quantity', 16, 4);
            $table->decimal('price', 16, 4)->default(0);
            $table->decimal('total_amount', 16, 4)->default(0);
            $table->decimal('extra_cost', 16, 2)->default(0);
            $table->decimal('warning_price', 16, 2)->nullable();

            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products');

            $table->text('note')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('employees');
            $table->foreign('updated_by')->references('id')->on('employees');

            $table->unsignedBigInteger('model_id');
            $table->foreign('model_id')->references('id')->on('product_models');
            $table->string('unit_name')->nullable();
            $table->string('brand_name')->nullable();
            $table->string('manufacture_name')->nullable();
            $table->string('origin_name')->nullable();

            $table->string('product_type')->nullable();
            $table->string('barcode')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('code')->nullable();
            $table->string('avatar')->nullable();

            $table->text('product_videos')->nullable();
            $table->text('product_galleries')->nullable();
            $table->text('product_categories')->nullable();
            $table->text('extend_attributes')->nullable();

            $table->unsignedBigInteger('brand_id')->nullable();
            $table->unsignedBigInteger('manufacture_id')->nullable();
            $table->unsignedBigInteger('origin_id')->nullable();
            $table->unsignedBigInteger('group_id')->nullable();

            $table->foreign('brand_id')->references('id')->on('brands');
            $table->foreign('manufacture_id')->references('id')->on('manufactures');
            $table->foreign('origin_id')->references('id')->on('origins');
            $table->foreign('group_id')->references('id')->on('groups');

            $table->decimal('norm', 6, 3)->nullable();
            $table->integer('guarantee')->nullable();
            $table->string('guarantee_type')->nullable();

            $table->decimal('sale_max_percent', 5, 2);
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
        Schema::dropIfExists('contract_products');
    }
}
