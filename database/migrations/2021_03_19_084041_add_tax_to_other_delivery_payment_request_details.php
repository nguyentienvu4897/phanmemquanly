<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTaxToOtherDeliveryPaymentRequestDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('other_delivery_payment_request_details', function (Blueprint $table) {
            $table->decimal('tax')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('other_delivery_payment_request_details', function (Blueprint $table) {
            $table->dropColumn('tax');
        });
    }
}
