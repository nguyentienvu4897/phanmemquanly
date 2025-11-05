<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFirmContractComboGroupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('firm_contract_combo_groups', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('firm_contract_combos');

            $table->unsignedBigInteger('firm_contract_id');
            $table->foreign('firm_contract_id')->references('id')->on('firm_contracts');

            $table->unsignedBigInteger('combo_campaign_id');
            $table->foreign('combo_campaign_id')->references('id')->on('combo_campaigns');

            $table->unsignedBigInteger('combo_group_id');
            $table->foreign('combo_group_id')->references('id')->on('combo_campaign_checkpoint_groups');

            $table->unsignedBigInteger('selected_option')->nullable();
            $table->foreign('selected_option', 'cfqcg_cccgo')->references('id')->on('combo_campaign_checkpoint_group_options');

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
        Schema::dropIfExists('firm_contract_combo_groups');
    }
}
