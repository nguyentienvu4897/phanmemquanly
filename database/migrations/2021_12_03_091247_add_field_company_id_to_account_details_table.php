<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldCompanyIdToAccountDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('account_details', function (Blueprint $table) {
            $table->renameColumn('service_accounting_request_item_id', 'service_accounting_item_id');
            $table->renameColumn('service_accounting_request_cost_id', 'service_accounting_cost_id');
            $table->unsignedSmallInteger('company_id')->nullable();
            $table->unsignedInteger('department_id')->nullable();
            $table->unsignedInteger('part_id')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
        });

        $rows = \App\Model\Accounting\AccountDetail::query()->with('contractable.employee_create.info')->get();
        foreach ($rows as $row) {
            if ($row->contractable) {
                $employee_create = $row->contractable->employee_create;
            } else {
                $employee_create = $row->invoiceable->employee_create;
            }
            $employee_create_info = $employee_create->info;
            $row->company_id = $employee_create_info->company_id;
            $row->department_id = $employee_create_info->department_id;
            $row->part_id = $employee_create_info->part_id;
            $row->created_by = $employee_create->id;
            $row->updated_by = $employee_create->id;
            $row->save();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('account_details', function (Blueprint $table) {
            $table->renameColumn('service_accounting_item_id', 'service_accounting_request_item_id');
            $table->renameColumn('service_accounting_cost_id', 'service_accounting_request_cost_id');
            $table->dropColumn('company_id');
            $table->dropColumn('department_id');
            $table->dropColumn('part_id');
            $table->dropColumn('created_by');
            $table->dropColumn('updated_by');
        });
    }
}
