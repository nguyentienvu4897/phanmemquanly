<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillProfitV3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_profits', function (Blueprint $table) {
            $table->dropColumn('limit_export_debt_customer');
            $table->float('limit_interest_bearing_debt', 16, 2);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_profits', function (Blueprint $table) {
            $table->dropColumn('limit_interest_bearing_debt');
            $table->float('limit_export_debt_customer');
        });
    }
}
