<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldPartIdToSupportAccountingEmployeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('support_accounting_employees', function (Blueprint $table) {
            $table->unsignedBigInteger('part_id')->nullable()->after('commission_sale');
        });

        $rows = \App\Model\Sale\SupportAccountingEmployee::query()->with('employee.info')->get();
        foreach ($rows as $row) {
            if ($row->employee->info->part_id) {
                $row->part_id = $row->employee->info->part_id;
                $row->save();
            }
        }

        Schema::table('settlement_contract_employees', function (Blueprint $table) {
            $table->unsignedBigInteger('part_id')->nullable()->after('commission_sale');
        });

        $rows = \App\Model\Sale\SettlementContractEmployee::query()->with('employee.info')->get();
        foreach ($rows as $row) {
            if ($row->employee->info->part_id) {
                $row->part_id = $row->employee->info->part_id;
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
        Schema::table('support_accounting_employees', function (Blueprint $table) {
            $table->dropColumn('part_id');
        });

        Schema::table('settlement_contract_employees', function (Blueprint $table) {
            $table->dropColumn('part_id');
        });
    }
}
