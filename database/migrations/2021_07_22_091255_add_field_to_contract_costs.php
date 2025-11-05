<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldToContractCosts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contract_costs', function (Blueprint $table) {
            $table->decimal('value_before_discount', 16, 4);
            $table->decimal('value_discount', 16, 4);
            $table->decimal('value_after_discount', 16, 4);
            $table->decimal('value_extra', 16, 4);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contract_costs', function (Blueprint $table) {
            $table->dropColumn('value_before_discount');
			$table->dropColumn('value_discount');
			$table->dropColumn('value_after_discount');
			$table->dropColumn('value_extra');
        });
    }
}
