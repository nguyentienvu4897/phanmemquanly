<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHandoverAcceptanceRecordsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('handover_acceptance_records', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->unsignedSmallInteger('status');
            $table->unsignedBigInteger('contractable_id');
            $table->string('contractable_type');
            $table->string('contract_code');
            $table->unsignedBigInteger('customer_id');
            $table->string('customer_name');
            $table->string('customer_address')->nullable();
            $table->string('customer_mobile')->nullable();
            $table->string('identity_card_number')->nullable();
            $table->string('handover_name');
            $table->string('handover_phone');
            $table->string('employee_name')->nullable();
            $table->string('department_name')->nullable();
            $table->date('date');
            $table->unsignedBigInteger('technical_staff_id');
            $table->string('technical_staff_name');
            $table->text('note')->nullable();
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
        Schema::dropIfExists('handover_acceptance_records');
    }
}
