<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewOriginPriceToServiceQuotationItemProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_quotation_item_products', function (Blueprint $table) {
            $table->decimal('origin_price', 16)->before('price')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('service_quotation_item_products', function (Blueprint $table) {
            $table->dropColumn('origin_price');
        });
    }
}
