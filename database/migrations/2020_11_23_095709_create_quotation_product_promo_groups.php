<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuotationProductPromoGroups extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quotation_product_promo_groups', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'qp_qppg')->references('id')->on('quotation_products');

            $table->unsignedBigInteger('quotation_id');
            $table->foreign('quotation_id', 'q_qppg')->references('id')->on('quotations');

            $table->unsignedBigInteger('promo_campaign_id');
            $table->foreign('promo_campaign_id', 'pc_qppg')->references('id')->on('promo_campaigns');

            $table->unsignedBigInteger('promo_group_id');
            $table->foreign('promo_group_id', 'qppg_pcpcg')->references('id')->on('promo_campaign_product_checkpoint_groups');

            $table->unsignedBigInteger('selected_option');
            $table->foreign('selected_option', 'qppg_pcpcgo')->references('id')->on('promo_campaign_product_checkpoint_group_options');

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
        Schema::dropIfExists('quotation_product_promo_groups');
    }
}
