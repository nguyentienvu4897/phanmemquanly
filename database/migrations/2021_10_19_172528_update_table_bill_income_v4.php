<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillIncomeV4 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_incomes', function (Blueprint $table) {
            $table->renameColumn('dept_incurred', 'account_dept');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_incomes', function (Blueprint $table) {
            $table->renameColumn('account_dept', 'dept_incurred');
        });
    }
}
