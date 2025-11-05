<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDeliveryPlaceToQuotations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('quotations', function (Blueprint $table) {
            $table->unsignedBigInteger('delivery_place_id')->nullable();
            $table->foreign('delivery_place_id')->references('id')->on('delivery_places');
            $table->unsignedBigInteger('delivery_ward')->nullable();
            $table->foreign('delivery_ward')->references('id')->on('wards');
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
        Schema::table('quotations', function (Blueprint $table) {
            $table->dropForeign(['delivery_place_id']);
            $table->dropColumn('delivery_place_id');
            $table->dropForeign(['delivery_ward']);
            $table->dropColumn('delivery_ward');
            $table->dropColumn('delivery_place');
        });
    }
}
