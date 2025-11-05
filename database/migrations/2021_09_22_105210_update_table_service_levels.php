<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableServiceLevels extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_levels', function (Blueprint $table) {
            $table->dropColumn('quota_work');
            $table->dropColumn('key_word');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('service_levels', function (Blueprint $table) {
            $table->float('quota', 12, 2);
            $table->string('key_word');
        });
    }
}
