<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTablePurchaseInvoiceProductDeliveryCustomerV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_invoice_product_delivery_customers', function (Blueprint $table) {
            $table->tinyInteger('type_order_company')->default(0);
            $table->bigInteger('customer_id')->nullable()->change();
            $table->string('customer_code')->nullable()->change();
            $table->string('customer_name')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchase_invoice_product_delivery_customers', function (Blueprint $table) {
            $table->dropColumn('type_order_company');
        });
    }
}
