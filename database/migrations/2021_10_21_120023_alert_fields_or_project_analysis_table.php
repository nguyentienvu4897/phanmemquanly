<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlertFieldsOrProjectAnalysisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('project_analysis', function (Blueprint $table) {
            $table->decimal('project_department_commission', 16, 2)->default(0)->comment('hoa hồng phòng ban')->change();
            $table->decimal('project_department_percent', 5, 2)->default(0)->after('project_department_commission')->comment('% hoa hồng phòng ban');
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
            $table->dropColumn('project_department_percent');
        });
    }
}
