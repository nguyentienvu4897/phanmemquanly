<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUsedQtyToComboCampaignCheckpointGroupOptionProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('combo_campaign_checkpoint_group_option_products', function (Blueprint $table) {
            $table->integer('used_qty')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('combo_campaign_checkpoint_group_option_products', function (Blueprint $table) {
            $table->dropColumn('used_qty');
        });
    }
}
