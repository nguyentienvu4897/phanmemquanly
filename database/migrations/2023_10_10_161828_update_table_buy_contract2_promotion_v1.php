<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBuyContract2PromotionV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('buy_contract2_promotions', function (Blueprint $table) {
            $table->bigInteger('pi_id')->nullable();
            $table->string('pi_number')->nullable();
            $table->bigInteger('pi_promotion_id')->nullable();
            $table->dateTime('pi_date')->nullable();

            $table->bigInteger('method')->nullable();
            $table->bigInteger('group_end_port_id')->nullable();
            $table->dateTime('delivery_expected_time')->nullable();
            $table->dateTime('expected_time')->nullable();
            $table->dateTime('expected_port')->nullable();
            $table->float('guarantee')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('buy_contract2_promotions', function (Blueprint $table) {
            $table->dropColumn('pi_id');
            $table->dropColumn('pi_number');
            $table->dropColumn('pi_promotion_id');
            $table->dropColumn('pi_date');
            
            $table->dropColumn('method');
            $table->dropColumn('group_end_port_id');
            $table->dropColumn('delivery_expected_time');
            $table->dropColumn('expected_time');
            $table->dropColumn('expected_port');
            $table->dropColumn('guarantee');
        });
    }
}
