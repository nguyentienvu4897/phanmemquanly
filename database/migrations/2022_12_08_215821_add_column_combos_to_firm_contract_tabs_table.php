<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnCombosToFirmContractTabsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_contract_tabs', function (Blueprint $table) {
            $table->unsignedBigInteger('combo_campaign_id')->nullable();
            $table->foreign('combo_campaign_id')->references('id')->on('combo_campaigns');
            $table->boolean('tab_combo_product')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('firm_contract_tabs', function (Blueprint $table) {
            $table->dropForeign(['combo_campaign_id']);
            $table->dropColumn('combo_campaign_id');
            $table->dropColumn('tab_combo_product');
        });
    }
}
