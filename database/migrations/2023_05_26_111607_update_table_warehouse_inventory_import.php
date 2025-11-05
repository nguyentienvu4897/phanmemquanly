<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWarehouseInventoryImport extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_inventory_imports', function (Blueprint $table) {
            $table->bigInteger('approver_id')->nullable();
            $table->dateTime('approved_time')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_inventory_imports', function (Blueprint $table) {
            $table->dropColumn('approver_id');
            $table->dropColumn('approved_time');
        });
    }
}
