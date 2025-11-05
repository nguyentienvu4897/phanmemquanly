<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWrServiceQuotationExtendProductServiceItemsV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_quotation_extend_product_service_items', function (Blueprint $table) {
            $table->dropColumn('origin_price');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_service_quotation_extend_product_service_items', function (Blueprint $table) {
            $table->float('origin_price');
        });
    }
}
