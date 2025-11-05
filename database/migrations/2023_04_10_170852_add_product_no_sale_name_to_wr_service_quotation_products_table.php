<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProductNoSaleNameToWrServiceQuotationProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_quotation_products', function (Blueprint $table) {
            $table->string('product_no_sale_name')->nullable()->after('product_name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_service_quotation_products', function (Blueprint $table) {
            $table->dropColumn('product_no_sale_name');
        });
    }
}
