<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFirmQuotationPromotionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('firm_quotation_promotions', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('product_name');
            $table->string('model_name');
            $table->text('product_attributes')->nullable();
            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id')->references('id')->on('units');

            $table->decimal('quantity', 16, 2)->default(0);
            $table->decimal('price', 16, 2)->default(0);
            $table->decimal('total_amount', 16, 2)->default(0);
            $table->decimal('sale_percent', 5, 2)->default(0);
            $table->decimal('sale_amount', 16, 2)->default(0)->nullable();
            $table->decimal('amount_after_sale', 16, 2)->default(0);

            $table->unsignedBigInteger('firm_quotation_id');
            $table->foreign('firm_quotation_id')->references('id')->on('firm_quotations');

            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products');

            $table->unsignedBigInteger('tmp_product_id')->nullable();
            $table->foreign('tmp_product_id')->references('id')->on('tmp_products');

            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->foreign('created_by')->references('id')->on('employees');
            $table->foreign('updated_by')->references('id')->on('employees');

            $table->float('returned_qty')->default(0);
            $table->integer('exported_qty')->default(0);
            $table->string('product_type')->nullable();
            $table->string('barcode')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('code')->nullable();
            $table->text('product_videos')->nullable();
            $table->text('product_galleries')->nullable();
            $table->text('product_categories')->nullable();

            $table->unsignedBigInteger('brand_id')->nullable();
            $table->unsignedBigInteger('manufacture_id')->nullable();
            $table->unsignedBigInteger('origin_id')->nullable();
            $table->unsignedBigInteger('group_id')->nullable();
            $table->decimal('norm', 6, 3)->nullable();

            $table->foreign('brand_id')->references('id')->on('brands');
            $table->foreign('manufacture_id')->references('id')->on('manufactures');
            $table->foreign('origin_id')->references('id')->on('origins');
            $table->foreign('group_id')->references('id')->on('groups');
            $table->float('sale_max_percent')->default(0);
            $table->float('net_price')->nullable();

            $table->unsignedBigInteger('model_id')->nullable();
            $table->foreign('model_id')->references('id')->on('product_models');
            $table->string('unit_name')->nullable();
            $table->string('brand_name')->nullable();
            $table->string('manufacture_name')->nullable();
            $table->string('origin_name')->nullable();
            $table->integer('guarantee')->nullable();
            $table->string('guarantee_type')->nullable();
            $table->decimal('unit_coefficient', 10, 2)->default(1);
            $table->text('extend_attributes')->nullable();
            $table->string('avatar')->nullable();
            $table->text('standard_accessories')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('firm_quotation_promotions');
    }
}
