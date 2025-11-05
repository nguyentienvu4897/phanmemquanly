<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableHandOverWorkDetailEmployees extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hand_over_work_detail_employees', function (Blueprint $table) {
            $table->tinyInteger('is_acceptance')->default(0);
            $table->bigInteger('acceptancer_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hand_over_work_detail_employees', function (Blueprint $table) {
            $table->dropColumn('is_acceptance');
            $table->dropColumn('acceptancer_id');
        });
    }
}
