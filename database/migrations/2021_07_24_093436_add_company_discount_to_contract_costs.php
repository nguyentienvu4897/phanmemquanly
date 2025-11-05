<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCompanyDiscountToContractCosts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contract_costs', function (Blueprint $table) {
            $table->decimal('company_discount_percent', 5, 2)->default(0)->comment('Định mức đàm phán giá theo công ty');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contract_costs', function (Blueprint $table) {
            $table->dropColumn('company_discount_percent');
        });
    }
}
