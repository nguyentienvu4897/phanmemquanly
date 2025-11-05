<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableServiceContractAnnexV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_contract_annexes', function (Blueprint $table) {
            $table->float('contract_delivery_cost', 16, 2)->nullable();
            $table->float('delivery_annex_discount', 16, 2)->nullable();
            $table->float('delivery_after_annex_discount', 16, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('service_contract_annexes', function (Blueprint $table) {
            $table->dropColumn('contract_delivery_cost');
            $table->dropColumn('delivery_annex_discount');
            $table->dropColumn('delivery_after_annex_discount');
        });
    }
}
