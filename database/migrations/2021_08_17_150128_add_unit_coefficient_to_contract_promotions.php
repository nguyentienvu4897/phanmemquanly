<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUnitCoefficientToContractPromotions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contract_promotions', function (Blueprint $table) {
            $table->decimal('unit_coefficient', 10, 2)->default(1);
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
            $table->dropColumn('unit_coefficient');
        });
    }
}
