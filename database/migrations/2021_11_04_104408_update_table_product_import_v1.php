<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductImportV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_imports', function (Blueprint $table) {
            $table->float('sum_price', 16, 2)->nullable()->comment('thành tiền trước vat');
            $table->float('sum_price_after_vat', 16, 2)->nullable()->comment('thành tiền sau vat');
            $table->float('payed_cost', 16, 2)->nullable()->comment('tổng thanh toán');
            $table->float('vat_percent', 12, 2)->nullable();
            $table->float('sum_inland_cost_before_vat', 16, 2)->nullable();
            $table->float('sum_inland_cost_after_vat', 16, 2)->nullable();
            $table->float('sum_vat_inland_cost', 16, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_imports', function (Blueprint $table) {
            $table->dropColumn('sum_price');
            $table->dropColumn('sum_price_after_vat');
            $table->dropColumn('payed_cost');
            $table->dropColumn('vat_percent');
            $table->dropColumn('sum_inland_cost_before_vat');
            $table->dropColumn('sum_inland_cost_after_vat');
            $table->dropColumn('sum_vat_inland_cost');
        });
    }
}
