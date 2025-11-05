<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEmployeeConcurrentlyPositionIdToEmployeeInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employee_infos', function (Blueprint $table) {
            $table->integer('employee_concurrently_position_id')->nullable();
            $table->date('date_issuance_tax')->nullable();
            $table->tinyInteger('vacation_start_date_type')->nullable();
            $table->tinyInteger('insurance_start_date_type')->nullable();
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
            $table->dropColumn('employee_concurrently_position_id');
            $table->dropColumn('date_issuance_tax');
            $table->dropColumn('vacation_start_date_type');
            $table->dropColumn('insurance_start_date_type');
        });
    }
}
