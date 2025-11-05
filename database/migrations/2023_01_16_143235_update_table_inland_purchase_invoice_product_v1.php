<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableInlandPurchaseInvoiceProductV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_purchase_invoice_products', function (Blueprint $table) {
            $table->float('list_price', 16, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inland_purchase_invoice_products', function (Blueprint $table) {
            $table->dropColumn('list_price');
        });
    }
}
