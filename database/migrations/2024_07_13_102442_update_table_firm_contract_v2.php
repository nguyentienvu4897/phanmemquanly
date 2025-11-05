<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableFirmContractV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_contracts', function (Blueprint $table) {
            $table->float('contract_delivery_cost', 16, 2)->default(0)->change();
            $table->float('delivery_decrease_annex', 16, 2)->default(0)->change();
            $table->float('delivery_after_decrease_annex', 16, 2)->default(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('firm_contracts', function (Blueprint $table) {
            //
        });
    }
}
