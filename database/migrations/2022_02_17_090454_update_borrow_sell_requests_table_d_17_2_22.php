<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateBorrowSellRequestsTableD17222 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('borrow_sell_requests', function (Blueprint $table) {
            $table->integer('customer_id')->nullable();
            $table->integer('customer_type')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('customer_address')->nullable();
            $table->string('customer_mobile')->nullable();
            $table->string('customer_contact_name')->nullable();
            $table->string('customer_contact_phone')->nullable();
            $table->string('contact_address')->nullable();
            $table->string('delivery_place')->nullable();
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
            $table->dropColumn('customer_id');
            $table->dropColumn('customer_type');
            $table->dropColumn('customer_name');
            $table->dropColumn('customer_address');
            $table->dropColumn('customer_mobile');
            $table->dropColumn('customer_contact_name');
            $table->dropColumn('customer_contact_phone');
            $table->dropColumn('contact_address');
            $table->dropColumn('delivery_place');
        });
    }
}
