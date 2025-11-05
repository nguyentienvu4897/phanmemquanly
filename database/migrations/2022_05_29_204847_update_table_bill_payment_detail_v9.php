<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillPaymentDetailV9 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_payment_details', function (Blueprint $table) {
            $table->float('diff_employee', 16, 2)->default(0);
            $table->float('commission_month', 16, 2)->default(0);
            $table->float('commission_quarter', 16, 2)->default(0);
            $table->float('commission_bonus_quarter', 16, 2)->default(0);
            $table->float('payment_diff_employee', 16, 2)->default(0);
            $table->float('payment_commission_month', 16, 2)->default(0);
            $table->float('payment_commission_quarter', 16, 2)->default(0);
            $table->float('payment_commission_bonus_quarter', 16, 2)->default(0);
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
            $table->dropColumn('diff_employee');
            $table->dropColumn('commission_month');
            $table->dropColumn('commission_quarter');
            $table->dropColumn('commission_bonus_quarter');
            $table->dropColumn('payment_diff_employee');
            $table->dropColumn('payment_commission_month');
            $table->dropColumn('payment_commission_quarter');
            $table->dropColumn('payment_commission_bonus_quarter');
        });
    }
}
