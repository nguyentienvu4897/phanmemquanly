<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductArrivedNotifyProduct2V2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_arrived_notify_product2', function (Blueprint $table) {
            $table->bigInteger('invoice_product2_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_arrived_notify_product2', function (Blueprint $table) {
            $table->dropColumn('invoice_product2_id');
        });
    }
}
