<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableOrderRequest2V3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_request2', function (Blueprint $table) {
            $table->dateTime('summary_date')->nullable();
            $table->dateTime('send_contract_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_request2', function (Blueprint $table) {
            $table->dropColumn('summary_date');
            $table->dropColumn('send_contract_date');
        });
    }
}
