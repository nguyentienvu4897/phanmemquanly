<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldInlandBuyContractsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_buy_contracts', function (Blueprint $table) {
            $table->float('total_sum_qty')->nullable()->default(0);
            $table->float('total_sum_vat', 16, 2)->nullable()->default(0);
            $table->float('total_sum_promotion_qty')->nullable()->default(0);
            $table->float('total_cost_promotion')->nullable()->default(0);
            $table->float('total_amount_after_discount_promotion')->nullable()->default(0);
            $table->float('total_amount_vat_promotion')->nullable()->default(0);
            $table->float('total_amount_vat_cost')->nullable()->default(0);
            $table->float('total_after_value_vat_cost')->nullable()->default(0);
            $table->float('total_discount_value_cost')->nullable()->default(0);
            $table->float('total_root_value_cost')->nullable()->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inland_buy_contracts', function (Blueprint $table) {
            $table->dropColumn('total_sum_qty');
            $table->dropColumn('total_sum_vat');
            $table->dropColumn('total_sum_promotion_qty');
            $table->dropColumn('total_cost_promotion');
            $table->dropColumn('total_amount_after_discount_promotion');
            $table->dropColumn('total_amount_vat_promotion');
            $table->dropColumn('total_amount_vat_cost');
            $table->dropColumn('total_after_value_vat_cost');
            $table->dropColumn('total_discount_value_cost');
            $table->dropColumn('total_root_value_cost');
        });
    }
}
