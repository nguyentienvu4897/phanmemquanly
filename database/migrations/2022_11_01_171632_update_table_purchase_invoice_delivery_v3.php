<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTablePurchaseInvoiceDeliveryV3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_invoice_deliveries', function (Blueprint $table) {
            $table->bigInteger('start_port_id')->nullable()->change();
            $table->string('address')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchase_invoice_deliveries', function (Blueprint $table) {
            $table->bigInteger('start_port_id')->change();
            $table->string('address')->change();
        });
    }
}
