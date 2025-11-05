<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('status');
            $table->string('product_type')->nullable();
            $table->string('model');
            $table->string('barcode')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('code')->nullable();
            $table->string('name');
            $table->integer('guarantee')->nullable();
            $table->string('guarantee_type')->nullable();
            $table->decimal('sale_max_percent', 4, 2)->nullable();
//            $table->integer('time_care');
//            $table->string('time_care_type');
            $table->unsignedBigInteger('brand_id');
            $table->unsignedBigInteger('manufacture_id');
            $table->unsignedBigInteger('origin_id');
            $table->unsignedBigInteger('unit_id')->nullable();
            $table->unsignedBigInteger('group_id')->nullable();
            $table->decimal('cost_price', 16, 4);
            $table->string("avatar")->nullable();
            $table->text('short_description')->nullable();
            $table->text('product_attributes')->nullable();
            $table->text('special_feature')->nullable();
            $table->string('comment_temp')->nullable();
            $table->decimal('norm', 4, 2)->nullable();

            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('brand_id')->references('id')->on('brands');
            $table->foreign('manufacture_id')->references('id')->on('manufactures');

            $table->foreign('origin_id')->references('id')->on('origins');
            $table->foreign('unit_id')->references('id')->on('units');

            $table->foreign('group_id')->references('id')->on('groups');

            $table->foreign('created_by')->references('id')->on('employees');
            $table->foreign('updated_by')->references('id')->on('employees');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
}
