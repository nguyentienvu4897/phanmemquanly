<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnNationToAreasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('areas', function (Blueprint $table) {
            $table->unsignedBigInteger('nation_id')->after('province_id')->nullable();
            $table->string('nation_name')->after('nation_id')->nullable();
            $table->unsignedInteger('status')->after('nation_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('areas', function (Blueprint $table) {
            $table->dropColumn('nation_id');
            $table->dropColumn('nation_name');
            $table->dropColumn('status');
        });
    }
}
