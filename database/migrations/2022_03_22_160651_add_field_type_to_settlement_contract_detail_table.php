<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldTypeToSettlementContractDetailTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('settlement_contract_detail', function (Blueprint $table) {
            $table->unsignedSmallInteger('type')->default(1)->after('contractable_type');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('settlement_contract_detail', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
}
