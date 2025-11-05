<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableInvoice2PromotionV6 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('invoice2_promotions', function (Blueprint $table) {
            $table->bigInteger('buy_contract_promotion_id')->nullable();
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
            $table->dropColumn('buy_contract_promotion_id');
        });
    }
}
