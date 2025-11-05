<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableFastDeliveryCustomerV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('fast_delivery_customers', function (Blueprint $table) {
            $table->bigInteger('purchase_invoice_id');
            $table->bigInteger('fast_delivery_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('fast_delivery_customers', function (Blueprint $table) {
            $table->dropColumn('purchase_invoice_id');
            $table->dropColumn('fast_delivery_id');
        });
    }
}
