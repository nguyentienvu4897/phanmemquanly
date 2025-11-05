<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldReturnedQtyToProductExportRequestTabProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_export_request_tab_products', function (Blueprint $table) {
            $table->decimal('contract_qty', 12)->default(0)->after('qty');
            $table->decimal('exported_qty', 12)->default(0)->after('contract_qty');
            $table->decimal('returned_qty', 12)->default(0)->after('exported_qty');
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_export_request_tab_products', function (Blueprint $table) {
            $table->dropColumn('contract_qty');
            $table->dropColumn('exported_qty');
            $table->dropColumn('returned_qty');
        });
    }
}
