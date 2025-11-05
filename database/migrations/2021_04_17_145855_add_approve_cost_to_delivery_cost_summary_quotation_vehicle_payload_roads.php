<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddApproveCostToDeliveryCostSummaryQuotationVehiclePayloadRoads extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('delivery_cost_summary_quotation_vehicle_payload_roads', function (Blueprint $table) {
            $table->decimal('approve_cost', 16, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('delivery_cost_summary_quotation_vehicle_payload_roads', function (Blueprint $table) {
            $table->dropColumn('approve_cost');
        });
    }
}
