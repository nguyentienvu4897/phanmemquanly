<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToProjectContractCostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('project_contract_costs', function (Blueprint $table) {
            $table->decimal('total_price', 16, 2)->default(0)->after('price');
            $table->decimal('sale_max_percent', 5)->nullable()->after('total_price');
            $table->decimal('coefficient_cost_price', 5)->default(0)->after('sale_max_percent');
            $table->boolean('exported')->default(false)->after('coefficient_cost_price');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('project_contract_costs', function (Blueprint $table) {
            //
        });
    }
}
