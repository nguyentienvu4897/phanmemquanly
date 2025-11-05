<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillPaymentAuthorizationDetailV3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_payment_authorization_details', function (Blueprint $table) {
            $table->float('diff_employee', 16, 2)->default(0);
            $table->float('commission_month', 16, 2)->default(0);
            $table->float('commission_quarter', 16, 2)->default(0);
            $table->float('commission_bonus_quarter', 16, 2)->default(0);
            $table->float('payment_diff_employee', 16, 2)->default(0);
            $table->float('payment_commission_month', 16, 2)->default(0);
            $table->float('payment_commission_quarter', 16, 2)->default(0);
            $table->float('payment_commission_bonus_quarter', 16, 2)->default(0);
            $table->string('account_number')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('bank_branch')->nullable();
            $table->bigInteger('employee_id');
            $table->string('employee_code');
            $table->string('employee_name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_payment_authorization_details', function (Blueprint $table) {
            $table->dropColumn('diff_employee');
            $table->dropColumn('commission_month');
            $table->dropColumn('commission_quarter');
            $table->dropColumn('commission_bonus_quarter');
            $table->dropColumn('payment_diff_employee');
            $table->dropColumn('payment_commission_month');
            $table->dropColumn('payment_commission_quarter');
            $table->dropColumn('payment_commission_bonus_quarter');
            $table->dropColumn('account_number');
            $table->dropColumn('bank_name');
            $table->dropColumn('bank_branch');
            $table->dropColumn('employee_id');
            $table->dropColumn('employee_code');
            $table->dropColumn('employee_name');
        });
    }
}
