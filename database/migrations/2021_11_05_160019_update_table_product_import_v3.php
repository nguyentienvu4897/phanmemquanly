<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductImportV3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_imports', function (Blueprint $table) {
            $table->renameColumn('sum_price', 'sum_amount');
            $table->renameColumn('sum_price_after_vat', 'sum_amount_after_vat');
            $table->float('sum_amount_allocated', 16, 2)->nullable()->comment('thanh tien gia ban truoc vat');
            $table->float('sum_amount_allocated_after_vat', 16, 2)->nullable()->comment('thanh tien gia ban sau vat');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_imports', function (Blueprint $table) {
            $table->renameColumn('sum_amount', 'sum_price');
            $table->renameColumn('sum_amount_after_vat', 'sum_price_after_vat');
            $table->dropColumn('sum_amount_allocated');
            $table->dropColumn('sum_amount_allocated_after_vat');
        });
    }
}
