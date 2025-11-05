<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDeliveryPlaceIdColumnToWarrantyRepairHandleRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warranty_repair_handle_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('delivery_place_id')->after('customer_contact_phones')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warranty_repair_handle_requests', function (Blueprint $table) {
            $table->dropColumn('delivery_place_id');
        });
    }
}
