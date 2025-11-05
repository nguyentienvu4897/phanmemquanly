<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBillIncomeRequestDetailDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bill_income_request_detail_product_export_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('bill_income_request_detail_id');
            $table->integer('product_export_request_id');
            $table->float('allocated_value', 16, 2)->comment('giá trị phân bổ');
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
        Schema::dropIfExists('bill_income_request_detail_details');
    }
}
