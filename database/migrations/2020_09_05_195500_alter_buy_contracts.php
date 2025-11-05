<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterBuyContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('buy_contracts', function (Blueprint $table) {
            $table->string('company_account_number')->nullable()->change();
            $table->string('company_account_name')->nullable()->change();
            $table->string('company_bank_name')->nullable()->change();
            $table->string('company_bank_branch')->nullable()->change();
            $table->unsignedBigInteger('company_account_id')->nullable()->change();
        });
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('buy_contracts', function (Blueprint $table) {

        });
    }
}
