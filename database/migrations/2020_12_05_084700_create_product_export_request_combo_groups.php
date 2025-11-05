<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductExportRequestComboGroups extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_export_request_combo_groups', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('product_export_request_combos');

            $table->unsignedBigInteger('product_export_request_id');
            $table->foreign('product_export_request_id', 'per_percg')->references('id')->on('product_export_requests');

            $table->unsignedBigInteger('combo_campaign_id');
            $table->foreign('combo_campaign_id', 'cc_percg')->references('id')->on('combo_campaigns');

            $table->unsignedBigInteger('combo_group_id');
            $table->foreign('combo_group_id', 'cccg_percg')->references('id')->on('combo_campaign_checkpoint_groups');

            $table->unsignedBigInteger('selected_option');
            $table->foreign('selected_option', 'cccgo_percg')->references('id')->on('combo_campaign_checkpoint_group_options');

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
        Schema::dropIfExists('product_export_request_combo_groups');
    }
}
