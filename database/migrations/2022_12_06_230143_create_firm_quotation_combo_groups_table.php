<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFirmQuotationComboGroupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('firm_quotation_combo_groups', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('firm_quotation_combos');

            $table->unsignedBigInteger('firm_quotation_id');
            $table->foreign('firm_quotation_id')->references('id')->on('firm_quotations');

            $table->unsignedBigInteger('combo_campaign_id');
            $table->foreign('combo_campaign_id')->references('id')->on('combo_campaigns');

            $table->unsignedBigInteger('combo_group_id');
            $table->foreign('combo_group_id')->references('id')->on('combo_campaign_checkpoint_groups');

            $table->unsignedBigInteger('selected_option')->nullable();
            $table->foreign('selected_option', 'fqcg_cccgo')->references('id')->on('combo_campaign_checkpoint_group_options');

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
        Schema::dropIfExists('firm_quotation_combo_groups');
    }
}
