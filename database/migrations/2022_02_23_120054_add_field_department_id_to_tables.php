<?php

use App\Model\Common\Department;
use App\Model\Sale\SettlementContractDepartment;
use App\Model\Sale\SupportAccountingDepartment;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldDepartmentIdToTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('support_accounting_departments', function (Blueprint $table) {
            $table->unsignedBigInteger('department_id')->after('objectable_name')->nullable();
        });

        $rows = SupportAccountingDepartment::all();
        foreach ($rows as $row) {
            if ($row->objectable_type == Department::class) {
                $row->department_id = $row->objectable_id;
                $row->save();
            }
        }

        Schema::table('settlement_contract_departments', function (Blueprint $table) {
            $table->unsignedBigInteger('department_id')->after('objectable_name')->nullable();
        });

        $rows = SettlementContractDepartment::all();
        foreach ($rows as $row) {
            if ($row->objectable_type == Department::class) {
                $row->department_id = $row->objectable_id;
                $row->save();
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('support_accounting_departments', function (Blueprint $table) {
            $table->dropColumn('department_id');
        });

        Schema::table('settlement_contract_departments', function (Blueprint $table) {
            $table->dropColumn('department_id');
        });
    }
}
