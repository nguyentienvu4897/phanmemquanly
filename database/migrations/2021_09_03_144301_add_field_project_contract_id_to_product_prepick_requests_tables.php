<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldProjectContractIdToProductPrepickRequestsTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_prepick_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('project_contract_id')->nullable()->after('service_contract_id');
            $table->foreign('project_contract_id')->references('id')->on('project_contracts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_prepick_requests', function (Blueprint $table) {
            $table->dropForeign(['project_contract_id']);
            $table->dropColumn('project_contract_id');
        });
    }
}
