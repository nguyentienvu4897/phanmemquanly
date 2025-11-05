<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddChangedQtyColumnToProductImportDirectTransferProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_import_direct_transfer_products', function (Blueprint $table) {
            $table->decimal('changed_qty', 12, 2)->after('qty');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_import_direct_transfer_products', function (Blueprint $table) {
            $table->dropColumn('changed_qty');
        });
    }
}
