<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToFirmContractCombosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_contract_combos', function (Blueprint $table) {
            $table->bigInteger('firm_contract_combo_category_id')->unsigned()->nullable();
            $table->foreign('firm_contract_combo_category_id', 'fcc_fccc')->references('id')->on('firm_contract_combo_categories');
            $table->string('group_texts')->nullable();
            $table->string('type')->default('0');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('firm_contract_combos', function (Blueprint $table) {
            $table->dropForeign('fcc_fccc');
            $table->dropColumn('group_texts');
            $table->dropColumn('firm_contract_combo_category_id');
            $table->dropColumn('type');
        });
    }
}
