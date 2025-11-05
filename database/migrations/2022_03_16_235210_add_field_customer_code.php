<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldCustomerCode extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contract_waiting_settlements', function (Blueprint $table) {
            $table->string('customer_code')->nullable()->after('customer_name');
        });

        Schema::table('contract_waiting_monthly_accounting', function (Blueprint $table) {
            $table->string('customer_code')->nullable()->after('customer_name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contract_waiting_settlements', function (Blueprint $table) {
            $table->dropColumn('customer_code');
        });

        Schema::table('contract_waiting_monthly_accounting', function (Blueprint $table) {
            $table->dropColumn('customer_code');
        });
    }
}
