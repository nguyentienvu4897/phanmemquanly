<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVatToWarrantyReportExternalProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warranty_report_external_products', function (Blueprint $table) {
            $table->decimal('total_amount', 16)->default(0);
            $table->decimal('vat_percent', 5, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warranty_report_external_products', function (Blueprint $table) {
            $table->dropColumn('total_amount');
            $table->dropColumn('vat_percent');
        });
    }
}
