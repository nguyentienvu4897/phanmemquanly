<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductExportRequestDetailPromoGroups extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_export_request_detail_promo_groups', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'perd_perdpg')->references('id')->on('product_export_request_details');

            $table->unsignedBigInteger('product_export_request_id');
            $table->foreign('product_export_request_id', 'per_perdpg')->references('id')->on('product_export_requests');

            $table->unsignedBigInteger('promo_campaign_id');
            $table->foreign('promo_campaign_id', 'pc_perdpg')->references('id')->on('promo_campaigns');

            $table->unsignedBigInteger('promo_group_id');
            $table->foreign('promo_group_id', 'perdpg_pcpcg')->references('id')->on('promo_campaign_product_checkpoint_groups');

            $table->unsignedBigInteger('selected_option');
            $table->foreign('selected_option', 'perdpg_pcpcgo')->references('id')->on('promo_campaign_product_checkpoint_group_options');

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
        Schema::dropIfExists('product_export_request_detail_promo_groups');
    }
}
