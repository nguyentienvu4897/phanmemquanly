<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBuyContractAnnexProductDetail2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('buy_contract_annex_product_detail2', function (Blueprint $table) {
            $table->bigInteger('order_summary2_id')->nullable();
            $table->integer('type')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('buy_contract_annex_product_detail2', function (Blueprint $table) {
            $table->dropColumn('order_summary2_id');
            $table->dropColumn('type');
        });
    }
}
