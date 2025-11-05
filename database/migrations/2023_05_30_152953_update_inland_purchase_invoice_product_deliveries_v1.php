<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateInlandPurchaseInvoiceProductDeliveriesV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_purchase_invoice_product_deliveries', function (Blueprint $table) {
            $table->float('price_suggest', 16, 2)->default(0);
            $table->float('amount_suggest', 16, 2)->default(0);
            $table->float('price_after_discount_suggest', 16, 2)->default(0);
            $table->float('amount_after_discount_suggest', 16, 2)->default(0);
            $table->float('vat_cost_suggest', 16, 2)->default(0);
            $table->float('amount_after_vat_suggest', 16, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inland_purchase_invoice_product_deliveries', function (Blueprint $table) {
            $table->dropColumn('price_suggest');
            $table->dropColumn('amount_suggest');
            $table->dropColumn('price_after_discount_suggest');
            $table->dropColumn('amount_after_discount_suggest');
            $table->dropColumn('vat_cost_suggest');
            $table->dropColumn('amount_after_vat_suggest');
        });
    }
}
