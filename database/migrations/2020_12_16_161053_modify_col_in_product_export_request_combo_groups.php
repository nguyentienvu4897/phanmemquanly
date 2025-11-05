<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyColInProductExportRequestComboGroups extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_export_request_combo_groups', function (Blueprint $table) {
            $table->dropForeign('cccgo_percg');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_export_request_combo_groups', function (Blueprint $table) {
            $table->foreign('selected_option', 'cccgo_percg')->references('id')->on('combo_campaign_checkpoint_group_options');
        });
    }
}
