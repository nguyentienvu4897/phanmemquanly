<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateWrSupportAccountingV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_support_accounting', function (Blueprint $table) {
            $table->float('effective_performance_of_contract', 5, 2)->default(0);
            $table->dropColumn('minimum_effective_performance_of_contract');
            $table->dropColumn('actual_effective_performance_of_contract');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_support_accounting', function (Blueprint $table) {
            $table->dropColumn('effective_performance_of_contract');
        });
    }
}
