<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnConfigsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('configs', function (Blueprint $table) {
            $table->tinyInteger('is_equipment')->nullable();
            $table->tinyInteger('is_repair')->nullable();
            $table->tinyInteger('is_project')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('configs', function (Blueprint $table) {
            $table->dropColumn('is_equipment');
            $table->dropColumn('is_repair');
            $table->dropColumn('is_project');
        });
    }
}
