<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectQuotationCostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('project_quotation_costs', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('project_quotation_id');
            $table->foreign('project_quotation_id')->references('id')->on('project_quotations');
            
            $table->unsignedBigInteger('cost_id');
            $table->foreign('cost_id')->references('id')->on('costs');
            $table->string('name');
            $table->decimal('value_before_vat', 16, 4);
            $table->decimal('vat_percent', 5, 2)->default(0);
            $table->decimal('vat_cost', 16, 4)->default(0);
            $table->decimal('value', 16, 4);
            $table->string('note')->nullable();
           
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->foreign('supplier_id')->references('id')->on('suppliers');

            $table->decimal('value_before_discount', 16, 4)->default(0);
            $table->decimal('value_discount', 16, 4)->default(0);
            $table->decimal('value_after_discount', 16, 4)->default(0);
            $table->decimal('value_extra', 16, 4)->default(0);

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
        Schema::dropIfExists('project_quotation_costs');
    }
}
