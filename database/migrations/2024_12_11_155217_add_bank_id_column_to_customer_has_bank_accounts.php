<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBankIdColumnToCustomerHasBankAccounts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customer_has_bank_accounts', function (Blueprint $table) {
            $table->unsignedBigInteger('bank_id')->after('account_name')->nullable();
            $table->unsignedBigInteger('bank_branch_id')->after('bank_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('customer_has_bank_accounts', function (Blueprint $table) {
            $table->dropColumn('bank_id');
            $table->dropColumn('bank_branch_id');
        });
    }
}
