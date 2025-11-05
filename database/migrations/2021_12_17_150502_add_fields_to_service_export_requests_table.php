<?php

use App\Model\Sale\ServiceContract;
use App\Model\Sale\ServiceContractCost;
use App\Model\Sale\ServiceExportRequest;
use App\Model\Sale\ServiceExportRequestCost;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToServiceExportRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_export_requests', function (Blueprint $table) {
            $table->renameColumn('service_contract_id', 'contractable_id');
            $table->string('contractable_type')->nullable();
        });
        ServiceExportRequest::query()->whereNull('contractable_type')->update(['contractable_type' => ServiceContract::class]);

        Schema::table('service_export_request_costs', function (Blueprint $table) {
            $table->renameColumn('service_contract_cost_id', 'contract_costable_id');
            $table->string('contract_costable_type')->nullable();
        });
        ServiceExportRequestCost::query()->whereNull('contract_costable_type')->update(['contract_costable_type' => ServiceContractCost::class]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('service_export_requests', function (Blueprint $table) {
            $table->renameColumn('contractable_id', 'service_contract_id');
            $table->dropColumn('contractable_type');
        });

        Schema::table('service_export_request_costs', function (Blueprint $table) {
            $table->renameColumn('contract_costable_id', 'service_contract_cost_id');
            $table->dropColumn('contract_costable_type');
        });
    }
}
