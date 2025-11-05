<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillPaymentDetailV14 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_payment_details', function (Blueprint $table) {
            if (!Schema::hasColumn('bill_payment_details', 'delivery_trip_accounting_id')) {
                $table->bigInteger('delivery_trip_accounting_id')->nullable();
            }
            if (!Schema::hasColumn('bill_payment_details', 'delivery_trip_accounting_code')) {
                $table->string('delivery_trip_accounting_code')->nullable();
            }
            if (!Schema::hasColumn('bill_payment_details', 'other_delivery_trip_accounting_id')) {
                $table->string('other_delivery_trip_accounting_id')->nullable();
            }
            if (!Schema::hasColumn('bill_payment_details', 'other_delivery_trip_accounting_code')) {
                $table->string('other_delivery_trip_accounting_code')->nullable();
            }
            if (!Schema::hasColumn('bill_payment_details', 'bill_payment_request_detail_id')) {
                $table->string('bill_payment_request_detail_id')->nullable();
            }
        });

        Schema::table('bill_payment_authorization_details', function (Blueprint $table) {
            if (!Schema::hasColumn('bill_payment_authorization_details', 'delivery_trip_accounting_id')) {
                $table->string('delivery_trip_accounting_id')->nullable();
            }
            if (!Schema::hasColumn('bill_payment_authorization_details', 'delivery_trip_accounting_code')) {
                $table->string('delivery_trip_accounting_code')->nullable();
            }
            if (!Schema::hasColumn('bill_payment_authorization_details', 'other_delivery_trip_accounting_id')) {
                $table->string('other_delivery_trip_accounting_id')->nullable();
            }
            if (!Schema::hasColumn('bill_payment_authorization_details', 'other_delivery_trip_accounting_code')) {
                $table->string('other_delivery_trip_accounting_code')->nullable();
            }
            if (!Schema::hasColumn('bill_payment_authorization_details', 'bill_payment_request_detail_id')) {
                $table->string('bill_payment_request_detail_id')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_payment_details', function (Blueprint $table) {
            $table->dropColumn('delivery_trip_accounting_id');
            $table->dropColumn('delivery_trip_accounting_code');
            $table->dropColumn('other_delivery_trip_accounting_id');
            $table->dropColumn('other_delivery_trip_accounting_code');
            $table->dropColumn('bill_payment_request_detail_id');
        });

        Schema::table('bill_payment_authorization_details', function (Blueprint $table) {
            $table->dropColumn('delivery_trip_accounting_id');
            $table->dropColumn('delivery_trip_accounting_code');
            $table->dropColumn('other_delivery_trip_accounting_id');
            $table->dropColumn('other_delivery_trip_accounting_code');
            $table->dropColumn('bill_payment_request_detail_id');
        });
    }
}
