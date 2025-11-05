<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableServiceMaintainLevels extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('service_maintain_levels', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('service_maintain_id');
            $table->integer('service_level_id');
            $table->integer('note_maintenance_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('service_maintain_levels');
    }
}
