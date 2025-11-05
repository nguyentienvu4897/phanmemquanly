<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFirmContractCostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('firm_contract_costs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('firm_contract_id');
            $table->unsignedBigInteger('firm_quotation_cost_id');
            $table->unsignedBigInteger('cost_id');
            $table->string('name');
            $table->decimal('price', 16)->default(0);
            $table->decimal('value_extra', 16)->default(0);
            $table->decimal('value_discount', 16)->default(0);
            $table->decimal('value_before_vat', 16)->default(0);
            $table->decimal('vat_percent', 5)->default(0)->nullable();
            $table->decimal('vat_cost', 16)->default(0)->nullable();
            $table->decimal('value_after_vat', 16)->default(0);
            $table->string('note')->nullable();
            $table->decimal('sale_max_percent', 5)->nullable()->default(0);
            $table->decimal('coefficient_cost_price', 5)->nullable()->default(0);
            $table->decimal('company_discount_percent', 5)->nullable()->default(0);
            $table->boolean('revenue_calculation')->default(false);
            $table->boolean('exported')->default(false);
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
        Schema::dropIfExists('firm_contract_costs');
    }
}
