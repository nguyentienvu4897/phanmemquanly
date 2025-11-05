<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillPaymentAuthorizationDetailV4 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_payment_authorization_details', function (Blueprint $table) {
            $table->bigInteger('employee_id')->nullable()->change();
            $table->string('employee_code')->nullable()->change();
            $table->string('employee_name')->nullable()->change();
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
            $table->bigInteger('employee_id')->change();
            $table->string('employee_code')->change();
            $table->string('employee_name')->change();
        });
    }
}
