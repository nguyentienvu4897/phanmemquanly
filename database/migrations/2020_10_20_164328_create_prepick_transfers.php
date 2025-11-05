<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePrepickTransfers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('prepick_transfers', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('warehouse_id');
            $table->foreign('warehouse_id')->references('id')->on('warehouses');

            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products');

            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id')->references('id')->on('units');

            $table->unsignedBigInteger('from_employee_id');
            $table->foreign('from_employee_id')->references('id')->on('employees');

            $table->unsignedBigInteger('from_customer_id');
            $table->foreign('from_customer_id')->references('id')->on('customers');

            $table->unsignedBigInteger('from_prepick_stock_detail_id');
            $table->foreign('from_prepick_stock_detail_id')->references('id')->on('prepick_stock_details');

            $table->unsignedBigInteger('to_employee_id');
            $table->foreign('to_employee_id')->references('id')->on('employees');

            $table->unsignedBigInteger('to_customer_id');
            $table->foreign('to_customer_id')->references('id')->on('customers');

            $table->date('expire_date');

            $table->text('note')->nullable();

            $table->decimal('qty', 12, 2);

            $table->unsignedBigInteger('created_by');
            $table->foreign('created_by')->references('id')->on('customers');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('updated_by')->references('id')->on('customers');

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
        Schema::dropIfExists('prepick_transfers');
    }
}
