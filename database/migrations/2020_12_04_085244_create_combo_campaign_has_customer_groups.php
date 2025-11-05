<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateComboCampaignHasCustomerGroups extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('combo_campaign_has_customer_groups', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('customer_group_id');
            $table->foreign('customer_group_id')->references('id')->on('customer_groups');

            $table->unsignedBigInteger('combo_campaign_id');
            $table->foreign('combo_campaign_id')->references('id')->on('combo_campaigns');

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
        Schema::dropIfExists('combo_campaign_has_customer_groups');
    }
}
