<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBillCommissionSettlementMonthEmployeeContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bill_commission_settlement_month_employee_contracts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('bill_commission_settlement_month_id');
            $table->bigInteger('bill_commission_settlement_month_employee_id');
            $table->bigInteger('contractable_id');
            $table->string('contractable_type');
            $table->string('contractable_code');
            $table->bigInteger('exportable_id')->nullable();
            $table->string('exportable_type')->nullable();
            $table->string('exportable_code')->nullable();
            $table->dateTime('exportable_date_accounting')->nullable();
            $table->bigInteger('exportable_request_id')->nullable();
            $table->string('exportable_request_code')->nullable();
            $table->bigInteger('customer_id')->nullable();
            $table->string('customer_code')->nullable();
            $table->string('customer_name')->nullable();
            $table->float('commission_month', 16, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bill_commission_settlement_month_employee_contracts');
    }
}
