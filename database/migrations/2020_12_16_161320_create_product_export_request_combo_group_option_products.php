<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductExportRequestComboGroupOptionProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_export_request_combo_group_option_products', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'percgo_percgop')->references('id')->on('product_export_request_combo_group_options');

            $table->unsignedBigInteger('product_export_request_id');
            $table->foreign('product_export_request_id', 'per_percgop')->references('id')->on('product_export_requests');

            $table->unsignedBigInteger('combo_campaign_id');
            $table->foreign('combo_campaign_id', 'cc_percgop')->references('id')->on('combo_campaigns');

            $table->boolean('is_selected');

            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id', 'p_percgop')->references('id')->on('products');
            $table->string('product_name');

            $table->unsignedBigInteger('model_id');
            $table->foreign('model_id', 'pm_percgop')->references('id')->on('product_models');
            $table->string('model_name');
            $table->string('code');

            $table->decimal('qty', 12, 2);
            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id', 'u_percgop')->references('id')->on('units');
            $table->string('unit_name');
            $table->decimal('unit_coefficient', 12, 2);
            $table->decimal('base_unit_qty', 12, 2);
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
        Schema::dropIfExists('product_export_request_combo_group_option_products');
    }
}
