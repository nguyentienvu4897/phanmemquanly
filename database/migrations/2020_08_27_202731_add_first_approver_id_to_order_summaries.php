<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFirstApproverIdToOrderSummaries extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_summaries', function (Blueprint $table) {
            $table->unsignedBigInteger('first_approver_id');
            $table->foreign('first_approver_id')->references('id')->on('employees');
            $table->string('comment')->nullable();
            $table->integer('type')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_summaries', function (Blueprint $table) {
            $table->dropForeign(['first_approver_id']);
            $table->dropColumn('first_approver_id');
            $table->dropColumn('comment');
            $table->dropColumn('type');
        });
    }
}
