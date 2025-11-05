<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyFieldInBuyContractProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('buy_contract_products', function (Blueprint $table) {
            $table->decimal('arrived_qty', 16, 2)->nullable(false)->default(0)->change();
            $table->decimal('final_contract_qty', 16, 2);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('buy_contract_products', function (Blueprint $table) {
            $table->decimal('arrived_qty', 16, 2)->nullable()->default(NULL)->change();
            $table->dropColumn('final_contract_qty');
        });
    }
}
