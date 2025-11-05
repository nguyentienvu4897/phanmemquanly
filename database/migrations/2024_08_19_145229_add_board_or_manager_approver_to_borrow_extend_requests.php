<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBoardOrManagerApproverToBorrowExtendRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('borrow_extend_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('board_of_manager_approver_id')->nullable();
            $table->dateTime('board_of_manager_approved_time')->nullable();
            $table->text('board_of_manager_approved_comment')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('borrow_extend_requests', function (Blueprint $table) {
            $table->dropColumn('board_of_manager_approver_id');
            $table->dropColumn('board_of_manager_approved_time');
            $table->dropColumn('board_of_manager_approved_comment');
        });
    }
}
