<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDriverToWarehouseExports extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_exports', function (Blueprint $table) {
            $table->unsignedBigInteger('driver_id')->nullable();
            $table->foreign('driver_id')->references('id')->on('drives');
            $table->unsignedBigInteger('company_driver_id')->nullable();
            $table->foreign('company_driver_id')->references('id')->on('employee_infos');
            $table->string('driver_name')->nullable();
            $table->string('driver_phone')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_exports', function (Blueprint $table) {
            $table->dropForeign(['drive_id']);
            $table->dropColumn('drive_id');
            $table->dropForeign(['company_driver_id']);
            $table->dropColumn('company_driver_id');
            $table->dropColumn('driver_name');
            $table->dropColumn('driver_phone');
        });
    }
}
