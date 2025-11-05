<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddApproverToDeliveryContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('delivery_contracts', function (Blueprint $table) {
            $table->text('approver_comment')->nullable();
            $table->unsignedBigInteger('approver_id')->nullable();
            $table->foreign('approver_id')->references('id')->on('employees');
            $table->dateTime('approved_time')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('delivery_contracts', function (Blueprint $table) {
            $table->dropColumn('approver_comment');
            $table->dropForeign(['approver_id']);
            $table->dropColumn('approver_id');
            $table->dropColumn('approved_time');
        });
    }
}
