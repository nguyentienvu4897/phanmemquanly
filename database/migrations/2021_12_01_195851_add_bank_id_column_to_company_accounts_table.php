<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBankIdColumnToCompanyAccountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('company_accounts', function (Blueprint $table) {
            $table->integer('bank_id')->nullable();
            $table->integer('bank_branch_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('company_accounts', function (Blueprint $table) {
            $table->dropColumn('bank_id');
            $table->dropColumn('bank_branch_id');
        });
    }
}
