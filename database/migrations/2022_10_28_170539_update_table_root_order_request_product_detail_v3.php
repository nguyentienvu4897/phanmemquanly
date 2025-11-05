<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableRootOrderRequestProductDetailV3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('root_order_request_product_details', function (Blueprint $table) {
            $table->dateTime('delivery_expected_time')->nullable();
            $table->dateTime('delivery_expected_time_real')->nullable();
            $table->dateTime('expected_time')->nullable();
            $table->dateTime('expected_time_real')->nullable();
            $table->dateTime('expected_port')->nullable();
            $table->dateTime('expected_port_real')->nullable();
            $table->dateTime('summary_date')->nullable();
            $table->dateTime('send_contract_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('root_order_request_product_details', function (Blueprint $table) {
            $table->dropColumn('delivery_expected_time');
            $table->dropColumn('delivery_expected_time_real');
            $table->dropColumn('expected_time');
            $table->dropColumn('expected_time_real');
            $table->dropColumn('expected_port');
            $table->dropColumn('expected_port_real');
            $table->dropColumn('summary_date');
            $table->dropColumn('send_contract_date');
        });
    }
}
