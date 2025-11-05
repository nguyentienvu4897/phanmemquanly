<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyFieldInProductImportDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_import_details', function (Blueprint $table) {
            $table->dropColumn('exchanged_price');
            $table->dropColumn('other_costs');
            $table->dropColumn('total_price');
            $table->decimal('import_tax_percent', 6, 2)->nullable();
            $table->decimal('inland_allocation', 16, 4);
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
            $table->dropColumn('import_tax_percent');
            $table->dropColumn('inland_allocation');
            $table->decimal('exchanged_price', 16, 4)->nullable();
            $table->decimal('other_costs', 16, 4)->nullable();
            $table->decimal('total_price', 16, 4)->nullable();
        });
    }
}
