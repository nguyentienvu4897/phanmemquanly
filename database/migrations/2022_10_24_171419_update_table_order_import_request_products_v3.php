<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableOrderImportRequestProductsV3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_import_request_products', function (Blueprint $table) {
            $table->dropColumn('vat_percent');
            $table->dropColumn('import_tax');
            $table->dropColumn('environment_tax_coefficient');
            $table->dropColumn('price');
            $table->dropColumn('exchanged_price');
            $table->bigInteger('invoice_product2_id')->nullable();
            $table->bigInteger('contract_product2_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_import_request_products', function (Blueprint $table) {
            $table->dropColumn('invoice_product2_id');
            $table->dropColumn('contract_product2_id');

            $table->float('vat_percent');
            $table->float('import_tax');
            $table->float('environment_tax_coefficient');
            $table->float('price');
            $table->float('exchanged_price');
        });
    }
}
