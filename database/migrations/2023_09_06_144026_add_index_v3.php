<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexV3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('settlement_contract_departments', function (Blueprint $table) {
            $table->index(['contractable_id']);
            $table->index(['contractable_type']);
            $table->index(['contractable_id', 'contractable_type'], 'idx_contractable');
            $table->index(['firm_settlement_contract_detail_id'], 'idx_fscd_id');

        });

        Schema::table('firm_settlement_contract_detail', function (Blueprint $table) {
            $table->index(['type']);
        });




        Schema::table('firm_support_accounting_departments', function (Blueprint $table) {
            $table->index(['contractable_id', 'contractable_type'], 'idx_contractable');
            $table->index(['department_id']);
            $table->index(['firm_support_accounting_id'], 'idx_fsa_id');
        });

        Schema::table('firm_support_accounting_employees', function (Blueprint $table) {
            $table->index(['contractable_type']);
            $table->index(['contractable_id']);
            $table->index(['employee_id']);
            $table->index(['firm_support_accounting_department_id'], 'idx_fsad_id');
            $table->index(['contractable_id', 'contractable_type'], 'idx_contractable');
        });


        Schema::table('wr_support_accounting_employees', function (Blueprint $table) {
            $table->index(['contractable_type']);
            $table->index(['contractable_id']);
            $table->index(['employee_id']);
            $table->index(['contractable_id', 'contractable_type'], 'idx_contractable');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_service_contracts', function (Blueprint $table) {
            //
        });
    }
}
