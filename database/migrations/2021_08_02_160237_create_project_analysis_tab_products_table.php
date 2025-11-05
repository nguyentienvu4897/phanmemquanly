<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectAnalysisTabProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('project_analysis_tab_products', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'patp_pat')->references('id')->on('project_analysis_tabs');
            $table->unsignedBigInteger('project_analysis_id');
            $table->foreign('project_analysis_id', 'patp_pa')->references('id')->on('project_analysis');

            $table->unsignedBigInteger('product_id')->nullable();
            $table->foreign('product_id')->references('id')->on('products');
            $table->string('product_name');
            $table->string('code')->nullable();
            $table->unsignedBigInteger('tmp_product_id')->nullable();
            $table->foreign('tmp_product_id')->references('id')->on('tmp_products');

            $table->unsignedBigInteger('model_id');
            $table->foreign('model_id')->references('id')->on('product_models');
            $table->string('model_name');

            $table->unsignedBigInteger('brand_id');
            $table->foreign('brand_id')->references('id')->on('brands');
            $table->string('brand_name');

            $table->unsignedBigInteger('origin_id');
            $table->foreign('origin_id')->references('id')->on('origins');
            $table->string('origin_name');

            $table->text('product_attributes')->nullable();
            $table->text('extend_attributes')->nullable();
            $table->text('standard_accessories')->nullable();

            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id')->references('id')->on('units');
            $table->string('unit_name');
            $table->decimal('unit_coefficient', 10, 2);

            $table->string('avatar');
            $table->string('note')->nullable();
            $table->integer('guarantee')->nullable();
            $table->string('guarantee_type')->nullable();

            $table->decimal('sale_max_percent', 5, 2);

            $table->decimal('qty', 10, 2);
            $table->decimal('price', 16, 2);
            $table->decimal('total_cost', 16, 2);
            $table->decimal('extra_cost', 16, 2);
            $table->decimal('cost_after_extra', 16, 2);
            $table->decimal('price_with_extra', 16, 2);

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
        Schema::dropIfExists('project_analysis_tab_products');
    }
}
