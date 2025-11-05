<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTransferProductAllocationDetailIdToPrepickLogs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('prepick_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('transfer_product_allocation_detail_id')->nullable();
            $table->foreign('transfer_product_allocation_detail_id', 'tpad_pl')->references('id')->on('transfer_product_allocation_details');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('prepick_logs', function (Blueprint $table) {
            $table->dropForeign(['transfer_product_allocation_detail_id']);
            $table->dropColumn('transfer_product_allocation_detail_id');
        });
    }
}
