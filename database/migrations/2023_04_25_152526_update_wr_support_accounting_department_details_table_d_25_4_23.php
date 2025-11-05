<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateWrSupportAccountingDepartmentDetailsTableD25423 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_support_accounting_department_details', function (Blueprint $table) {
            $table->decimal('month_employee_percent',5,2)->default(0)->after('diff_department_lead_percent');
            $table->decimal('month_part_lead_percent',5,2)->default(0)->after('month_employee_percent');
            $table->decimal('month_department_lead_percent',5,2)->default(0)->after('month_part_lead_percent');
            $table->decimal('month_department_deputy_percent',5,2)->default(0)->after('month_department_lead_percent');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
