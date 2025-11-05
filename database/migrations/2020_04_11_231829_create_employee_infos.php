<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeeInfos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employee_infos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->string('fullname');
            $table->string('image')->nullable();
            $table->string('telephone');
            $table->bigInteger('department_id')->references('id')->on('departments');
            $table->bigInteger('part_id')->nullable()->references('id')->on('parts');
            $table->bigInteger('team_id')->nullable()->references('id')->on('teams');
            $table->string('academic_level');
            $table->bigInteger('major_id')->nullable()->references('id')->on('majors');
            $table->text('permanent_residence')->nullable();
            $table->date('birthday');
            $table->string('id_card');
            $table->date('grant_date');
            $table->string('grant_location');
            $table->string('tax_code')->nullable();
            $table->integer('gender');
            $table->string('marital_status');
            $table->date('enter_date');
            $table->integer('phone_payment_by_company');
            $table->string('account_number')->nullable();
            $table->string('bank_name')->nullable();
            $table->bigInteger('bank_province')->nullable()->references('id')->on('provinces');
            $table->string('bank_branch')->nullable();
            $table->date('insurance_start_date')->nullable();
            $table->date('vacation_start_date')->nullable();
            $table->decimal('deposit', 16, 4)->nullable();
            $table->decimal('deposit_per_month', 16, 4)->nullable();
            $table->integer('keep_degree')->nullable();
            $table->string('address')->nullable();
            $table->text('description')->nullable();
            $table->integer('status')->default(1);
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('employees');
            $table->foreign('updated_by')->references('id')->on('employees');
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
        Schema::dropIfExists('employee_infos');
    }
}
