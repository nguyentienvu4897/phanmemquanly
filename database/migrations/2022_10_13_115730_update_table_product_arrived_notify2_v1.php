<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductArrivedNotify2V1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_arrived_notify2', function (Blueprint $table) {
            $table->dropColumn('currency');
            $table->dropColumn('buy_contract2_id');
            $table->dropColumn('supplier_id');
            $table->bigInteger('invoice2_id');
            $table->dateTime('expected_time');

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
            $table->string('currency');
            $table->bigInteger('buy_contract2_id');
            $table->bigInteger('supplier_id');
            $table->dropColumn('invoice2_id');
            $table->dropColumn('expected_time');
        });
    }
}
