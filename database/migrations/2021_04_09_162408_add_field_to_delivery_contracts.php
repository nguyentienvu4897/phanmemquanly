<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldToDeliveryContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('delivery_contracts', function (Blueprint $table) {
            $table->integer('type')->default(1);

            $table->unsignedBigInteger('delivery_cost_summary_id')->nullable();
            $table->foreign('delivery_cost_summary_id', 'dc_dcs')->references('id')->on('delivery_cost_summaries');

            $table->unsignedBigInteger('delivery_cost_summary_quotation_id')->nullable();
            $table->foreign('delivery_cost_summary_quotation_id', 'dc_dcsq')->references('id')->on('delivery_cost_summary_quotations');

            $table->unsignedBigInteger('parent_contract_id')->nullable();
            $table->foreign('parent_contract_id', 'dc_dc')->references('id')->on('delivery_contracts');

            $table->longText('template')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('delivery_contracts', function (Blueprint $table) {
            $table->dropColumn('type');

            $table->dropForeign('dc_dcs');
            $table->dropColumn('delivery_cost_summary_id');

            $table->dropForeign('dc_dcsq');
            $table->dropColumn('delivery_cost_summary_quotation_id');

            $table->dropForeign('dc_dc');
            $table->dropColumn('parent_contract_id');

            $table->dropColumn('template');
        });
    }
}
