<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnOrderImportRequestProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_import_request_products', function (Blueprint $table) {
            $table->integer('val_customs_declaration')->after('invoice_product_guarantee_id')->default(2)->nullable();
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
            $table->dropColumn('val_customs_declaration');
        });
    }
}
