<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableOrderImportRequestProductsV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_import_request_products', function (Blueprint $table) {
            $table->string('pi_number')->nullable();
            $table->dateTime('pi_date')->nullable();
            $table->float('price', 16, 2)->default(0);
            $table->float('exchanged_price', 16, 2)->default(0);
            $table->float('amount', 16, 2)->default(0);
            $table->float('cost_supplier', 16, 2)->default(0);
            $table->float('cost_foreign', 16, 2)->default(0);
            $table->float('amount_for_tax', 16, 2)->default(0);
            $table->float('import_tax', 16, 2)->default(0);
            $table->float('amount_import_tax', 16, 2)->default(0);
            $table->float('environment_tax_coefficient', 16, 2)->default(0);
            $table->float('amount_environment_tax', 16, 2)->default(0);
            $table->float('vat_percent', 16, 2)->default(0);
            $table->float('vat_cost', 16, 2)->default(0);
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
            $table->dropColumn('pi_number');
            $table->dropColumn('pi_date');
            $table->dropColumn('price');
            $table->dropColumn('exchanged_price');
            $table->dropColumn('amount');
            $table->dropColumn('cost_supplier');
            $table->dropColumn('cost_foreign');
            $table->dropColumn('amount_for_tax');
            $table->dropColumn('import_tax');
            $table->dropColumn('amount_import_tax');
            $table->dropColumn('environment_tax_coefficient');
            $table->dropColumn('vat_percent');
            $table->dropColumn('vat_cost');
        });
    }
}
