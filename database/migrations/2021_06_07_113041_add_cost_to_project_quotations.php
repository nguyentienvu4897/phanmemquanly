<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCostToProjectQuotations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('project_quotations', function (Blueprint $table) {
			$table->decimal('total_cost', 16, 2)->nullable();
			$table->decimal('sale_invoice', 16, 2)->nullable();
			$table->decimal('cost_after_sale', 16, 2)->nullable();
			$table->decimal('total_extra_cost', 16, 2)->nullable();
			$table->decimal('cost_after_extra', 16, 2)->nullable();
			$table->decimal('vat_extra_cost_percent', 5, 2)->nullable();
			$table->decimal('vat_extra_cost', 16, 2)->nullable();
			$table->decimal('commission_cost_percent', 5, 2)->nullable();
			$table->decimal('commission_cost', 16, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('project_quotations', function (Blueprint $table) {
            $table->dropColumn('total_cost');
			$table->dropColumn('sale_invoice');
			$table->dropColumn('cost_after_sale');
			$table->dropColumn('total_extra_cost');
			$table->dropColumn('cost_after_extra');
			$table->dropColumn('vat_extra_cost_percent');
			$table->dropColumn('vat_extra_cost');
			$table->dropColumn('commission_cost_percent');
			$table->dropColumn('commission_cost');
        });
    }
}
