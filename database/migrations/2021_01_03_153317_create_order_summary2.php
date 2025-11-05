<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderSummary2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_summary2', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('code')->unique();
            $table->integer('status');
            $table->integer('previous_status')->nullable();

            $table->string('note')->nullable();
            $table->unsignedBigInteger('order_notification2_id');
            $table->foreign('order_notification2_id')->references('id')->on('order_notification2');
            $table->unsignedBigInteger('brand_id');
            $table->foreign('brand_id')->references('id')->on('brands');

            $table->unsignedBigInteger('approver_id');
            $table->foreign('approver_id')->references('id')->on('employees');
            $table->dateTime('received_time')->nullable();
            $table->dateTime('approved_time')->nullable();
            $table->string('approver_comment')->nullable();

            $table->unsignedBigInteger('first_approver_id')->nullable();
            $table->foreign('first_approver_id')->references('id')->on('employees');
            $table->dateTime('first_received_time')->nullable();
            $table->dateTime('first_approved_time')->nullable();
            $table->string('first_approver_comment')->nullable();

            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->foreign('supplier_id')->references('id')->on('suppliers');

            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('employees');
            $table->foreign('updated_by')->references('id')->on('employees');

            $table->integer('count')->nullable();
            $table->string('base_code')->nullable();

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
        Schema::dropIfExists('order_summary2');
    }
}
