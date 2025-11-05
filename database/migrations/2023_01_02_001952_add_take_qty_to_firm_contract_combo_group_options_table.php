<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTakeQtyToFirmContractComboGroupOptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_contract_combo_group_options', function (Blueprint $table) {
            $table->integer('select_qty')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('firm_contract_combo_group_options', function (Blueprint $table) {
            $table->dropColumn('select_qty');
        });
    }
}
