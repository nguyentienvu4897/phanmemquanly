<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToProductArrivedNotifies extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_arrived_notifies', function (Blueprint $table) {
            $table->unsignedBigInteger('buy_contract_id')->nullable()->change();
            $table->unsignedBigInteger('inland_buy_contract_id')->nullable();
            $table->foreign('inland_buy_contract_id')->references('id')->on('inland_buy_contracts');
            $table->integer('type')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_arrived_notifies', function (Blueprint $table) {
            $table->dropforeign(['inland_buy_contract_id']);
            $table->dropColumn('inland_buy_contract_id');
            $table->dropColumn('type');
        });
    }
}
