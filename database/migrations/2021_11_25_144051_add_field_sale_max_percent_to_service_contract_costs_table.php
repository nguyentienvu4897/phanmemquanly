<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldSaleMaxPercentToServiceContractCostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_contract_costs', function (Blueprint $table) {
            $table->decimal('sale_max_percent', 5)->nullable()->after('total_price');
            $table->decimal('coefficient_cost_price', 5)->default(0)->after('sale_max_percent');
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
            $table->dropColumn('sale_max_percent');
            $table->dropColumn('coefficient_cost_price');
        });
    }
}
