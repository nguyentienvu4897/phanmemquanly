<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableFastDeliveryCustomerProductV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('fast_delivery_customer_products', function (Blueprint $table) {
            $table->bigInteger('purchase_invoice_id');
            $table->bigInteger('fast_delivery_id');
            $table->bigInteger('fast_delivery_customer_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('fast_delivery_customer_products', function (Blueprint $table) {
            $table->dropColumn('purchase_invoice_id');
            $table->dropColumn('fast_delivery_id');
            $table->dropColumn('fast_delivery_customer_id');
        });
    }
}
