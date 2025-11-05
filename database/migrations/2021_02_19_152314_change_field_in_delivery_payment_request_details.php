<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeFieldInDeliveryPaymentRequestDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('delivery_payment_request_details', function (Blueprint $table) {
            $table->dropColumn('payer_company_amount');
            $table->dropColumn('payer_employee_amount');
            $table->dropForeign(['product_export_id']);
            $table->dropColumn('product_export_id');
            $table->dropForeign(['employee_id']);
            $table->dropColumn('employee_id');
            $table->unsignedBigInteger('delivery_trip_id');
            $table->foreign('delivery_trip_id')->references('id')->on('delivery_trips');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('delivery_payment_request_details', function (Blueprint $table) {
            $table->decimal('payer_company_amount', 16, 2)->default(0);
            $table->decimal('payer_employee_amount', 16, 2)->default(0);
            $table->unsignedBigInteger('product_export_id')->nullable();
            $table->foreign('product_export_id')->references('id')->on('product_exports');
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->foreign('employee_id')->references('id')->on('employees');
            $table->dropForeign(['delivery_trip_id']);
            $table->dropColumn('delivery_trip_id');
        });
    }
}
