<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateWrServiceContractItemsV4 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_contract_items', function (Blueprint $table) {
            $table->bigInteger('objectable_id')->nullable();
            $table->string('objectable_type')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_service_contract_items', function (Blueprint $table) {
            $table->dropColumn('objectable_id');
            $table->dropColumn('objectable_type');
        });
    }
}
