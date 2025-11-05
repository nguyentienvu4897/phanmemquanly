<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCustomerIdToAccountingPrepickCancelDetailCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('accounting_prepick_cancel_detail_customers', function (Blueprint $table) {
            $table->integer('customer_id')->after('accounting_prepick_cancel_detail_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('accounting_prepick_cancel_detail_customers', function (Blueprint $table) {
            //
        });
    }
}
