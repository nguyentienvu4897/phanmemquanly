<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePrepickTransfer2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('prepick_transfer2', function (Blueprint $table) {
            $table->bigIncrements('id');

			$table->string('code')->unique();

			$table->unsignedBigInteger('warehouse_id');
            $table->foreign('warehouse_id')->references('id')->on('warehouses');

            $table->unsignedBigInteger('to_employee_id');
            $table->foreign('to_employee_id')->references('id')->on('employees');

            $table->unsignedBigInteger('to_customer_id');
            $table->foreign('to_customer_id')->references('id')->on('customers');

            $table->date('expire_date');

            $table->text('note')->nullable();

            $table->unsignedBigInteger('created_by');
            $table->foreign('created_by')->references('id')->on('customers');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('updated_by')->references('id')->on('customers');

			$table->unsignedBigInteger('approver_id')->nullable();
            $table->foreign('approver_id')->references('id')->on('employees');
            $table->dateTime('approved_time')->nullable();
            $table->integer('status')->default(2);
            $table->text('approver_comment')->nullable();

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
        Schema::dropIfExists('prepick_transfer2');
    }
}
