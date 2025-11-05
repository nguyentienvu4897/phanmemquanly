<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillIncomeRequestV3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_income_requests', function (Blueprint $table) {
            $table->integer('department_id')->nullable();
            $table->integer('company_id')->nullable();
            $table->integer('part_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_income_requests', function (Blueprint $table) {
            $table->dropColumn('department_id');
            $table->dropColumn('company_id');
            $table->dropColumn('part_id');
        });
    }
}
