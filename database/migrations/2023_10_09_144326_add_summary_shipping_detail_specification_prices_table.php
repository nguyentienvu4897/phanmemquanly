<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSummaryShippingDetailSpecificationPricesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('summary_shipping_detail_specification_prices', function (Blueprint $table) {
            if (Schema::hasColumn('unit_price', 'summary_shipping_detail_specification_prices')) {
                $table->renameColumn('unit_price', 'price');
            }
            if (Schema::hasColumn('quantity', 'summary_shipping_detail_specification_prices')) {
                $table->dropColumn('quantity');
            }
            if (Schema::hasColumn('name', 'summary_shipping_detail_specification_prices')) {
                $table->dropColumn('name');
            }
            if (Schema::hasColumn('delivery_specification_name', 'summary_shipping_detail_specification_prices')) {
                $table->dropColumn('delivery_specification_name');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
