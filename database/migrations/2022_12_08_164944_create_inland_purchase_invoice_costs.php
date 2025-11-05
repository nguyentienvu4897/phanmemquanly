<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandPurchaseInvoiceCosts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_purchase_invoice_costs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('inland_purchase_invoice_id');
            $table->bigInteger('cost_id');
            $table->string('name');
            $table->float('value', 16, 2);
            $table->float('discount_value', 16, 2);
            $table->float('root_value', 16, 2);
            $table->float('vat_percent')->default(0);
            $table->float('vat_cost', 16, 2)->default(0);
            $table->float('value_after_vat', 16, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inland_purchase_invoice_costs');
    }
}
