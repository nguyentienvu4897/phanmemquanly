<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeDecimalInProductArrivedNotifyDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_arrived_notify_details', function (Blueprint $table) {
            $table->decimal('qty', 16, 2)->change();
            $table->decimal('arrived_qty', 16, 2)->change();
            $table->decimal('supplier_price', 16, 2)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_arrived_notify_details', function (Blueprint $table) {
            //
        });
    }
}
