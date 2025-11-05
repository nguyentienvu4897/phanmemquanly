<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsProjectPercentCommissionToSupportAccountingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('support_accounting', function (Blueprint $table) {
            $table->decimal('project_department_percent', 5)->default(0);
            $table->decimal('project_department_commission', 16)->default(0);
            $table->decimal('project_company_percent', 5)->default(0);
            $table->decimal('project_company_commission', 16)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('support_accounting', function (Blueprint $table) {
            $table->dropColumn('project_department_percent');
            $table->dropColumn('project_department_commission');
            $table->dropColumn('project_company_percent');
            $table->dropColumn('project_company_commission');
        });
    }
}
