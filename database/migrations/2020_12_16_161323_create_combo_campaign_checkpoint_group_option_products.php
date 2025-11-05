<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateComboCampaignCheckpointGroupOptionProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('combo_campaign_checkpoint_group_option_products', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'cccgo_cccgop')->references('id')->on('combo_campaign_checkpoint_group_options');

            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id', 'p_cccgop')->references('id')->on('products');
            $table->string('product_name');

            $table->unsignedBigInteger('model_id');
            $table->foreign('model_id', 'pm_cccgop')->references('id')->on('product_models');
            $table->string('model_name');
            $table->string('code');

            $table->decimal('qty', 12, 2);
            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id', 'u_cccgop')->references('id')->on('units');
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
        Schema::dropIfExists('combo_campaign_checkpoint_group_option_products');
    }
}
