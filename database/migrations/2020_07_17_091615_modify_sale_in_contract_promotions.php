<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifySaleInContractPromotions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contract_promotions', function (Blueprint $table) {
            $table->decimal('sale_percent', 4, 2)->default(0)->nullable()->change();
            $table->decimal('sale_amount', 16, 2)->default(0)->nullable()->change();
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
            $table->decimal('sale_percent', 4, 2)->default(0)->nullable(false)->change();
            $table->decimal('sale_amount', 16, 2)->default(0)->nullable(false)->change();
        });
    }
}
