<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFirmContractComboGroupOptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('firm_contract_combo_group_options', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'cfqcg_ccgo')->references('id')->on('firm_contract_combo_groups');

            $table->boolean('is_selected');
            $table->unsignedBigInteger('combo_option_id');
            $table->foreign('combo_option_id', 'cfpcccgo_ccgo')->references('id')->on('combo_campaign_checkpoint_group_options');
            $table->unsignedBigInteger('firm_contract_id');
            $table->foreign('firm_contract_id', 'cfq_ccgo')->references('id')->on('firm_contracts');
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
        Schema::dropIfExists('firm_contract_combo_group_options');
    }
}
