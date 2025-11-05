<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameQtyToComboCampaignProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('combo_campaign_products', function (Blueprint $table) {
            $table->renameColumn('qty', 'max_qty');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('combo_campaign_products', function (Blueprint $table) {
            $table->renameColumn('max_qty', 'qty');
        });
    }
}
