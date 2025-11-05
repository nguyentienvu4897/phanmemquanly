<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTablePrepickTransfer2V1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('prepick_transfer2', function (Blueprint $table) {
            if (Schema::hasColumn('prepick_transfer2', 'created_by')) {
                $table->dropForeign(['created_by']);
            }
            if (Schema::hasColumn('prepick_transfer2', 'updated_by')) {
                $table->dropForeign(['updated_by']);
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('prepick_transfer2', function (Blueprint $table) {
            //
        });
    }
}
