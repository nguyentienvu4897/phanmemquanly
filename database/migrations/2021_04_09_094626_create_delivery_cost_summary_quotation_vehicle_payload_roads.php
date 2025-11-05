<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeliveryCostSummaryQuotationVehiclePayloadRoads extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('delivery_cost_summary_quotation_vehicle_payload_roads', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'dcsqvpr_dcsqvp')->references('id')->on('delivery_cost_summary_quotation_vehicle_payloads');

            $table->unsignedBigInteger('delivery_cost_summary_id');
            $table->foreign('delivery_cost_summary_id', 'dcsqvpr_dcs')->references('id')->on('delivery_cost_summaries');

            $table->unsignedBigInteger('road_id');
            $table->foreign('road_id', 'dcsqvpr_r')->references('id')->on('roads');

            $table->decimal('km', 10, 2);
            $table->decimal('cost', 16, 2);

            $table->unsignedBigInteger('vehicle_category_id');
            $table->foreign('vehicle_category_id', 'dcsqvpr_vc')->references('id')->on('vehicle_categories');
            $table->unsignedBigInteger('vehicle_payload_id');
            $table->foreign('vehicle_payload_id', 'dcsqvpr_vp')->references('id')->on('vehicle_payloads');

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
        Schema::dropIfExists('delivery_cost_summary_quotation_vehicle_payload_roads');
    }
}
