<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateColumnIsCompletedToWrServiceContractCostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_contract_costs', function (Blueprint $table) {
            $table->unsignedTinyInteger('is_repair_completed')->nullable();
            $table->unsignedTinyInteger('is_warranty_completed')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_service_contract_costs', function (Blueprint $table) {
            $table->dropColumn('is_repair_completed');
            $table->dropColumn('is_warranty_completed');
        });
    }
}
