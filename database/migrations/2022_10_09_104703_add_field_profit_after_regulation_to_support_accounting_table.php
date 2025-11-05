<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldProfitAfterRegulationToSupportAccountingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('support_accounting', function (Blueprint $table) {
            $table->decimal('profit_after_regulation_department_percent_regulation', 5)->default(0);
            $table->decimal('profit_after_regulation_department_percent_requested', 5)->default(0);
            $table->decimal('profit_after_regulation_department_percent_approved', 5)->default(0);
            $table->decimal('profit_after_regulation_department_amount', 15)->default(0);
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
            $table->dropColumn('profit_after_regulation_department_percent_regulation');
            $table->dropColumn('profit_after_regulation_department_percent_requested');
            $table->dropColumn('profit_after_regulation_department_percent_approved');
            $table->dropColumn('profit_after_regulation_department_amount');
        });
    }
}
