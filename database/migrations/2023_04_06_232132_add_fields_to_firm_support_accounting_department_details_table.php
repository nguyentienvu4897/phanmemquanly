<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToFirmSupportAccountingDepartmentDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_support_accounting_department_details', function (Blueprint $table) {
            $table->decimal('month_employee_percent', 5)->default(0);
            $table->decimal('month_part_lead_percent', 5)->default(0);
            $table->decimal('month_department_deputy_percent', 5)->default(0);
            $table->decimal('month_department_lead_percent', 5)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('firm_support_accounting_department_details', function (Blueprint $table) {
            $table->dropColumn('month_employee_percent');
            $table->dropColumn('month_part_lead_percent');
            $table->dropColumn('month_department_deputy_percent');
            $table->dropColumn('month_department_lead_percent');
        });
    }
}
