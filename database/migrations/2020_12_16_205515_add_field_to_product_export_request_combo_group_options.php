<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldToProductExportRequestComboGroupOptions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_export_request_combo_group_options', function (Blueprint $table) {
            $table->boolean('is_selected');
            $table->unsignedBigInteger('combo_option_id');
            $table->foreign('combo_option_id', 'cccgo_percgo')->references('id')->on('combo_campaign_checkpoint_group_options');
            $table->unsignedBigInteger('product_export_request_id');
            $table->foreign('product_export_request_id', 'per_ccgo')->references('id')->on('product_export_requests');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_export_request_combo_group_options', function (Blueprint $table) {
            $table->dropColumn('is_selected');
            $table->dropForeign('cccgo_percgo');
            $table->dropColumn('combo_option_id');
            $table->dropForeign('per_ccgo');
            $table->dropColumn('product_export_request_id');
        });
    }
}
