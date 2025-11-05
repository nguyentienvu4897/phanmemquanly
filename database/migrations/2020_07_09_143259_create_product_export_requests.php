<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductExportRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_export_requests', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->integer('type');
            $table->integer('status');
            $table->string('code')->unique();

            $table->unsignedBigInteger('quotation_id')->nullable();
            $table->unsignedBigInteger('contract_id')->nullable();
            $table->foreign('quotation_id')->references('id')->on('quotations');
            $table->foreign('contract_id')->references('id')->on('contracts');

            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('employees');
            $table->foreign('updated_by')->references('id')->on('employees');

            $table->unsignedBigInteger('approver_id')->nullable();
            $table->foreign('approver_id')->references('id')->on('employees');
            $table->dateTime('approved_time')->nullable();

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
        Schema::dropIfExists('product_export_requests');
    }
}
