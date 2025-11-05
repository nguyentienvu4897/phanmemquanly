<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldAccountingDataJsonToProjectAnalysisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('project_analysis', function (Blueprint $table) {
            $table->text('accounting_data_json')->nullable()->after('project_company_percent');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('project_analysis', function (Blueprint $table) {
            $table->dropColumn('accounting_data_json');
        });
    }
}
