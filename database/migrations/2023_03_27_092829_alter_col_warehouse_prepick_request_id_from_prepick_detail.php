<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterColWarehousePrepickRequestIdFromPrepickDetail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('prepick_details', function (Blueprint $table) {
            $table->dropColumn('warehouse_prepick_request_id');
            $table->unsignedBigInteger('objectable_id')->nullable();
            $table->string('objectable_type')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('prepick_details', function (Blueprint $table) {
            $table->unsignedBigInteger('warehouse_prepick_request_id')->nullable();
            $table->dropColumn('objectable_id');
            $table->strdropColumning('objectable_type');
        });
    }
}
