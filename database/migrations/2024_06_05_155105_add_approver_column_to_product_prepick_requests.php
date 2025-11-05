<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddApproverColumnToProductPrepickRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_prepick_requests', function (Blueprint $table) {
            $table->bigInteger('manager_approver_id')->after('approved_time')->nullable();
            $table->dateTime('manager_approved_time')->after('manager_approver_id')->nullable();
            $table->bigInteger('board_of_manager_approver_id')->after('manager_approved_time')->nullable();
            $table->dateTime('board_of_manager_approved_time')->after('board_of_manager_approver_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_prepick_requests', function (Blueprint $table) {
            $table->dropColumn('manager_approver_id');
            $table->dropColumn('manager_approved_time');
            $table->dropColumn('board_of_manager_approver_id');
            $table->dropColumn('board_of_manager_approved_time');
        });
    }
}
