<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableInlandPurchaseInvoiceProductDeliveryCustomers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_purchase_invoice_product_delivery_customers', function (Blueprint $table) {
            $table->tinyInteger('type')->default(1)->after('qty');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inland_purchase_invoice_product_delivery_customers', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
}
