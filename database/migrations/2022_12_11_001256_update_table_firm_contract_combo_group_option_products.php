<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableFirmContractComboGroupOptionProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_contract_combo_group_option_products', function (Blueprint $table) {
            $table->float('exported_qty')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('firm_contract_combo_group_option_products', function (Blueprint $table) {
            $table->dropColumn('exported_qty');
        });
    }
}
