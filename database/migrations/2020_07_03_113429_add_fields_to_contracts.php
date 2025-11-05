<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contracts', function (Blueprint $table) {

            $table->string('company_account_number');
            $table->string('company_account_name');
            $table->string('company_bank_name');
            $table->string('company_bank_branch');

            $table->unsignedBigInteger('company_account_id');
            $table->foreign('company_account_id')->references('id')->on('company_accounts');

            $table->string('approver_role');
            $table->unsignedBigInteger('approver_role_id');
            $table->foreign('approver_role_id')->references('id')->on('roles');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contracts', function (Blueprint $table) {
            //
        });
    }
}
