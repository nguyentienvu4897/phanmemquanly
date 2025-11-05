<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPaymentOverDueDate extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_contracts', function (Blueprint $table) {
            $table->dateTime('payment_overdue_date')->nullable();
        });

        Schema::table('wr_service_contracts', function (Blueprint $table) {
            $table->dateTime('payment_overdue_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('firm_contracts', function (Blueprint $table) {
            $table->dropColumn('payment_overdue_date');
        });

        Schema::table('wr_service_contracts', function (Blueprint $table) {
            $table->dropColumn('payment_overdue_date');
        });
    }
}
