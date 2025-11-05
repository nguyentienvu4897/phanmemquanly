<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropWorkCoefficientInInstallSummaryEmployees extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('install_summary_employees', function (Blueprint $table) {
            $table->dropColumn('work_coefficient');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('install_summary_employees', function (Blueprint $table) {
            $table->decimal('work_coefficient', 9, 3)->default(0);
        });
    }
}
