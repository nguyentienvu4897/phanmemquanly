<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBillBonusBusinessContractsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bill_bonus_business_contracts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id')->nullable();
            $table->bigInteger('contract_id')->nullable();
            $table->string('contract_code')->nullable();
            $table->tinyInteger('type')->nullable();
            $table->bigInteger('employee_id')->nullable();
            $table->string('employee_name')->nullable();
            $table->string('employee_code')->nullable();
            $table->bigInteger('customer_id')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('contract_type')->nullable();
            $table->float('settlement_number', 16, 2)->nullable();
            $table->float('month_bonus_number', 16, 2)->nullable();
            $table->float('quarterly_bonus_percent', 16, 2)->nullable();
            $table->float('after_commission_percent', 16, 2)->nullable();
            $table->decimal('quarterly_bonus_number', 16, 2)->nullable();
            $table->decimal('total_bonus', 16, 2)->nullable();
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
        Schema::dropIfExists('bill_bonus_business_contracts');
    }
}
