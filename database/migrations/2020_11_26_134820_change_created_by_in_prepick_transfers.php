<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeCreatedByInPrepickTransfers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('prepick_transfers', function (Blueprint $table) {
           $table->dropForeign(['created_by']);
           $table->foreign('created_by')->references('id')->on('employees');
           $table->dropForeign(['updated_by']);
           $table->foreign('updated_by')->references('id')->on('employees');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('prepick_transfers', function (Blueprint $table) {
            //
        });
    }
}
