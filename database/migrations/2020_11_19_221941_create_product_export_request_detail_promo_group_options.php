<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductExportRequestDetailPromoGroupOptions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_export_request_detail_promo_group_options', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'perdpg_perdpgo')->references('id')->on('product_export_request_detail_promo_groups');

            $table->unsignedBigInteger('product_export_request_id');
            $table->foreign('product_export_request_id', 'per_perdpgo')->references('id')->on('product_export_requests');

            $table->unsignedBigInteger('promo_campaign_id');
            $table->foreign('promo_campaign_id', 'pc_perdpgo')->references('id')->on('promo_campaigns');

            $table->boolean('is_selected');

            $table->unsignedBigInteger('promo_option_id');
            $table->foreign('promo_option_id', 'perdpgo_pcpcgo')->references('id')->on('promo_campaign_product_checkpoint_group_options');

            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id', 'p_perdpgo')->references('id')->on('products');
            $table->string('product_name');

            $table->unsignedBigInteger('model_id');
            $table->foreign('model_id', 'pm_perdpgo')->references('id')->on('product_models');
            $table->string('model_name');
            $table->string('code');

            $table->decimal('qty', 12, 2);
            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id', 'u_perdpgo')->references('id')->on('units');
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
        Schema::dropIfExists('product_export_request_detail_promo_group_options');
    }
}
