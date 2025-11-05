<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableOrderSummaryProductCustomerDetail2V5 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_summary_product_customer_detail2', function (Blueprint $table) {
            $table->tinyInteger('type')->default(1);
            $table->string('customer_name')->nullable()->change();
            $table->unsignedBigInteger('detail_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_summary_product_customer_detail2', function (Blueprint $table) {
            //
        });
    }
}
