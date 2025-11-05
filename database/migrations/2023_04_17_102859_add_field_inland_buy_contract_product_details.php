<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldInlandBuyContractProductDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_buy_contract_product_details', function (Blueprint $table) {
            $table->string('customer_code')->nullable();
            $table->string('customer_name')->nullable();
            $table->date('date_needed')->nullable();
            $table->string('request_note')->nullable();
            $table->bigInteger('inland_order_request_product_detail_id')->nullable();
            $table->bigInteger('customer_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inland_buy_contract_product_details', function (Blueprint $table) {
            $table->dropColumn('customer_code');
            $table->dropColumn('customer_name');
            $table->dropColumn('date_needed');
            $table->dropColumn('request_note');
            $table->dropColumn('inland_order_request_product_detail_id');
            $table->dropColumn('customer_id');
        });
    }
}
