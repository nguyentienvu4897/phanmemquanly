<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Drop2orderRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('2order_requests');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::create('2order_requests', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('code')->unique();

            $table->integer('status');

            $table->string('note')->nullable();
            $table->unsignedBigInteger('2order_notification_id')->nullable();
            $table->foreign('2order_notification_id')->references('id')->on('2order_notifications');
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
}
