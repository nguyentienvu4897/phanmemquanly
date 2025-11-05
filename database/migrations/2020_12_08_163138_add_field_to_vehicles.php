<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldToVehicles extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->integer('driver_type')->default(1);
            $table->unsignedBigInteger('owner')->nullable()->change();
            $table->dropForeign(['drive_id']);
            $table->dropColumn('drive_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropColumn('driver_type');
            $table->unsignedBigInteger('drive_id')->nullable();
            $table->foreign('drive_id')->references('id')->on('drives');
        });
    }
}
