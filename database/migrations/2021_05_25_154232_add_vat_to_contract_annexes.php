<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVatToContractAnnexes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contract_annexes', function (Blueprint $table) {
			$table->decimal('contract_value_before_annex', 16, 2)->nullable();
            $table->decimal('vat_percent', 5, 2)->nullable();
			$table->decimal('vat_cost', 16, 2)->nullable();
			$table->decimal('total_decrease_after_vat', 16, 2)->nullable();
			$table->decimal('contract_value_after_annex', 16, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contract_annexes', function (Blueprint $table) {
            $table->dropColumn('contract_value_before_annex');
			$table->dropColumn('vat_percent');
			$table->dropColumn('vat_cost');
			$table->dropColumn('total_decrease_after_vat');
			$table->dropColumn('contract_value_after_annex');
        });
    }
}
