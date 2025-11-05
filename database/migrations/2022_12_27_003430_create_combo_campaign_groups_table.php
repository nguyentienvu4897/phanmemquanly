<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateComboCampaignGroupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('combo_campaign_groups', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('combo_campaign_id');
            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('combo_campaigns');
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
        Schema::dropIfExists('combo_campaign_groups');
    }
}
