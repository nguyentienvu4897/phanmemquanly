<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdatePositionTransferV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('position_transfers', function (Blueprint $table) {
            $table->bigInteger('position_inventory_id')->nullable();
        });
        Schema::table('position_transfer_details', function (Blueprint $table) {
            $table->bigInteger('position_inventory_result_id')->nullable();
        });
        Schema::table('tmp_position_transfer_details', function (Blueprint $table) {
            $table->bigInteger('position_inventory_result_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('position_transfers', function (Blueprint $table) {
            $table->dropColumn('position_inventory_id');
        });
        Schema::table('position_transfer_details', function (Blueprint $table) {
            $table->dropColumn('position_inventory_result_id');
        });
        Schema::table('tmp_position_transfer_details', function (Blueprint $table) {
            $table->dropColumn('position_inventory_result_id');
        });
    }
}
