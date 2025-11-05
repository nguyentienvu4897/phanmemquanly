<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWrServiceQuotationV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_quotations', function (Blueprint $table) {
            $table->float('vat_percent')->default(0);
            $table->float('vat_cost', 16, 2)->default(0);
            $table->float('total_before_vat', 16, 2)->default(0);
            $table->float('total_after_vat', 16, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_service_quotations', function (Blueprint $table) {
            $table->dropColumn('vat_percent');
            $table->dropColumn('vat_cost');
            $table->dropColumn('total_before_vat');
            $table->dropColumn('total_after_vat');
        });
    }
}
