<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandOrderSummaryNewCustomerDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_order_summary_new_customer_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id');
            $table->bigInteger('summary_id');
            $table->bigInteger('detail_id');
            $table->bigInteger('inland_order_request_new_id');
            $table->string('customer_name')->nullable();
            $table->bigInteger('customer_id');
            $table->float('qty')->default(0);
            $table->float('adjusted_qty')->default(0);
            $table->tinyInteger('status');
            $table->string('note')->nullable();
            $table->string('comment')->nullable();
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
        Schema::dropIfExists('inland_order_summary_new_customer_details');
    }
}
