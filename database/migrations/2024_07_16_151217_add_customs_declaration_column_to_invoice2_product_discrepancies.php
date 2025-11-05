<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCustomsDeclarationColumnToInvoice2ProductDiscrepancies extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('invoice2_product_discrepancies', function (Blueprint $table) {
            $table->tinyInteger('customs_declaration')->default(0);
            $table->decimal('price', 16, 4)->change();
            $table->decimal('price_after_discount', 16, 4)->change();
            $table->dateTime('delivery_expected_time')->nullable();
            $table->dateTime('expected_time')->nullable();
            $table->dateTime('expected_port')->nullable();
            $table->bigInteger('method')->nullable();
            $table->decimal('guarantee', 8, 2);
            $table->bigInteger('group_end_port_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('invoice2_product_discrepancies', function (Blueprint $table) {
            $table->dropColumn('customs_declaration');
            $table->decimal('price', 16, 2)->change();
            $table->decimal('price_after_discount', 16, 2)->change();
            $table->dropColumn('delivery_expected_time');
            $table->dropColumn('expected_time');
            $table->dropColumn('expected_port');
            $table->dropColumn('method');
            $table->dropColumn('guarantee');
            $table->dropColumn('group_end_port_id');
        });
    }
}
