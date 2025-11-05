<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuotationProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quotation_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('quotation_id');
            $table->foreign('quotation_id')->references('id')->on('quotations');
            $table->string('product_name');
            $table->string('model');
            $table->text('product_attributes')->nullable();
            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id')->references('id')->on('units');

            $table->decimal('quantity', 16, 4);
            $table->decimal('price', 16, 4)->default(0);
            $table->decimal('total_amount', 16, 4)->default(0);
            $table->decimal('sale_percent', 4, 2)->default(0);
            $table->decimal('sale_amount', 16, 2)->default(0);
            $table->decimal('amount_after_sale', 16, 2)->default(0);
            $table->decimal('extra_cost', 16, 2)->default(0);
            $table->decimal('warning_price', 16, 2)->nullable();

            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products');

            $table->text('note')->nullable();
            $table->unsignedBigInteger('tmp_product_id');
            $table->foreign('tmp_product_id')->references('id')->on('tmp_products');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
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
        Schema::dropIfExists('quotation_products');
    }
}
