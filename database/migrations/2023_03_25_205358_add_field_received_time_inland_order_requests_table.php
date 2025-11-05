<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldReceivedTimeInlandOrderRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_order_requests', function (Blueprint $table) {
            $table->dateTime('received_time')->nullable();
            $table->bigInteger('department_approver_id')->nullable()->unsigned()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inland_order_requests', function (Blueprint $table) {
            $table->dropColumn('received_time');
        });
    }
}
