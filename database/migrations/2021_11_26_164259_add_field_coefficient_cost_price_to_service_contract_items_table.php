<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldCoefficientCostPriceToServiceContractItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_contract_items', function (Blueprint $table) {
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
        Schema::table('service_contract_items', function (Blueprint $table) {
            $table->dropColumn('coefficient_cost_price');
        });
    }
}
