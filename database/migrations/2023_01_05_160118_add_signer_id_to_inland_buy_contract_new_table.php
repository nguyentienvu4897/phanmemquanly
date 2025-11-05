<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSignerIdToInlandBuyContractNewTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_buy_contract_news', function (Blueprint $table) {
            $table->integer('signer_id')->nullable();
            $table->integer('signer_role_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inland_buy_contract_news', function (Blueprint $table) {
            $table->dropColumn('signer_id');
            $table->dropColumn('signer_role_id');
        });
    }
}
