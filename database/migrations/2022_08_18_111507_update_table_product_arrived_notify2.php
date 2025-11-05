<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductArrivedNotify2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_arrived_notify2', function (Blueprint $table) {
            $table->bigInteger('buy_contract2_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_arrived_notify2', function (Blueprint $table) {
            $table->dropColumn('buy_contract2_id');
        });
    }
}
