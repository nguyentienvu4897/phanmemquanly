<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddForeignInEmployeeInfos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employee_infos', function (Blueprint $table) {
            $table->bigInteger('part_id')->unsigned()->change();
            $table->bigInteger('team_id')->unsigned()->change();
            $table->bigInteger('major_id')->unsigned()->change();
            $table->bigInteger('department_id')->unsigned()->change();
            $table->bigInteger('bank_province')->unsigned()->change();
            $table->foreign('part_id')->references('id')->on('parts');
            $table->foreign('team_id')->references('id')->on('teams');
            $table->foreign('major_id')->references('id')->on('majors');
            $table->foreign('department_id')->references('id')->on('departments');
            $table->foreign('bank_province')->references('id')->on('provinces');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('employee_infos', function (Blueprint $table) {
            $table->dropForeign(['part_id']);
            $table->dropForeign(['team_id']);
            $table->dropForeign(['major_id']);
            $table->dropForeign(['department_id']);
            $table->dropForeign(['bank_province']);
        });
    }
}
