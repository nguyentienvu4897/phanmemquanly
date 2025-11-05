<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBillAdjustDeptRequestDetailItem extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bill_adjust_dept_request_detail_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('bill_adjust_dept_request_detail_id');
            $table->integer('customer_new_id');
            $table->string('customer_new_name');
            $table->integer('contract_new_id')->nullable();
            $table->string('contract_new_code')->nullable();
            $table->string('contract_new_created_by')->nullable();
            $table->float('money_new', 16, 2)->nullable();
            $table->integer('product_export_request_new_id')->nullable();
            $table->string('product_export_request_new_code')->nullable();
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
        Schema::dropIfExists('bill_adjust_dept_request_detail_items');
    }
}
