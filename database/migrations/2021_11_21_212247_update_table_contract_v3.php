<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableContractV3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->dropColumn('dept_money');
            $table->dropColumn('income_money');
            $table->dropColumn('dept_after_income_money');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->float('dept_money', 16, 2)->nullable();
            $table->float('income_money', 16, 2)->nullable();
            $table->float('dept_after_income_money', 16, 2)->nullable();

        });
    }
}
