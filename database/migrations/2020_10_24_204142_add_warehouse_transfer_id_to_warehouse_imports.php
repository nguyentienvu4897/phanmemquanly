<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddWarehouseTransferIdToWarehouseImports extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_imports', function (Blueprint $table) {
            $table->unsignedBigInteger('warehouse_transfer_id')->nullable();
            $table->foreign('warehouse_transfer_id')->references('id')->on('warehouse_transfers');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_imports', function (Blueprint $table) {
            $table->dropForeign(['warehouse_transfer_id']);
            $table->dropColumn('warehouse_transfer_id');
        });
    }
}
