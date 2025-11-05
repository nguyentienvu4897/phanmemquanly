<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropFieldsInOrderSummaries extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_summaries', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->dropForeign(['buy_contract_id']);
            $table->dropColumn('buy_contract_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_summaries', function (Blueprint $table) {
            $table->integer('type')->nullable();
            $table->unsignedBigInteger('buy_contract_id')->nullable();
            $table->foreign('buy_contract_id')->references('id')->on('buy_contracts');
        });
    }
}
