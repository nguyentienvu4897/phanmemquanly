<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsTpProductToServiceQuotationItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_quotation_items', function (Blueprint $table) {
            $table->boolean('is_tp_product')->default(false);
            $table->decimal('discount',16)->before('price')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('service_quotation_items', function (Blueprint $table) {
            $table->dropColumn('discount');
            $table->dropColumn('is_tp_product');
        });
    }
}
