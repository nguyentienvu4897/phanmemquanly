<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldBorrowSellRequestsToMonthlyCommissionAccountingRequestDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('monthly_commission_accounting_request_details', function (Blueprint $table) {
            $table->unsignedBigInteger('borrow_sell_request_id')->nullable()->after('product_export_request_code');
            $table->string('borrow_sell_request_code')->nullable()->after('borrow_sell_request_id');
            $table->unsignedBigInteger('borrow_sell_id')->nullable()->after('borrow_sell_request_code');
            $table->string('borrow_sell_code')->nullable()->after('borrow_sell_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('monthly_commission_accounting_request_details', function (Blueprint $table) {
            $table->dropColumn('borrow_sell_request_id');
            $table->dropColumn('borrow_sell_request_code');
            $table->dropColumn('borrow_sell_id');
            $table->dropColumn('borrow_sell_code');
        });
    }
}
