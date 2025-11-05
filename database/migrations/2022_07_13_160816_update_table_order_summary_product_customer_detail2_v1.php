<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableOrderSummaryProductCustomerDetail2V1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_summary_product_customer_detail2', function (Blueprint $table) {
            $table->tinyInteger('can_cancel')->default(1)->comment('1: co the huy, 0: ko the');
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
            $table->dropColumn('can_cancel');
        });
    }
}
