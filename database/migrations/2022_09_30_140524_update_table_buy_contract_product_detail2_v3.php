<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBuyContractProductDetail2V3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('buy_contract_product_detail2', function (Blueprint $table) {
            $table->bigInteger('purchase_invoice_customer_id')->after('buy_contract2_id');
            $table->bigInteger('order_request_detail2_id')->after('buy_contract2_id');
            $table->dateTime('delivery_expected_time')->nullable();
            $table->dateTime('expected_time')->nullable();
            $table->dateTime('expected_port')->nullable();
            $table->float('price')->default(0);
            $table->string('method');
            $table->float('invoice_qty')->nullable()->change();
            $table->float('annex_qty')->nullable()->change();
            $table->float('available_qty')->nullable()->change();
            $table->float('arrived_qty')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('buy_contract_product_detail2', function (Blueprint $table) {
            $table->dropColumn('purchase_invoice_customer_id');
            $table->dropColumn('order_request_detail2_id');
            $table->dropColumn('delivery_expected_time');
            $table->dropColumn('expected_time');
            $table->dropColumn('expected_port');
            $table->dropColumn('price');
            $table->dropColumn('method');
        });
    }
}
