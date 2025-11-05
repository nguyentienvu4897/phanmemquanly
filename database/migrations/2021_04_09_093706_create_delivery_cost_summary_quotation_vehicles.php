<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeliveryCostSummaryQuotationVehicles extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('delivery_cost_summary_quotation_vehicles', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'dcsqv_dcsq')->references('id')->on('delivery_cost_summary_quotations');

            $table->unsignedBigInteger('delivery_cost_summary_id');
            $table->foreign('delivery_cost_summary_id', 'dcsqv_dcs')->references('id')->on('delivery_cost_summaries');

            $table->unsignedBigInteger('vehicle_category_id');
            $table->foreign('vehicle_category_id', 'dcsqv_vc')->references('id')->on('vehicle_categories');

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
        Schema::dropIfExists('delivery_cost_summary_quotation_vehicles');
    }
}
