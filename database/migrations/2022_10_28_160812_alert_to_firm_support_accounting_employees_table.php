<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlertToFirmSupportAccountingEmployeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_support_accounting_employees', function (Blueprint $table) {
            $table->decimal('commission_sale', 16)->default(0)->change();
            $table->decimal('month_amount', 16)->default(0)->change();
            $table->decimal('after_commission_amount', 16)->default(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('firm_support_accounting_employees', function (Blueprint $table) {
            //
        });
    }
}
