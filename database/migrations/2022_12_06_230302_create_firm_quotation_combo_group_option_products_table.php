<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFirmQuotationComboGroupOptionProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('firm_quotation_combo_group_option_products', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'fqcgo_ccgop')->references('id')->on('firm_quotation_combo_group_options');

            $table->unsignedBigInteger('firm_quotation_id');
            $table->foreign('firm_quotation_id', 'fqc_ccgop')->references('id')->on('firm_quotations');

            $table->unsignedBigInteger('combo_campaign_id');
            $table->foreign('combo_campaign_id', 'fqcbcp_ccpg')->references('id')->on('combo_campaigns');

            $table->boolean('is_selected');

            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id', 'fqp_ccgop')->references('id')->on('products');
            $table->string('product_name');

            $table->unsignedBigInteger('model_id');
            $table->foreign('model_id', 'fqpm_ccgop')->references('id')->on('product_models');
            $table->string('model_name');
            $table->string('code');

            $table->decimal('qty', 12, 2);
            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id', 'fqu_ccgop')->references('id')->on('units');
            $table->string('unit_name');
            $table->decimal('unit_coefficient', 12, 2);
            $table->decimal('base_unit_qty', 12, 2);

            $table->unsignedBigInteger('combo_option_product_id');
            $table->foreign('combo_option_product_id', 'fqcccgop_ccgop')->references('id')->on('combo_campaign_checkpoint_group_option_products');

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
        Schema::dropIfExists('firm_quotation_combo_group_option_products');
    }
}
