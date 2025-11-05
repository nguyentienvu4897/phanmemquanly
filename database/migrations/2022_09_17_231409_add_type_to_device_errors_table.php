<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTypeToDeviceErrorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('device_errors', function (Blueprint $table) {
            $table->tinyInteger('type')->after('recipe_work_norm');
            $table->dropColumn('description');
            $table->dropColumn('reason');
            $table->dropColumn('solution');
            $table->dropColumn('group_error_id');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('device_errors', function (Blueprint $table) {
            //
        });
    }
}
