<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldProductArrivedNotifyProductDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_arrived_notify_product_details', function (Blueprint $table) {
            $table->string('customer_code')->nullable();
            $table->string('customer_name')->nullable();
            $table->date('date_needed')->nullable();
            $table->string('request_note')->nullable();
            $table->bigInteger('customer_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_arrived_notify_product_details', function (Blueprint $table) {
            $table->dropColumn('customer_code');
            $table->dropColumn('customer_name');
            $table->dropColumn('date_needed');
            $table->dropColumn('request_note');
            $table->dropColumn('customer_id');
        });
    }
}
