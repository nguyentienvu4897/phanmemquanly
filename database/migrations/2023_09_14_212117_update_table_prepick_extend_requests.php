<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTablePrepickExtendRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('prepick_extend_request_details', function (Blueprint $table) {
            $table->bigInteger('contractable_id')->nullable();
            $table->string('contractable_code')->nullable();
            $table->string('contractable_type')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('prepick_extend_request_details', function (Blueprint $table) {
            $table->dropColumn('contractable_id');
            $table->dropColumn('contractable_code');
            $table->dropColumn('contractable_type');
        });
    }
}
