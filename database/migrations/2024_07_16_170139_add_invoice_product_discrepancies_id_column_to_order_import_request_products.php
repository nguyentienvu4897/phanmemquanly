<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddInvoiceProductDiscrepanciesIdColumnToOrderImportRequestProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_import_request_products', function (Blueprint $table) {
            $table->bigInteger('invoice_product_discrepancy_id')->after('invoice_product_guarantee_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_import_request_products', function (Blueprint $table) {
            $table->dropColumn('invoice_product_discrepancy_id');
        });
    }
}
