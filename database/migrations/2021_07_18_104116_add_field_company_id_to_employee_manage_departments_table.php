<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldCompanyIdToEmployeeManageDepartmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employee_manage_departments', function (Blueprint $table) {
            $table->unsignedBigInteger('company_id')->default(1)->after('department_id');
            $table->foreign('company_id')->references('id')->on('companies');
        });

        Schema::table('employee_manage_parts', function (Blueprint $table) {
            $table->unsignedBigInteger('company_id')->default(1)->after('part_id');
            $table->foreign('company_id')->references('id')->on('companies');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('employee_manage_departments', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
            $table->dropColumn('company_id');
        });

        Schema::table('employee_manage_parts', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
            $table->dropColumn('company_id');
        });
    }
}
