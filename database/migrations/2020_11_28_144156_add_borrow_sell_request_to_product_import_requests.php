<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBorrowSellRequestToProductImportRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_import_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('borrow_sell_request_id')->nullable();
            $table->foreign('borrow_sell_request_id')->references('id')->on('borrow_sell_requests');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_import_requests', function (Blueprint $table) {
            $table->dropForeign(['borrow_sell_request_id']);
            $table->dropColumn('borrow_sell_request_id');
        });
    }
}
