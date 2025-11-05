<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlertProjectContractCostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('project_contract_costs', function (Blueprint $table) {
            $table->renameColumn('value', 'value_after_vat');
            $table->renameColumn('value_before_discount', 'price');
            $table->decimal('vat_percent', 5, 2)->default(0)->after('value_extra');
            $table->decimal('vat_cost', 16, 4)->default(0)->after('vat_percent');
            $table->boolean('revenue_calculation')->after('vat_cost')->default(false);
            $table->dropColumn('value_after_discount');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('project_contract_costs', function (Blueprint $table) {
            $table->renameColumn('value_after_vat', 'value');
            $table->renameColumn('price', 'value_before_discount');
            $table->dropColumn('vat_percent');
            $table->dropColumn('vat_cost');
            $table->dropColumn('revenue_calculation');
            $table->decimal('value_after_discount', 16)->default(0);
        });
    }
}
