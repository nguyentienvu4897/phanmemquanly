<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAccountingToContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->decimal('net_price', 16, 2)->nullable();
            $table->integer('manager_commission')->nullable();
            $table->decimal('company_gained', 16, 2)->nullable();
            $table->decimal('employee_commission', 16, 2)->nullable();
            $table->decimal('market_development_percent', 5, 2)->nullable();
            $table->decimal('market_development_cost', 16, 2)->nullable();
            $table->decimal('gross_profit', 16, 2)->nullable();
            $table->decimal('progressive_revenue_percent', 5, 2)->nullable();
            $table->decimal('progressive_revenue_amount', 16, 2)->nullable();
            $table->unsignedBigInteger('valid_approver_id')->nullable();
            $table->foreign('valid_approver_id')->references('id')->on('employees');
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
            $table->dropColumn('net_price');
            $table->dropColumn('manager_commission');
            $table->dropColumn('company_gained');
            $table->dropColumn('employee_commission');
            $table->dropColumn('market_development_percent');
            $table->dropColumn('market_development_cost');
            $table->dropColumn('gross_profit');
            $table->dropColumn('progressive_revenue_percent');
            $table->dropColumn('progressive_revenue_amount');
            $table->dropForeign(['valid_approver_id']);
            $table->dropColumn('valid_approver_id');
        });
    }
}
