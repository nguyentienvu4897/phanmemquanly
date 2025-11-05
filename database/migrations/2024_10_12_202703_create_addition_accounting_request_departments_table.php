<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdditionAccountingRequestDepartmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('addition_accounting_request_departments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->unsignedBigInteger('support_department_id')->nullable();
            $table->string('support_department_name')->nullable();
            $table->unsignedBigInteger('support_company_id')->nullable();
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
        Schema::dropIfExists('addition_accounting_request_departments');
    }
}
