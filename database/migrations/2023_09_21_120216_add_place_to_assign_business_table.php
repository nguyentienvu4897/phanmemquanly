<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPlaceToAssignBusinessTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assign_business', function (Blueprint $table) {
            $table->string('place')->after('code')->nullable();
            $table->string('place_lat')->after('place')->nullable();
            $table->string('place_lng')->after('place_lat')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('assign_business', function (Blueprint $table) {
            //
        });
    }
}
