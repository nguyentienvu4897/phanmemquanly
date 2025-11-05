<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillPaymentRequestV6 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_payment_requests', function (Blueprint $table) {
//            $table->integer('type_object')->nullable();
            $table->integer('employee_id')->nullable();
            $table->string('employee_code')->nullable();
            $table->string('employee_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_payment_requests', function (Blueprint $table) {
//            $table->dropColumn('type_object');
            $table->dropColumn('employee_id');
            $table->dropColumn('employee_code');
            $table->dropColumn('employee_name');
        });
    }
}
