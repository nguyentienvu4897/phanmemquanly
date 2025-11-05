<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldAllocatedPriceToProjectContractTabProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('project_contract_tab_products', function (Blueprint $table) {
            $table->decimal('allocated_price', 16)->nullable()->after('price');
        });

        Schema::table('project_contract_group_products', function (Blueprint $table) {
            $table->decimal('allocated_price', 16)->nullable()->after('price');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('project_contract_tab_products', function (Blueprint $table) {
            $table->dropColumn('allocated_price');
        });

        Schema::table('project_contract_group_products', function (Blueprint $table) {
            $table->dropColumn('allocated_price');
        });
    }
}
