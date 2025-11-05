<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableRootOrderRequestV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('root_order_requests', function (Blueprint $table) {
            $table->dateTime('received_time')->nullable();
            $table->dateTime('department_received_time')->nullable();
            $table->renameColumn('department_approver_time', 'department_approved_time');
            $table->renameColumn('approver_time', 'approved_time');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('root_order_requests', function (Blueprint $table) {
            $table->dropColumn('received_time');
            $table->dropColumn('department_received_time');
        });
    }
}
