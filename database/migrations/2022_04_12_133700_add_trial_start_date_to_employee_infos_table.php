<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTrialStartDateToEmployeeInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employee_infos', function (Blueprint $table) {
            $table->date('trial_start_date')->nullable();
            $table->date('sign_official_contract_date')->nullable();
            $table->integer('month_punish_discipline')->nullable();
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
            $table->dropColumn('trial_start_date');
            $table->dropColumn('sign_official_contract_date');
            $table->dropColumn('month_punish_discipline');
        });
    }
}
