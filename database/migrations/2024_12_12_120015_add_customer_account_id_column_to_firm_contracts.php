<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCustomerAccountIdColumnToFirmContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_contracts', function (Blueprint $table) {
            $table->unsignedBigInteger('customer_account_id')->after('deputy_role')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('firm_contracts', function (Blueprint $table) {
            $table->dropColumn('customer_account_id');
        });
    }
}
