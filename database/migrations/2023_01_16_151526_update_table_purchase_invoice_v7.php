<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTablePurchaseInvoiceV7 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_invoices', function (Blueprint $table) {
            $table->float('sale_invoice', 16, 2)->default(0);
            $table->float('total_product_cost', 16, 2)->default(0);
            $table->float('sum_cost', 16, 2)->default(0);
            $table->float('payed_cost', 16, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchase_invoices', function (Blueprint $table) {
            $table->dropColumn('sale_invoice');
            $table->dropColumn('total_product_cost');
            $table->dropColumn('sum_cost');
            $table->dropColumn('payed_cost');
        });
    }
}
