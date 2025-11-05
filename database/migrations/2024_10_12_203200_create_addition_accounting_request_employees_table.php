<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdditionAccountingRequestEmployeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('addition_accounting_request_employees', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('addition_accounting_request_id')->nullable();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->string('employee_name')->nullable();
            $table->string('employee_code')->nullable();
            $table->decimal('commission_sale_percent', 18, 2)->nullable();
            $table->string('work_name')->nullable();
            $table->unsignedBigInteger('work_id')->nullable();
            $table->decimal('monney', 18, 2)->nullable();
            $table->tinyInteger('status')->nullable();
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
        Schema::dropIfExists('addition_accounting_request_employees');
    }
}
