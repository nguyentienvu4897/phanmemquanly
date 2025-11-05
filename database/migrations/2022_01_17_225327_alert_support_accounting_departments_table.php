<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlertSupportAccountingDepartmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('support_accounting_departments', function (Blueprint $table) {
            $table->string('objectable_type')->after('department_id')->nullable();
            $table->renameColumn('department_id', 'objectable_id');
            $table->renameColumn('department_name', 'objectable_name');
        });

        \App\Model\Sale\SupportAccountingDepartment::query()->update(['objectable_type' => \App\Model\Common\Department::class]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('support_accounting_departments', function (Blueprint $table) {
            $table->dropColumn('objectable_type');
            $table->renameColumn('objectable_id', 'department_id');
            $table->renameColumn('objectable_name', 'department_name');
        });
    }
}
