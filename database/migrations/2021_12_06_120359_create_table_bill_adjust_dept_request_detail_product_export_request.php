<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBillAdjustDeptRequestDetailProductExportRequest extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bill_adjust_dept_request_detail_product_export_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('bill_adjust_dept_request_detail_id');
            $table->integer('product_export_request_id');
            $table->float('allocated_value', 16, 2);
            $table->float('sum_amount_allocated_after_vat', 16, 2);
            $table->integer('type')->comment('1: điều chỉnh từ, 2: điều chỉnh đến');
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
        Schema::dropIfExists('bill_adjust_dept_request_detail_product_export_requests');
    }
}
