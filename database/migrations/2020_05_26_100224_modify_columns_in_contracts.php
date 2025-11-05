<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyColumnsInContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->dropForeign(['indentify_card_place']);
            $table->renameColumn('bank_brand', 'bank_branch');
            $table->renameColumn('bank_account_number', 'account_number');
            $table->renameColumn('indentify_card_date', 'identity_card_date');
            $table->renameColumn('indentify_card_place', 'identity_card_place');
            $table->renameColumn('representative', 'deputy_name');
            $table->renameColumn('task', 'deputy_role');
            $table->renameColumn('contact_name', 'customer_contact_name');
            $table->renameColumn('contact_mobile', 'customer_contact_phone');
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
            $table->renameColumn('bank_branch', 'bank_brand');
            $table->renameColumn('account_number', 'bank_account_number');
            $table->renameColumn('identity_card_date', 'indentify_card_date');
            $table->renameColumn('identity_card_place', 'indentify_card_place');
            $table->renameColumn('deputy_name', 'representative');
            $table->renameColumn('deputy_role', 'task');
            $table->renameColumn('customer_contact_name', 'contact_name');
            $table->renameColumn('customer_contact_phone', 'contact_mobile');
        });
    }
}
