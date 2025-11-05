<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldDateAccountingToAccountDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('account_details', function (Blueprint $table) {
            $table->string('invoiceable_code')->after('invoiceable_type');
            $table->dateTime('invoiceable_date_accounting')->nullable()->after('invoiceable_code');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('account_details', function (Blueprint $table) {
            $table->dropColumn('invoiceable_code');
            $table->dropColumn('invoiceable_date_accounting');
        });
    }
}
