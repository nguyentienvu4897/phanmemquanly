<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableInvoicePayment2V1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('invoice_payment2', function (Blueprint $table) {
            $table->dropColumn('payment_time');
        });
        Schema::table('invoice_payment2', function (Blueprint $table) {
            $table->dateTime('payment_time')->nullable();
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('invoice_payment2', function (Blueprint $table) {
            $table->dropColumn('payment_time');
        });
    }
}
