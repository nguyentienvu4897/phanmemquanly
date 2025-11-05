<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnCurrencyIdDeclareDebtSupplierBeginningsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('declare_debt_supplier_beginnings', function (Blueprint $table) {
            $table->integer('currency_id')->default(1)->nullable();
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
            $table->dropColumn('currency_id');
        });
    }
}
