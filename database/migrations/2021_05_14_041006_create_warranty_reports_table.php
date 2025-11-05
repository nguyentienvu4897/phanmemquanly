<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWarrantyReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warranty_reports', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('warranty_work_id');
            $table->foreign('warranty_work_id')->references('id')->on('warranty_works');
            $table->string('code')->unique()->nullable();
            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->string('customer_name');
            $table->string('customer_mobile')->nullable();
            $table->string('customer_address')->nullable();
            $table->string('customer_review')->nullable();
            $table->text('description')->nullable();
            $table->text('description_problem')->nullable();
            $table->string('cause_analysis')->nullable();
            $table->string('how_to_fix')->nullable();
            $table->string('result')->nullable();
            $table->string('to_improve_and_prevent')->nullable();
            $table->string('recommendation');
            $table->dateTime('execution_time_start')->nullable();
            $table->dateTime('execution_time_end')->nullable();
            $table->dateTime('approved_time')->nullable();
            $table->smallInteger('status')->default(1);
            $table->unsignedBigInteger('company_id')->nullable();
            $table->foreign('company_id')->references('id')->on('companies');
            $table->unsignedBigInteger('department_id')->nullable();
            $table->foreign('department_id')->references('id')->on('departments');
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
        Schema::dropIfExists('warranty_reports');
    }
}
