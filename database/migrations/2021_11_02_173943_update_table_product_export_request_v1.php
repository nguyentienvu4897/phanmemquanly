<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductExportRequestV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_export_requests', function (Blueprint $table) {
            $table->float('vat_percent', 12, 2)->nullable()->comment('phan tram thue');
            $table->float('vat_cost_allocated', 12, 2)->nullable()->comment('gia tri thue');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_export_requests', function (Blueprint $table) {
            $table->dropColumn('vat_percent');
            $table->dropColumn('vat_cost_allocated');
        });
    }
}
