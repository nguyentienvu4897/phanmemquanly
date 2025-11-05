<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeForeignInContractComboGroups extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contract_combo_groups', function (Blueprint $table) {
            $table->foreign('selected_option', 'ccg_cccgo')->references('id')->on('combo_campaign_checkpoint_group_options');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contract_combo_groups', function (Blueprint $table) {
            $table->dropForeign('ccg_cccgo');
        });
    }
}
