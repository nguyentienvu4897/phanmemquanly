<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableOrderSummary2V3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_summary2', function (Blueprint $table) {
            $table->dropForeign(['approver_id']);

        });
        Schema::table('order_summary2', function (Blueprint $table) {
            $table->bigInteger('approver_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_summary2', function (Blueprint $table) {
            $table->bigInteger('approver_id');
        });
    }
}
