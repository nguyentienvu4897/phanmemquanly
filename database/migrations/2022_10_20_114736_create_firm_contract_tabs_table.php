<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFirmContractTabsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('firm_contract_tabs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('firm_contract_id');
            $table->unsignedBigInteger('firm_quotation_tab_id');
            $table->string('name');
            $table->decimal('total_cost', 16)->default(0);
            $table->decimal('total_extra', 16)->default(0);
            $table->decimal('total_discount', 16)->default(0);
            $table->decimal('total_before_vat', 16)->default(0);
            $table->decimal('vat_percent', 5)->default(0);
            $table->decimal('vat_cost', 16)->default(0);
            $table->decimal('total_after_vat', 16)->default(0);
            $table->timestamps();
        });

        Schema::create('firm_contract_tab_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('parent_id');
            $table->unsignedBigInteger('firm_contract_id');
            $table->unsignedBigInteger('firm_quotation_tab_product_id');
            $table->unsignedBigInteger('product_id')->nullable();
            $table->string('product_name');
            $table->string('code');
            $table->unsignedBigInteger('model_id')->nullable();
            $table->string('model_name')->nullable();
            $table->unsignedBigInteger('brand_id')->nullable();
            $table->string('brand_name')->nullable();
            $table->unsignedBigInteger('origin_id')->nullable();
            $table->string('origin_name')->nullable();

            $table->text('product_attributes')->nullable();
            $table->text('extend_attributes')->nullable();
            $table->text('standard_accessories')->nullable();

            $table->unsignedBigInteger('unit_id');
            $table->string('unit_name');
            $table->decimal('unit_coefficient', 10)->default(0);

            $table->string('avatar')->nullable();
            $table->string('note')->nullable();
            $table->integer('guarantee')->nullable();
            $table->string('guarantee_type')->nullable();

            $table->decimal('quantity', 10)->default(0);
            $table->decimal('exported_qty', 10)->default(0);
            $table->decimal('price', 16)->default(0);
            $table->decimal('price_extra', 16)->default(0);
            $table->decimal('price_with_extra', 16)->default(0);
            $table->decimal('allocated_price', 16)->default(0);
            $table->decimal('sale_max_percent', 5)->default(0);
            $table->decimal('total_cost', 16)->default(0);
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
        Schema::dropIfExists('firm_contract_tabs');
        Schema::dropIfExists('firm_contract_tab_products');
    }
}
