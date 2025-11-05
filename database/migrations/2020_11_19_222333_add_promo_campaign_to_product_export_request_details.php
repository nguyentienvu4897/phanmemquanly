<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPromoCampaignToProductExportRequestDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_export_request_details', function (Blueprint $table) {
            $table->unsignedBigInteger('promo_campaign_id')->nullable();
            $table->foreign('promo_campaign_id')->references('id')->on('promo_campaigns');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_export_request_details', function (Blueprint $table) {
            $table->dropForeign(['promo_campaign_id']);
            $table->dropColumn('promo_campaign_id');
        });
    }
}
