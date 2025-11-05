<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableOrderImportRequestProductsV4 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_import_request_products', function (Blueprint $table) {
            $table->float('price', 16, 2)->default(0);
            $table->float('import_tax')->default(0);
            $table->float('environment_tax_coefficient')->default(0);
            $table->float('vat_percent')->default(0);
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
            $table->dropColumn('price');
            $table->dropColumn('import_tax');
            $table->dropColumn('environment_tax_coefficient');
            $table->dropColumn('vat_percent');
        });
    }
}
