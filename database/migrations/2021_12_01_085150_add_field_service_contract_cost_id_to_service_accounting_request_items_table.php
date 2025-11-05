<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldServiceContractCostIdToServiceAccountingRequestItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_accounting_request_costs', function (Blueprint $table) {
            $table->unsignedBigInteger('service_contract_cost_id')->nullable()->after('service_export_request_cost_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('service_accounting_request_costs', function (Blueprint $table) {
            $table->dropColumn('service_contract_cost_id');
        });
    }
}
