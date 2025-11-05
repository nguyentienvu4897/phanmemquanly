<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePromoCampaignProductCheckpointGroupOptions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('promo_campaign_product_checkpoint_group_options', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'pcpcg_pcpcgo')->references('id')->on('promo_campaign_product_checkpoint_groups');

            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id', 'p_pcpcgo')->references('id')->on('products');
            $table->string('product_name');

            $table->unsignedBigInteger('model_id');
            $table->foreign('model_id', 'pm_pcpcgo')->references('id')->on('product_models');
            $table->string('model_name');
            $table->string('code');

            $table->decimal('qty', 12, 2);
            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id', 'u_pcpcgo')->references('id')->on('units');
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
        Schema::dropIfExists('promo_campaign_product_checkpoint_group_options');
    }
}
