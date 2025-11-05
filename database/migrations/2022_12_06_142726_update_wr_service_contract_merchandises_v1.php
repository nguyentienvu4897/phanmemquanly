<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateWrServiceContractMerchandisesV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_contract_merchandises', function (Blueprint $table) {
            $table->float('available_qty')->default(0);
        });
        DB::statement('UPDATE wr_service_contract_merchandises SET available_qty = qty');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_service_contract_merchandises', function (Blueprint $table) {
            $table->dropColumn('available_qty');
        });
    }
}
