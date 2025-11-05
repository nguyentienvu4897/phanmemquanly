<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFirmContractGroupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('firm_contract_groups', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('firm_contract_id');
            $table->unsignedBigInteger('firm_quotation_group_id');
            $table->decimal('total_cost', 16);
            $table->decimal('total_extra', 16);
            $table->decimal('total_discount', 16);
            $table->decimal('total_before_vat', 16);
            $table->decimal('vat_percent', 5);
            $table->decimal('vat_cost', 16);
            $table->decimal('total_after_vat', 16);
            $table->timestamps();
        });

        Schema::create('firm_contract_group_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('parent_id');
            $table->unsignedBigInteger('firm_contract_id');
            $table->unsignedBigInteger('firm_quotation_group_product_id');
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
            $table->decimal('unit_coefficient', 10, 2);

            $table->string('avatar')->nullable();
            $table->integer('guarantee')->nullable();
            $table->string('guarantee_type')->nullable();

            $table->decimal('quantity', 10)->default(0);
            $table->decimal('price', 16)->default(0);
            $table->decimal('price_extra', 16)->default(0);
            $table->decimal('price_with_extra', 16)->default(0);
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
        Schema::dropIfExists('firm_contract_groups');
        Schema::dropIfExists('firm_contract_group_products');
    }
}
