<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableOrderSummaryCostV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_summary_costs', function (Blueprint $table) {
            $table->dateTime('release_date')->nullable()->comment('ngay phat hanh');
            $table->float('discount_value', 16, 2)->default(0)->comment('giam gia');
            $table->float('root_value', 16, 2)->nullable()->comment('gia tri ban dau');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_summary_costs', function (Blueprint $table) {
            $table->dropColumn('release_date');
            $table->dropColumn('discount_value');
            $table->dropColumn('root_value');
        });
    }
}
