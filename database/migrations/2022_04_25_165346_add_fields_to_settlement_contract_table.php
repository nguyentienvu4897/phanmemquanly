<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToSettlementContractTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('settlement_contracts', function (Blueprint $table) {
            $table->decimal('tndn_extra', 16)->nullable()->after('amount_interest');
            $table->unsignedSmallInteger('tndn_extra_option')->nullable()->after('tndn_extra');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('settlement_contracts', function (Blueprint $table) {
            $table->dropColumn('tndn_extra');
            $table->dropColumn('tndn_extra_option');
        });
    }
}
