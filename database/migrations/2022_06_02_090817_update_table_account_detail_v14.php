<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableAccountDetailV14 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('account_details', function (Blueprint $table) {
            $table->bigInteger('employee_company_id')->nullable()->after('employee_id');
            $table->bigInteger('employee_department_id')->nullable()->after('employee_company_id');
            $table->bigInteger('employee_part_id')->nullable()->after('employee_department_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('account_details', function (Blueprint $table) {
            $table->dropColumn('employee_company_id');
            $table->dropColumn('employee_department_id');
            $table->dropColumn('employee_part_id');
        });
    }
}
