<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnExchangeRateDeclareDebtSupplierBeginningsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('declare_debt_supplier_beginnings', function (Blueprint $table) {
            $table->double('exchange_rate',12, 2)->default(1)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('declare_debt_supplier_beginnings', function (Blueprint $table) {
            $table->dropColumn('exchange_rate');
        });
    }
}
