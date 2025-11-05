<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContractWaitingMonthlyAccountingEmployeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('monthly_commission_accounting_request_detail_employees', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('request_detail_id');
            $table->unsignedBigInteger('employee_id');
            $table->string('employee_code')->nullable();
            $table->string('fullname')->nullable();
            $table->decimal('debt', 15)->default(0);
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
        Schema::dropIfExists('monthly_commission_accounting_request_detail_employees');
    }
}
