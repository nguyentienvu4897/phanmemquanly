<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBuyContractProduct2V3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('buy_contract_product2', function (Blueprint $table) {
            $table->bigInteger('purchase_invoice_product_id')->after('parent_id');
            $table->renameColumn('code', 'product_code');
            $table->dropColumn('supplier_price');
            $table->dropColumn('expected_time');
            $table->dropColumn('delivery_expected_time');
            $table->dropColumn('discount_price');
            $table->dropColumn('root_supplier_price');
            $table->dropColumn('expected_port');
            $table->dropColumn('invoice_qty');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('buy_contract_product2', function (Blueprint $table) {
            $table->dropColumn('purchase_invoice_product_id');
            $table->renameColumn('product_code', 'code');
            $table->float('supplier_price', 16 ,2)->default(0);
            $table->float('expected_time', 16 ,2)->default(0);
            $table->dateTime('delivery_expected_time')->nullable();
            $table->float('discount_price', 16 ,2)->default(0);
            $table->float('root_supplier_price', 16 ,2)->default(0);
            $table->dateTime('expected_port');
            $table->float('invoice_qty')->default(0);
        });
    }
}
