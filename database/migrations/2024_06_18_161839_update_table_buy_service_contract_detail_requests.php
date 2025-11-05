<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBuyServiceContractDetailRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('buy_service_contract_detail_requests', function (Blueprint $table) {
            $table->float('accounted_qty', 8, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('buy_service_contract_detail_requests', function (Blueprint $table) {
            $table->dropColumn('accounted_qty');
        });
    }
}
