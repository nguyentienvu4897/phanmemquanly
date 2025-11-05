<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransferProductAllocations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transfer_product_allocations', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('code')->unique();
            $table->unsignedBigInteger('product_import_id');
            $table->foreign('product_import_id')->references('id')->on('product_imports');
            $table->unsignedBigInteger('product_export_request_id');
            $table->foreign('product_export_request_id')->references('id')->on('product_export_requests');
            $table->string('note')->nullable();
            $table->integer('status');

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
        Schema::dropIfExists('transfer_product_allocations');
    }
}
