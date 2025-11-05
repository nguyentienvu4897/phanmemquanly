<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToInlandOrderRequestProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_order_request_products', function (Blueprint $table) {
            $table->decimal('suggest_price', 16, 4);
            $table->string('note');
            $table->unsignedBigInteger('supplier_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inland_order_request_products', function (Blueprint $table) {
            $table->dropColumn('suggest_price');
            $table->dropColumn('note');
        });
    }
}
