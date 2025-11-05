<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillPaymentRequestDetailV8 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_payment_request_details', function (Blueprint $table) {
            $table->float('market_cost', 16, 2)->default(0);
            $table->float('extra', 16, 2)->default(0);
            $table->float('payment_market_cost', 16, 2)->default(0);
            $table->float('payment_extra', 16, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_payment_request_details', function (Blueprint $table) {
            $table->dropColumn('market_cost');
            $table->dropColumn('extra');
            $table->dropColumn('payment_market_cost');
            $table->dropColumn('payment_extra');
        });
    }
}
