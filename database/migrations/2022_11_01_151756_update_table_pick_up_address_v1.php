<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTablePickUpAddressV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pick_up_addresses', function (Blueprint $table) {
            $table->string('address')->nullable()->change();
            $table->bigInteger('start_port_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pick_up_addresses', function (Blueprint $table) {
            $table->string('address')->change();
            $table->bigInteger('start_port_id')->change();
        });
    }
}
