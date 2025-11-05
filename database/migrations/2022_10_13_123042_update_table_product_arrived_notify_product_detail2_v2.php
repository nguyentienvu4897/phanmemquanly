<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductArrivedNotifyProductDetail2V2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_arrived_notify_product_detail2', function (Blueprint $table) {
            $table->dropForeign('panpd_bcpd');
            $table->dropForeign('panpd_bc');
        });
        Schema::table('product_arrived_notify_product_detail2', function (Blueprint $table) {
            $table->dropColumn('contract_detail_id');
            $table->dropColumn('buy_contract2_id');
            $table->dropColumn('supplier_price');
            $table->bigInteger('order_request2_id')->nullable();
            $table->text('request_note')->nullable();
            $table->dateTime('date_needed')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_arrived_notify_product_detail2', function (Blueprint $table) {
            $table->float('supplier_price');
            $table->dropColumn('order_request2_id');
        });
        Schema::table('product_arrived_notify_product_detail2', function (Blueprint $table) {
            $table->unsignedBigInteger('contract_detail2_id')->nullable();
            $table->foreign('contract_detail_id', 'panpd_bcpd')->references('id')->on('buy_contract_product_detail2');
            $table->unsignedBigInteger('buy_contract2_id')->nullable();
            $table->foreign('buy_contract2_id', 'panpd_bc')->references('id')->on('buy_contract2');
        });
    }
}
