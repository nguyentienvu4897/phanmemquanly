<?php

use App\Model\Sale\ServiceAccounting;
use App\Model\Sale\ServiceContract;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldContractableToServiceAccountingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_accounting', function (Blueprint $table) {
            $table->renameColumn('service_contract_id', 'contractable_id');
            $table->string('contractable_type')->nullable();
        });
        ServiceAccounting::query()->update(['contractable_type' => ServiceContract::class]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('service_accounting', function (Blueprint $table) {
            $table->renameColumn('contractable_id', 'service_contract_id');
            $table->dropColumn('contractable_type');
        });
    }
}
