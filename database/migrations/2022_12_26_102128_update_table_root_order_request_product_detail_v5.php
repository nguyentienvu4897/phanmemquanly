<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableRootOrderRequestProductDetailV5 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('root_order_request_product_details', function (Blueprint $table) {
            $table->bigInteger('customer_id')->nullable()->change();
            $table->string('customer_name')->nullable()->change();
            $table->dateTime('date_needed')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('root_order_request_product_details', function (Blueprint $table) {
            $table->bigInteger('customer_id')->change();
            $table->string('customer_name')->change();
            $table->dateTime('date_needed')->change();
        });
    }
}
