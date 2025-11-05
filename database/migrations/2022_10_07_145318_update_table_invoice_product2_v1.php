<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableInvoiceProduct2V1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('invoice_product2', function (Blueprint $table) {
            $table->string('pi_number')->nullable();
            $table->dateTime('pi_date')->nullable();
            $table->dropColumn('contract_qty');
            $table->dropColumn('supplier_price');
            $table->dropColumn('note');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('invoice_product2', function (Blueprint $table) {
            $table->dropColumn('pi_number');
            $table->dropColumn('pi_date');
            $table->float('contract_qty');
            $table->float('supplier_price');
            $table->string('note');
        });
    }
}
