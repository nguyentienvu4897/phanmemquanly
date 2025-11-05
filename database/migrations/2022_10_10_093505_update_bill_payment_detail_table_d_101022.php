<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateBillPaymentDetailTableD101022 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_payment_details', function (Blueprint $table) {
            $table->decimal('money', 16)->default(0)->nullable();
            $table->decimal('money_exchange', 16)->default(0)->nullable();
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
            $table->dropColumn('money', 16);
            $table->dropColumn('money_exchange', 16);
        });
    }
}
