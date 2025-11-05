<?php

use App\Model\Order\RuleInlandBuyContract;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnCompanyToRuleInlandBuyContractsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('rule_inland_buy_contracts', function (Blueprint $table) {
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('department_id');
            $table->unsignedBigInteger('part_id');
        });

        $contracts = RuleInlandBuyContract::with('employee_create.info')->get();
        foreach ($contracts as $key => $contract) {
            $contract->company_id = $contract->employee_create->info->company_id;
            $contract->department_id = $contract->employee_create->info->department_id;
            $contract->part_id = $contract->employee_create->info->part_id;
            $contract->save();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('rule_inland_buy_contracts', function (Blueprint $table) {
            $table->dropColumn('company_id');
            $table->dropColumn('department_id');
            $table->dropColumn('part_id');
        });
    }
}
