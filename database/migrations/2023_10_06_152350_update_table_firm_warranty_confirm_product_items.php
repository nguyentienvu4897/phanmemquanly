<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableFirmWarrantyConfirmProductItems extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_warranty_confirm_product_items', function (Blueprint $table) {
            $table->float('contracted_qty', 12, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('firm_warranty_confirm_product_items', function (Blueprint $table) {
            $table->dropColumn('contracted_qty');
        });
    }
}
