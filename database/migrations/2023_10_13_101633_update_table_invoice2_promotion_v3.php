<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableInvoice2PromotionV3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('invoice2_promotions', function (Blueprint $table) {
            $table->bigInteger('method')->nullable();
            $table->bigInteger('group_end_port_id')->nullable();
            $table->dateTime('delivery_expected_time')->nullable();
            $table->dateTime('expected_time')->nullable();
            $table->dateTime('expected_port')->nullable();
            $table->float('guarantee')->default(0);
        });

        Schema::table('invoice2_product_guarantees', function (Blueprint $table) {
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
        Schema::table('invoice2_promotions', function (Blueprint $table) {
            $table->dropColumn('method');
            $table->dropColumn('group_end_port_id');
            $table->dropColumn('delivery_expected_time');
            $table->dropColumn('expected_time');
            $table->dropColumn('expected_port');
            $table->dropColumn('guarantee');
        });

        Schema::table('invoice2_product_guarantees', function (Blueprint $table) {
            $table->dropColumn('method');
            $table->dropColumn('group_end_port_id');
            $table->dropColumn('delivery_expected_time');
            $table->dropColumn('expected_time');
            $table->dropColumn('expected_port');
            $table->dropColumn('guarantee');
        });
    }
}
