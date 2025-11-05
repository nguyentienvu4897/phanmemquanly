<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddApproveTimeColumnToPositionInventoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('position_inventories', function (Blueprint $table) {
            $table->dateTime('approve_time')->nullable();
        });
        Schema::table('self_inventories', function (Blueprint $table) {
            $table->dateTime('approve_time')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('position_inventories', function (Blueprint $table) {
            $table->dropColumn('approve_time');
        });
        Schema::table('self_inventories', function (Blueprint $table) {
            $table->dropColumn('approve_time');
        });
    }
}
