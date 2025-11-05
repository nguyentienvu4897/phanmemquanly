<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewFieldToContractAccountings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contract_accountings', function (Blueprint $table) {
			$table->decimal('commission_cost_percent', 16, 2)->nullable();
            $table->decimal('total_cost', 16, 2)->nullable();
			$table->decimal('sum_cost_before_discount', 16, 2)->nullable();
			$table->decimal('delivery_cost_before_discount', 16, 2)->nullable();
			$table->decimal('total_discount', 16, 2)->nullable();
			$table->decimal('sum_cost_discount', 16, 2)->nullable();
			$table->decimal('delivery_cost_discount', 16, 2)->nullable();
			$table->decimal('total_after_discount', 16, 2)->nullable();
			$table->decimal('sum_cost_after_discount', 16, 2)->nullable();
			$table->decimal('product_sale_quota', 16, 2)->nullable();
			$table->decimal('cost_sale_quota', 16, 2)->nullable();
			$table->decimal('product_net_price', 16, 2)->nullable();
			$table->decimal('cost_net_price', 16, 2)->nullable();
			$table->decimal('take_from_extra', 16, 2)->nullable();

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
			$table->dropColumn('commission_cost_percent');
            $table->dropColumn('total_cost');
			$table->dropColumn('sum_cost_before_discount');
			$table->dropColumn('delivery_cost_before_discount');
			$table->dropColumn('total_discount');
			$table->dropColumn('sum_cost_discount');
			$table->dropColumn('delivery_cost_discount');
			$table->dropColumn('total_after_discount');
			$table->dropColumn('sum_cost_after_discount');
			$table->dropColumn('product_sale_quota');
			$table->dropColumn('cost_sale_quota');
			$table->dropColumn('product_net_price');
			$table->dropColumn('cost_net_price');
			$table->dropColumn('take_from_extra');
        });
    }
}
