<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableHandOverWorkDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hand_over_work_details', function (Blueprint $table) {
            $table->bigInteger('hand_over_work_id');
            $table->dropColumn('receiver_id');
            $table->dropColumn('department_receiver_id');
            $table->dropColumn('department_percent');
            $table->dropColumn('employee_percent');
            $table->tinyInteger('type')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hand_over_work_details', function (Blueprint $table) {
            $table->dropColumn('hand_over_work_id');
        });
    }
}
