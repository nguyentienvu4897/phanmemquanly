<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContractProductPromoGroupOptions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contract_product_promo_group_options', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'cppg_cppgo')->references('id')->on('contract_product_promo_groups');

            $table->unsignedBigInteger('contract_id');
            $table->foreign('contract_id', 'c_cppgo')->references('id')->on('contracts');

            $table->unsignedBigInteger('promo_campaign_id');
            $table->foreign('promo_campaign_id', 'pc_cppgo')->references('id')->on('promo_campaigns');

            $table->boolean('is_selected');

            $table->unsignedBigInteger('promo_option_id');
            $table->foreign('promo_option_id', 'cppgo_pcpcgo')->references('id')->on('promo_campaign_product_checkpoint_group_options');

            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id', 'p_cppgo')->references('id')->on('products');
            $table->string('product_name');

            $table->unsignedBigInteger('model_id');
            $table->foreign('model_id', 'pm_cpgo')->references('id')->on('product_models');
            $table->string('model_name');
            $table->string('code');

            $table->decimal('qty', 12, 2);
            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id', 'u_cppgo')->references('id')->on('units');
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
        Schema::dropIfExists('contract_product_promo_group_options');
    }
}
