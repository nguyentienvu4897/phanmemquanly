<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBuyContractProductDetail2V5 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('buy_contract_product_detail2', function (Blueprint $table) {
            $table->dateTime('date_needed')->nullable();
            $table->text('request_note')->nullable();
            $table->dateTime('delivery_expected_time_pi')->after('delivery_expected_time')->nullable();
            $table->float('price_pi')->after('price')->default(0);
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
            $table->dropColumn('date_needed');
            $table->dropColumn('request_note');
            $table->dropColumn('price_pi');
            $table->dropColumn('delivery_expected_time_pi');
        });
    }
}
