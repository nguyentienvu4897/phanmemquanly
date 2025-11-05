<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillAdjustDeptV7 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_adjust_depts', function (Blueprint $table) {
            $table->bigInteger('addition_accounting_request_id')->nullable();
            $table->string('addition_accounting_request_code')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_adjust_depts', function (Blueprint $table) {
            $table->dropColumn('addition_accounting_request_id');
            $table->dropColumn('addition_accounting_request_code');
        });
    }
}
