<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableContractPromotionV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contract_promotions', function (Blueprint $table) {
            $table->float('sale_max_percent')->default(0);
            $table->float('net_price')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contract_promotions', function (Blueprint $table) {
            $table->dropColumn('sale_max_percent');
            $table->dropColumn('net_price');
        });
    }
}
