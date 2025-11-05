<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFirmQuotationComboGroupOptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('firm_quotation_combo_group_options', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'fqcg_ccgo')->references('id')->on('firm_quotation_combo_groups');

            $table->boolean('is_selected');
            $table->unsignedBigInteger('combo_option_id');
            $table->foreign('combo_option_id', 'fpcccgo_ccgo')->references('id')->on('combo_campaign_checkpoint_group_options');
            $table->unsignedBigInteger('firm_quotation_id');
            $table->foreign('firm_quotation_id', 'fq_ccgo')->references('id')->on('firm_quotations');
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
        Schema::dropIfExists('firm_quotation_combo_group_options');
    }
}
