<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnBusinessTargetForDepartmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('business_target_for_departments', function (Blueprint $table) {
            $table->bigInteger('plan_department_id')->nullable();
            $table->string('plan_department_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('business_target_for_departments', function (Blueprint $table) {
            $table->dropColumn('plan_department_id');
            $table->dropColumn('plan_department_name');
        });
    }
}
