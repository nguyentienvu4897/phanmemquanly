<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableInvoice2PromotionV4 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('invoice2_promotions', function (Blueprint $table) {
            $table->bigInteger('pi_number')->nullable();
            $table->dateTime('pi_date')->nullable();
            $table->bigInteger('pi_promotion_id')->nullable();
        });

        Schema::table('invoice2_product_guarantees', function (Blueprint $table) {
            $table->bigInteger('firm_warranty_confirm_item_id')->nullable();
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
            $table->dropColumn('pi_number');
            $table->dropColumn('pi_date');
            $table->dropColumn('pi_promotion_id');
        });
        Schema::table('invoice2_product_guarantees', function (Blueprint $table) {
            $table->dropColumn('firm_warranty_confirm_item_id');
        });
    }
}
