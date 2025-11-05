<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlertFieldsToServiceContractCostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_contract_costs', function (Blueprint $table) {
            $table->renameColumn('value_before_discount', 'price');
            $table->renameColumn('value', 'total_price');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('service_contract_costs', function (Blueprint $table) {
            //
        });
    }
}
