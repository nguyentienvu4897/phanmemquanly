<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldCompanyDepartmentToDeclareDebtBeginningTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('declare_debt_beginning', function (Blueprint $table) {
            $table->integer('company_id')->nullable();
            $table->integer('department_id')->nullable();
            $table->integer('part_id')->nullable();
        });

        $contracts = \App\Model\Accounting\DeclareDebtBeginning::query()->with('deptable.employee_create.info');
        $contracts->chunk(500, function ($items) {
            foreach ($items as $item) {
                $info = $item->deptable->employee_create->info;
                $item->company_id = $info->company_id;
                $item->department_id = $info->department_id;
                $item->part_id = $info->part_id;
                $item->save();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('declare_debt_beginning', function (Blueprint $table) {
            $table->dropColumn('company_id');
            $table->dropColumn('department_id');
            $table->dropColumn('part_id');
        });
    }
}
