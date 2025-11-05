<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldExportedToServiceContractItemCostTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_contract_items', function (Blueprint $table) {
            $table->boolean('exported')->default(false);
        });

        Schema::table('service_contract_costs', function (Blueprint $table) {
            $table->boolean('exported')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('service_contract_items', function (Blueprint $table) {
            $table->dropColumn('exported');
        });

        Schema::table('service_contract_costs', function (Blueprint $table) {
            $table->dropColumn('exported');
        });
    }
}
