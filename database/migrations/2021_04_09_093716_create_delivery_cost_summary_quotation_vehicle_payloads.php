<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeliveryCostSummaryQuotationVehiclePayloads extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('delivery_cost_summary_quotation_vehicle_payloads', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'dcsqvp_dcsqv')->references('id')->on('delivery_cost_summary_quotation_vehicles');

            $table->unsignedBigInteger('delivery_cost_summary_id');
            $table->foreign('delivery_cost_summary_id', 'dcsqvp_dcs')->references('id')->on('delivery_cost_summaries');

            $table->unsignedBigInteger('vehicle_payload_id');
            $table->foreign('vehicle_payload_id', 'dcsqvp_vp')->references('id')->on('vehicle_payloads');

            $table->decimal('extra_price', 16, 2);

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
        Schema::dropIfExists('delivery_cost_summary_quotation_vehicle_payloads');
    }
}
