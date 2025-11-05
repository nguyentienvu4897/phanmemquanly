<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillPaymentDetailV11 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_payment_details', function (Blueprint $table) {
            $table->dropColumn('payment_delivery');
            $table->float('payment_delivery_money', 16, 2)->nullable();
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
            $table->dropColumn('payment_delivery_money');
        });
    }
}
