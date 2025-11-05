<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillPaymentRequestV7 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_payment_requests', function (Blueprint $table) {
            $table->integer('manage_approved_id')->nullable();
            $table->integer('accounting_approved_id')->nullable();
            $table->integer('chief_accounting_approved_id')->nullable();
            $table->integer('board_of_manager_approved_id')->nullable();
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
            $table->dropColumn('manage_approved_id');
            $table->dropColumn('accounting_approved_id');
            $table->dropColumn('chief_accounting_approved_id');
            $table->dropColumn('board_of_manager_approved_id');
        });
    }
}
