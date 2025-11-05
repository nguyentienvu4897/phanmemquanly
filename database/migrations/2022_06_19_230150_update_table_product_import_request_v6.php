<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductImportRequestV6 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_import_requests', function (Blueprint $table) {
            $table->float('sum_amount_price_buy', 16 ,2)->nullable();
            $table->float('sum_amount_price_buy_vat', 16 ,2)->nullable();
            $table->float('sum_amount_price_buy_after_vat', 16 ,2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_import_requests', function (Blueprint $table) {
            $table->dropColumn('sum_amount_price_buy');
            $table->dropColumn('sum_amount_price_buy_vat');
            $table->dropColumn('sum_amount_price_buy_after_vat');
        });
    }
}
