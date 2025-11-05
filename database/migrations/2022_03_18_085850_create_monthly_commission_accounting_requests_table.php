<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMonthlyCommissionAccountingRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('monthly_commission_accounting_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->string('note');
            $table->decimal('amount', 16)->default(0);
            $table->unsignedBigInteger('approver_id')->nullable();
            $table->dateTime('approved_time')->nullable();
            $table->unsignedSmallInteger('status')->default(1);
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('department_id');
            $table->unsignedBigInteger('part_id');
            $table->unsignedBigInteger('employee_id');
            $table->timestamps();
        });

        Schema::create('monthly_commission_accounting_request_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('parent_id');
            $table->unsignedBigInteger('request_id');
            $table->unsignedBigInteger('contractable_id');
            $table->string('contractable_type');
            $table->string('contractable_code');
            $table->unsignedBigInteger('customer_id');
            $table->string('customer_name');
            $table->string('customer_code');
            $table->unsignedBigInteger('product_export_id')->nullable();
            $table->string('product_export_code')->nullable();
            $table->unsignedBigInteger('product_export_request_id')->nullable();
            $table->string('product_export_request_code')->nullable();
            $table->decimal('amount_commission_condition', 16)->default(0);
            $table->decimal('amount_paid', 16)->default(0);
            $table->decimal('monthly_commission_balance', 16)->default(0);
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
        Schema::dropIfExists('monthly_commission_accounting_requests');
        Schema::dropIfExists('monthly_commission_accounting_request_details');
    }
}
