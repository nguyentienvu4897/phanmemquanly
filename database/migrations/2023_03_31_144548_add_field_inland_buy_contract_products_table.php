<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldInlandBuyContractProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_buy_contract_products', function (Blueprint $table) {
            $table->float('vat_percent')->nullable()->default(0);
            $table->float('vat_cost', 16, 2)->nullable()->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inland_buy_contract_products', function (Blueprint $table) {
            $table->dropColumn('vat_percent');
            $table->dropColumn('vat_cost');
        });
    }
}
