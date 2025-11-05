<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToFirmQuotationCombosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_quotation_combos', function (Blueprint $table) {
            $table->bigInteger('firm_quotation_combo_category_id')->unsigned()->nullable();
            $table->foreign('firm_quotation_combo_category_id', 'fqc_fqcc')->references('id')->on('firm_quotation_combo_categories');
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
        Schema::table('firm_quotation_combos', function (Blueprint $table) {
            $table->dropForeign('fqc_fqcc');
            $table->dropColumn('group_texts');
            $table->dropColumn('firm_quotation_combo_category_id');
            $table->dropColumn('type');
        });
    }
}
