<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLiquidationRecordsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('liquidation_records', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->unsignedSmallInteger('status')->default(1);
            $table->unsignedBigInteger('contractable_id');
            $table->string('contractable_type');
            $table->string('contract_code')->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('customer_address')->nullable();
            $table->string('customer_mobile')->nullable();
            $table->string('identity_card_number')->nullable();
            $table->string('employee_name')->nullable();
            $table->string('department_name')->nullable();
            $table->decimal('payed_cost', 16)->default(0);
            $table->decimal('total_amount_processed', 16)->default(0);
            $table->decimal('total_amount_paid', 16)->default(0);
            $table->decimal('amount_purchaser_fine', 16)->default(0);
            $table->decimal('amount_seller_fine', 16)->default(0);
            $table->decimal('amount_left_to_pay', 16)->default(0);
            $table->unsignedBigInteger('approver_id')->nullable();
            $table->dateTime('approved_time')->nullable();
            $table->string('approved_comment')->nullable();
            $table->text('note')->nullable();
            $table->longText('print_template')->nullable();
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('department_id');
            $table->unsignedBigInteger('part_id');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by');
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
        Schema::dropIfExists('liquidation_records');
    }
}
