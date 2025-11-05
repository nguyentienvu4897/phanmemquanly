<?php

use App\Model\Customers\WrServiceContractCost;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UpdateTableWrServiceContractCostsV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_contract_costs', function (Blueprint $table) {
            $table->float('repair_price_contract', 16, 2)->after('repair_price')->default(0)->comment('Giá còn lại trên HD PLG');
            $table->float('repair_price_annex', 16, 2)->after('repair_price_contract')->default(0)->comment('Giá trị gảm PLG');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_service_contract_costs', function (Blueprint $table) {
            $table->dropColumn('repair_price_contract');
            $table->dropColumn('repair_price_annex');
        });
    }
}
