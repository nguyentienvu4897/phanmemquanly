<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDirectExportToWarehouses extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouses', function (Blueprint $table) {
            $table->boolean('can_direct_export')->default(false);
            $table->unsignedBigInteger('direct_export_position_id')->nullable();
            $table->foreign('direct_export_position_id')->references('id')->on('positions');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouses', function (Blueprint $table) {
            $table->dropColumn('can_direct_export');
            $table->dropForeign(['direct_export_position_id']);
            $table->dropColumn('direct_export_position_id');
        });
    }
}
