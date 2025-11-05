<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateWrAssignTaskV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_assign_tasks', function (Blueprint $table) {
            $table->time('shift_from')->nullable()->change();
            $table->time('shift_to')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_assign_tasks', function (Blueprint $table) {
            //
        });
    }
}
