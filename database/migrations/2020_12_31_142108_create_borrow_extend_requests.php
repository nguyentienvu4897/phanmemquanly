<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBorrowExtendRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('borrow_extend_requests', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('product_export_request_id');
            $table->foreign('product_export_request_id')->references('id')->on('product_export_requests');
            $table->integer('status');
            $table->string('code')->unique();

            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('employees');
            $table->foreign('updated_by')->references('id')->on('employees');

            $table->unsignedBigInteger('approver_id')->nullable();
            $table->foreign('approver_id')->references('id')->on('employees');
            $table->dateTime('approved_time')->nullable();

            $table->text('note')->nullable();
            $table->text('comment')->nullable();
            $table->text('attachments')->nullable();

            $table->date('return_date');
            $table->date('new_return_date');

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
        Schema::dropIfExists('borrow_extend_requests');
    }
}
