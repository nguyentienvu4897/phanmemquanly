<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldToContractComboGroupOptions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contract_combo_group_options', function (Blueprint $table) {
            $table->boolean('is_selected');
            $table->unsignedBigInteger('combo_option_id');
            $table->foreign('combo_option_id', 'cccgo_ccgo')->references('id')->on('combo_campaign_checkpoint_group_options');
            $table->unsignedBigInteger('contract_id');
            $table->foreign('contract_id', 'c_ccgo')->references('id')->on('contracts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contract_combo_group_options', function (Blueprint $table) {
            $table->dropColumn('is_selected');
            $table->dropForeign('cccgo_ccgo');
            $table->dropColumn('combo_option_id');
            $table->dropForeign('c_ccgo');
            $table->dropColumn('contract_id');
        });
    }
}
