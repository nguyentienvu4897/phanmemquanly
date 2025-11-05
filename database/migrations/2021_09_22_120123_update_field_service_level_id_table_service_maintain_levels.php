<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateFieldServiceLevelIdTableServiceMaintainLevels extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_maintain_levels', function (Blueprint $table) {
            $table->renameColumn('service_level_id', 'level_id');
            $table->renameColumn('level', 'order');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('service_maintain_levels', function (Blueprint $table) {
            $table->renameColumn('level_id', 'service_level_id');
            $table->renameColumn('order', 'level');
        });
    }
}
