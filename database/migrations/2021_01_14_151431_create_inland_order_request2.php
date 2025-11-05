<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandOrderRequest2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_order_request2', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('code')->unique();

            $table->integer('status');

            $table->string('note')->nullable();
            $table->unsignedBigInteger('inland_order_notification2_id')->nullable();
            $table->foreign('inland_order_notification2_id')->references('id')->on('inland_order_notification2');
            $table->unsignedBigInteger('brand_id');
            $table->foreign('brand_id')->references('id')->on('brands');

            $table->unsignedBigInteger('approver_id');
            $table->foreign('approver_id')->references('id')->on('employees');
            $table->dateTime('received_time')->nullable();
            $table->dateTime('approved_time')->nullable();
            $table->string('approver_comment')->nullable();

            $table->unsignedBigInteger('department_approver_id');
            $table->foreign('department_approver_id')->references('id')->on('employees');
            $table->dateTime('department_received_time')->nullable();
            $table->dateTime('department_approved_time')->nullable();
            $table->string('department_approver_comment')->nullable();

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
        Schema::dropIfExists('inland_order_request2');
    }
}
