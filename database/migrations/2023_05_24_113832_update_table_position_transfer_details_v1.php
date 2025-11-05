<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTablePositionTransferDetailsV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('position_transfer_details', function (Blueprint $table) {
            $table->bigInteger('self_inventory_result_id')->nullable();
        });
        Schema::table('tmp_position_transfer_details', function (Blueprint $table) {
            $table->bigInteger('self_inventory_result_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('position_transfer_details', function (Blueprint $table) {
            $table->dropColumn('self_inventory_result_id');
        });
        Schema::table('tmp_position_transfer_details', function (Blueprint $table) {
            $table->dropColumn('self_inventory_result_id');
        });
    }
}
