<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableHandOverWorks extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hand_over_works', function (Blueprint $table) {
            $table->text('attachments')->nullable();
            $table->string('code')->nullable();
            $table->tinyInteger('status')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hand_over_works', function (Blueprint $table) {
            $table->dropColumn('attachments');
            $table->dropColumn('code');
            $table->dropColumn('status');
        });
    }
}
