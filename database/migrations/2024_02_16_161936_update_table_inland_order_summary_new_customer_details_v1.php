<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableInlandOrderSummaryNewCustomerDetailsV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_order_summary_new_customer_details', function (Blueprint $table) {
            $table->tinyInteger('type')->default(1);
            $table->bigInteger('detail_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inland_order_summary_new_customer_details', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
}
