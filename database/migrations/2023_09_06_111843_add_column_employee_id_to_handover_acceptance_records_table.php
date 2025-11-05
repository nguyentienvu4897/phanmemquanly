<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnEmployeeIdToHandoverAcceptanceRecordsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('handover_acceptance_records', function (Blueprint $table) {
            $table->bigInteger('employee_id')->after('employee_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('handover_acceptance_records', function (Blueprint $table) {
            $table->dropColumn('employee_id');
        });
    }
}
