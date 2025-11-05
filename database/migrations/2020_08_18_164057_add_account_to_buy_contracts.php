<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAccountToBuyContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('buy_contracts', function (Blueprint $table) {
            $table->string('account_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('bank_name')->nullable();
            $table->unsignedBigInteger('bank_province_id')->nullable();
            $table->foreign('bank_province_id')->references('id')->on('provinces');
            $table->string('bank_branch')->nullable();

            $table->string('company_account_number')->default('');
            $table->string('company_account_name')->default('');
            $table->string('company_bank_name')->default('');
            $table->string('company_bank_branch')->default('');

            $table->unsignedBigInteger('company_account_id')->default(1);
            $table->foreign('company_account_id')->references('id')->on('company_accounts');

            $table->string('company_name')->default('');
            $table->string('company_phone')->default('');
            $table->string('company_address')->default('');
            $table->string('company_tax_code')->default('');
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
            $table->dropColumn('account_name');
            $table->dropColumn('account_number');
            $table->dropColumn('bank_name');
            $table->dropForeign(['bank_province_id']);
            $table->dropColumn('bank_province_id');
            $table->dropColumn('bank_branch');

            $table->dropColumn('company_account_number');
            $table->dropColumn('company_account_name');
            $table->dropColumn('company_bank_name');
            $table->dropColumn('company_bank_branch');

            $table->dropForeign(['company_account_id']);
            $table->dropColumn('company_account_id');

            $table->dropColumn('company_name');
            $table->dropColumn('company_phone');
            $table->dropColumn('company_address');
            $table->dropColumn('company_tax_code');
        });
    }
}
