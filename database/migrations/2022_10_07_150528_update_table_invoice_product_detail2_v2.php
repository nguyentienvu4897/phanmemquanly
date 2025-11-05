<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableInvoiceProductDetail2V2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('invoice_product_detail2', function (Blueprint $table) {
            $table->dropColumn('contract_qty');
            $table->float('price', 16, 2)->default(0);
            $table->float('amount', 16, 2)->default(0);
            $table->dropColumn('need_create_invoice');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('invoice_product_detail2', function (Blueprint $table) {
            $table->float('contract_qty');
            $table->dropColumn('price');
            $table->dropColumn('amount');
            $table->tinyInteger('need_create_invoice');
        });
    }
}
