<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class IndexTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::table('contracts', function (Blueprint $table) {
            $table->index(['type']);
            $table->index(['created_by']);
        });

        Schema::table('service_contracts', function (Blueprint $table) {
            $table->index(['created_by']);
        });

        Schema::table('support_accounting', function (Blueprint $table) {
            $table->index(['contractable_id']);
            $table->index(['product_export_id']);
            $table->index(['borrow_sell_id']);
        });
//
        Schema::table('support_accounting_employees', function (Blueprint $table) {
            $table->index(['support_accounting_id']);
            $table->index(['employee_id']);

        });

        Schema::table('support_accounting_departments', function (Blueprint $table) {
            $table->index(['support_accounting_id']);
            $table->index(['objectable_id']);
            $table->index(['department_id']);
        });

        Schema::table('product_exports', function (Blueprint $table) {
            $table->index(['contract_id']);
        });

        Schema::table('borrow_sells', function (Blueprint $table) {
            $table->index(['contractable_id']);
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
            $table->dropIndex(['type']);
            $table->dropIndex(['created_by']);
        });

        Schema::table('service_contracts', function (Blueprint $table) {
            $table->dropIndex(['created_by']);
        });
//
        Schema::table('support_accounting', function (Blueprint $table) {
            $table->dropIndex(['contractable_id']);
            $table->dropIndex(['product_export_id']);
            $table->dropIndex(['borrow_sell_id']);
        });

        Schema::table('support_accounting_employees', function (Blueprint $table) {
            $table->dropIndex(['support_accounting_id']);
            $table->dropIndex(['employee_id']);
        });

        Schema::table('support_accounting_departments', function (Blueprint $table) {
            $table->dropIndex(['support_accounting_id']);
            $table->dropIndex(['objectable_id']);
            $table->dropIndex(['department_id']);
        });

        Schema::table('product_exports', function (Blueprint $table) {
            $table->dropIndex(['contract_id']);
        });

        Schema::table('borrow_sells', function (Blueprint $table) {
            $table->dropIndex(['contractable_id']);
        });
    }
}
