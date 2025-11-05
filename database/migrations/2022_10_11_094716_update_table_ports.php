<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTablePorts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     
     */
    public function up()
    {
        Schema::table('ports', function (Blueprint $table) {
            $table->tinyInteger('is_end_port')->default(0);
            $table->tinyInteger('group_end_port')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ports', function (Blueprint $table) {
            $table->dropColumn('is_end_port');
            $table->dropColumn('group_end_port');
        });
    }
}
