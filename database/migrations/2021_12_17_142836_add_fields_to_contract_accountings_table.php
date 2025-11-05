<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToContractAccountingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contract_accountings', function (Blueprint $table) {
            $table->decimal('sum_revenue_cost_before_discount', 16)->default(0);
            $table->decimal('sum_revenue_cost_discount', 16)->default(0);
            $table->decimal('sum_revenue_cost_after_discount', 16)->default(0);
            $table->decimal('sum_revenue_cost_discount_rate', 16)->default(0);
            $table->decimal('revenue_cost_net_price', 16)->default(0);
            $table->decimal('sum_cost_discount_rate', 16)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contract_accountings', function (Blueprint $table) {
            $table->dropColumn('sum_revenue_cost_before_discount');
            $table->dropColumn('sum_revenue_cost_discount');
            $table->dropColumn('sum_revenue_cost_after_discount');
            $table->dropColumn('sum_revenue_cost_discount_rate');
            $table->dropColumn('revenue_cost_net_price');
            $table->dropColumn('sum_cost_discount_rate');
        });
    }
}
