<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateWrServiceContractItemsV3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_contract_items', function (Blueprint $table) {
            $table->float('returned_qty', 16, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_service_contract_items', function (Blueprint $table) {
            $table->dropColumn('returned_qty');
        });
    }
}
