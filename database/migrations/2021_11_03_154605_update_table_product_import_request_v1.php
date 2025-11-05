<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductImportRequestV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_import_requests', function (Blueprint $table) {
            $table->float('vat_percent', 12, 2)->nullable();
            $table->float('vat_cost_allocated', 16, 2)->nullable();
            $table->float('sum_amount_allocated', 16, 2)->nullable();
            $table->float('sum_amount_allocated_after_vat', 16, 2)->nullable();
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
            $table->dropColumn('vat_percent');
            $table->dropColumn('vat_cost_allocated');
            $table->dropColumn('sum_amount_allocated');
            $table->dropColumn('sum_amount_allocated_after_vat');
        });
    }
}
