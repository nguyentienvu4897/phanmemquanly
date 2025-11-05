<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBuyServiceContractV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('buy_service_contracts', function (Blueprint $table) {
            $table->dateTime('date')->nullable();
            $table->string('branch_province_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('buy_service_contracts', function (Blueprint $table) {
            $table->dropColumn('date');
            $table->dropColumn('branch_province_name');
        });
    }
}
