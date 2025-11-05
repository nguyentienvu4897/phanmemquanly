<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldToProductAllocationDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_allocation_details', function (Blueprint $table) {
            $table->renameColumn('qty', 'allocate_qty');
            $table->date('expire_date');
            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->unsignedBigInteger('request_id');
            $table->foreign('request_id')->references('id')->on('order_requests');
            $table->unsignedBigInteger('detail_id');
            $table->foreign('detail_id')->references('id')->on('order_request_product_details');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_allocation_details', function (Blueprint $table) {
            $table->renameColumn('allocate_qty', 'qty');
            $table->dropColumn('expire_date');
            $table->dropForeign(['customer_id']);
            $table->dropColumn('customer_id');
            $table->dropForeign(['detail_id']);
            $table->dropColumn('detail_id');
        });
    }
}
