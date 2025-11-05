<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldFirmTabVatPercentToBorrowSellRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('borrow_sell_requests', function (Blueprint $table) {
            $table->decimal('firm_tab_vat_percent', 5)->nullable()->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('borrow_sell_requests', function (Blueprint $table) {
            $table->dropColumn('firm_tab_vat_percent');
        });
    }
}
