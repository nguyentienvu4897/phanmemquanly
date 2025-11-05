<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterFieldInTmpPrepickChangeDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tmp_prepick_change_details', function (Blueprint $table) {
            $table->integer('prepick_qty');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tmp_prepick_change_details', function (Blueprint $table) {
            $table->dropColumn('prepick_qty');
        });
    }
}
