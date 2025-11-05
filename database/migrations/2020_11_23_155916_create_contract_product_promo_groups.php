<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContractProductPromoGroups extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contract_product_promo_groups', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'cp_cppg')->references('id')->on('contract_products');

            $table->unsignedBigInteger('contract_id');
            $table->foreign('contract_id', 'c_cppg')->references('id')->on('contracts');

            $table->unsignedBigInteger('promo_campaign_id');
            $table->foreign('promo_campaign_id', 'pc_cppg')->references('id')->on('promo_campaigns');

            $table->unsignedBigInteger('promo_group_id');
            $table->foreign('promo_group_id', 'cppg_pcpcg')->references('id')->on('promo_campaign_product_checkpoint_groups');

            $table->unsignedBigInteger('selected_option');
            $table->foreign('selected_option', 'cppg_pcpcgo')->references('id')->on('promo_campaign_product_checkpoint_group_options');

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
        Schema::dropIfExists('contract_product_promo_groups');
    }
}
