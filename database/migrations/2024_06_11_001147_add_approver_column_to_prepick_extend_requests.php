<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddApproverColumnToPrepickExtendRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('prepick_extend_requests', function (Blueprint $table) {
            $table->bigInteger('manager_approver_id')->nullable();
            $table->dateTime('manager_approved_time')->after('manager_approver_id')->nullable();
            $table->text('manager_approved_comment')->after('manager_approved_time')->nullable();
            $table->bigInteger('board_of_manager_approver_id')->after('manager_approved_comment')->nullable();
            $table->dateTime('board_of_manager_approved_time')->after('board_of_manager_approver_id')->nullable();
            $table->text('board_of_manager_approved_comment')->after('board_of_manager_approved_time')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('prepick_extend_requests', function (Blueprint $table) {
            $table->dropColumn('manager_approver_id');
            $table->dropColumn('manager_approved_time');
            $table->dropColumn('manager_approved_comment');
            $table->dropColumn('board_of_manager_approver_id');
            $table->dropColumn('board_of_manager_approved_time');
            $table->dropColumn('board_of_manager_approved_comment');
        });
    }
}
