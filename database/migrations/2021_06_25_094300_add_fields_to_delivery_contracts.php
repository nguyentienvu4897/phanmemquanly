<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToDeliveryContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('delivery_contracts', function (Blueprint $table) {
            $table->string('identity_card_number')->nullable();
			$table->string('tax_code')->nullable();
			$table->unsignedBigInteger('identity_card_place')->nullable();
			$table->date('identity_card_date')->nullable();
			$table->unsignedBigInteger('deputy_id')->nullable();
			$table->unsignedBigInteger('company_account_id')->nullable();
			$table->string('company_account_number')->nullable();
			$table->string('company_account_name')->nullable();
			$table->string('company_bank_name')->nullable();
			$table->string('company_bank_branch')->nullable();
			$table->string('deputy_name')->nullable();
			$table->string('deputy_role')->nullable();
			$table->string('supplier_address')->nullable();
			$table->string('supplier_account_number')->nullable();
			$table->string('supplier_bank')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('delivery_contracts', function (Blueprint $table) {
            $table->dropColumn('identity_card_number');
			$table->dropColumn('tax_code');
			$table->dropColumn('identity_card_place');
			$table->dropColumn('identity_card_date');
			$table->dropColumn('deputy_id');
			$table->dropColumn('deputy_name');
			$table->dropColumn('deputy_role');
			$table->dropColumn('supplier_address');
			$table->dropColumn('supplier_account_number');
			$table->dropColumn('supplier_bank');
			$table->dropColumn('company_account_id');
			$table->dropColumn('company_account_number');
			$table->dropColumn('company_account_name');
			$table->dropColumn('company_bank_name');
			$table->dropColumn('company_bank_branch');
        });
    }
}
