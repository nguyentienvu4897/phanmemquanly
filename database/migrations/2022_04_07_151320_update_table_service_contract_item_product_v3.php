<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableServiceContractItemProductV3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_contract_item_products', function (Blueprint $table) {
            $table->dropForeign('service_contract_item_products_quotation_item_product_id_foreign');
        });
        Schema::table('service_contract_item_products', function (Blueprint $table) {
            $table->bigInteger('quotation_item_product_id')->nullable()->change();
            $table->decimal('root_qty');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('service_contract_item_products', function (Blueprint $table) {
            $table->bigInteger('quotation_item_product_id')->change();
            $table->dropColumn('root_qty');
        });
    }
}
