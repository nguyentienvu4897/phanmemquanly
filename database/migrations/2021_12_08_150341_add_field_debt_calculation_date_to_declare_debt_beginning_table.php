<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldDebtCalculationDateToDeclareDebtBeginningTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('declare_debt_beginning', function (Blueprint $table) {
            $table->date('debt_calculation_date')->default('2021-12-01')->after('type_dept');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('declare_debt_beginning', function (Blueprint $table) {
            $table->dropColumn('debt_calculation_date');
        });
    }
}
