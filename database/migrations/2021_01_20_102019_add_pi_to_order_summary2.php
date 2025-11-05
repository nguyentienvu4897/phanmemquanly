<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPiToOrderSummary2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_summary2', function (Blueprint $table) {
            $table->string('pi_code')->nullable();
            $table->date('pi_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_summary2', function (Blueprint $table) {
            $table->dropColumn('pi_code');
            $table->dropColumn('pi_date');
        });
    }
}
