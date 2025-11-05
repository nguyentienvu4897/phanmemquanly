<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexV4 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('settlement_contract_employees', function (Blueprint $table) {
            $table->index(['contractable_type']);
            $table->index(['contractable_id']);
            $table->index(['employee_id']);
            $table->index(['contractable_id', 'contractable_type', 'employee_id'], 'idx_contractable_empl');
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('settlement_contract_employees', function (Blueprint $table) {
            //
        });
    }
}
