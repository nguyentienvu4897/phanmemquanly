<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectAnalysisCostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('project_analysis_costs', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('project_analysis');

            $table->unsignedBigInteger('cost_id');
            $table->foreign('cost_id')->references('id')->on('costs');
            $table->string('name');
            $table->decimal('discount', 16, 2)->nullable();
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
        Schema::dropIfExists('project_analysis_costs');
    }
}
