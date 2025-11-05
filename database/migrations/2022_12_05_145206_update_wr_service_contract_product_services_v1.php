<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateWrServiceContractProductServicesV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_contract_product_services', function (Blueprint $table) {
            $table->integer('available_qty')->default(0);
        });
        DB::statement('UPDATE wr_service_contract_product_services SET available_qty = quantity');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_service_contract_product_services', function (Blueprint $table) {
            $table->dropColumn('available_qty');
        });
    }
}
