<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTablePurchaseInvoicePromotionV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_invoice_promotions', function (Blueprint $table) {
            $table->bigInteger('origin_id')->default(0);
            $table->string('origin_name')->nullable();
            $table->bigInteger('method')->nullable();
            $table->bigInteger('group_end_port_id')->nullable();
            $table->dateTime('delivery_expected_time')->nullable();
            $table->dateTime('expected_time')->nullable();
            $table->dateTime('expected_port')->nullable();
            $table->float('guarantee')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchase_invoice_promotions', function (Blueprint $table) {
            $table->dropColumn('origin_id');
            $table->dropColumn('origin_name');
            $table->dropColumn('method');
            $table->dropColumn('group_end_port_id');
            $table->dropColumn('delivery_expected_time');
            $table->dropColumn('expected_time');
            $table->dropColumn('expected_port');
            $table->dropColumn('guarantee');
        });
    }
}
