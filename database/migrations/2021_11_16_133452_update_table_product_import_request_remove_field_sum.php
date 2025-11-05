<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductImportRequestRemoveFieldSum extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_import_requests', function (Blueprint $table) {
            $table->dropColumn('vat_cost');
            $table->dropColumn('vat_cost_allocated');
            $table->dropColumn('sum_amount');
            $table->dropColumn('sum_amount_after_vat');
            $table->dropColumn('sum_amount_allocated');
            $table->dropColumn('sum_amount_allocated_after_vat');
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
            $table->float('vat_cost')->nullable();
            $table->float('vat_cost_allocated')->nullable();
            $table->float('sum_amount')->nullable();
            $table->float('sum_amount_after_vat')->nullable();
            $table->float('sum_amount_allocated')->nullable();
            $table->float('sum_amount_allocated_after_vat')->nullable();
        });
    }
}
