<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableInvoiceProductDetail2V5 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('invoice_product_detail2', function (Blueprint $table) {
            $table->bigInteger('order_request2_id')->nullable()->change();
            $table->bigInteger('customer_id')->nullable()->change();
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
            $table->bigInteger('order_request2_id')->change();
            $table->bigInteger('customer_id')->change();
        });
    }
}
