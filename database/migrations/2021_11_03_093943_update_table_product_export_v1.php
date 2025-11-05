<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductExportV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_exports', function (Blueprint $table) {
            $table->float('vat_percent', 12, 2)->nullable()->comment('phan tram thue');
            $table->float('vat_cost_allocated', 12, 2)->nullable()->comment('gia tri thue');
            $table->float('sum_amount', 16, 2)->nullable()->comment('thanh tien gia niem yet');
            $table->float('sum_amount_allocated', 16, 2)->nullable()->comment('thanh tien gia ban truoc vat');
            $table->float('sum_amount_allocated_after_vat', 16, 2)->nullable()->comment('thanh tien gia ban sau vat');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_exports', function (Blueprint $table) {
            $table->dropColumn('vat_percent');
            $table->dropColumn('vat_cost_allocated');
            $table->dropColumn('sum_amount');
            $table->dropColumn('sum_amount_allocated');
            $table->dropColumn('sum_amount_allocated_after_vat');
        });
    }
}
