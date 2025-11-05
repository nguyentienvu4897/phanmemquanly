<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductImportRequestV3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_import_requests', function (Blueprint $table) {
            $table->float('sum_inland_cost_before_vat', 16, 2)->nullable();
            $table->float('sum_vat_inland_cost', 16, 2)->nullable();
            $table->float('sum_inland_cost_after_vat', 16, 2)->nullable();
            $table->float('sum_amount', 16, 2)->nullable();
            $table->float('sum_amount_after_vat', 16, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_import_requests', function (Blueprint $table) {
            $table->dropColumn('sum_inland_cost_before_vat');
            $table->dropColumn('sum_vat_inland_cost');
            $table->dropColumn('sum_inland_cost_after_vat');
            $table->dropColumn('sum_amount');
            $table->dropColumn('sum_amount_after_vat');
        });
    }
}
