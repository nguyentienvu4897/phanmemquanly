<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductImportDetailV6 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_import_details', function (Blueprint $table) {
            $table->float('supplier_allocation', 16, 2)->default(0);
            $table->float('foreign_allocation_with_tax', 16, 2)->default(0);
            $table->float('foreign_allocation_without_tax', 16, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_import_details', function (Blueprint $table) {
            $table->dropColumn('supplier_allocation');
            $table->dropColumn('foreign_allocation_with_tax');
            $table->dropColumn('foreign_allocation_without_tax');
        });
    }
}
