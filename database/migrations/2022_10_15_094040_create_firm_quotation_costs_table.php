<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFirmQuotationCostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('firm_quotation_costs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('firm_quotation_id');
            $table->unsignedBigInteger('cost_id');
            $table->string('name');
            $table->decimal('price', 16)->default(0);
            $table->decimal('vat_percent', 5)->default(0)->nullable();
            $table->decimal('vat_cost', 16)->default(0)->nullable();
            $table->decimal('value_after_vat', 16)->default(0);
            $table->string('note')->nullable();
            $table->boolean('revenue_calculation')->default(false);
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
        Schema::dropIfExists('firm_quotation_costs');
    }
}
