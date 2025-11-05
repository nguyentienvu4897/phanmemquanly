<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableOrderImportRequestProductDetailV3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_import_request_product_details', function (Blueprint $table) {
            $table->renameColumn('supplier_price', 'price');
            $table->renameColumn('environment_tax', 'amount_environment_tax');
            $table->dropColumn('need_environment_tax');
            $table->dropColumn('import_tax_percent');
            $table->float('amount_import_tax', 16, 2)->default(0)->after('import_tax');
            $table->float('exchanged_price', 16, 2)->default(0);
            $table->float('amount', 16, 2)->default(0);
            $table->float('amount_exchange', 16, 2)->default(0);
            $table->float('cost_supplier', 16, 2)->default(0);
            $table->float('cost_foreign', 16, 2)->default(0);
            $table->float('amount_for_tax', 16, 2)->default(0);
            $table->bigInteger('invoice_detail2_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_import_request_details', function (Blueprint $table) {
            $table->renameColumn('price', 'supplier_price');
            $table->renameColumn('amount_environment_tax', 'environment_tax');
            $table->string('need_environment_tax');
            $table->string('import_tax_percent');

            $table->dropColumn('amount_import_tax');
            $table->dropColumn('exchanged_price');
            $table->dropColumn('amount');
            $table->dropColumn('amount_exchange');
            $table->dropColumn('cost_supplier');
            $table->dropColumn('cost_foreign');
            $table->dropColumn('amount_for_tax');
            $table->dropColumn('invoice_detail2_id');
        });
    }
}
