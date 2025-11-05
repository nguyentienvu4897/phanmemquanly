<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToFirmQuotationComboGroupOptionProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_quotation_combo_group_option_products', function (Blueprint $table) {
            $table->integer('take_qty')->default(0);
            $table->integer('max_take_qty')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('firm_quotation_combo_group_option_products', function (Blueprint $table) {
            $table->dropColumn('take_qty');
            $table->dropColumn('max_take_qty');
        });
    }
}
