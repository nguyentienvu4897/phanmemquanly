<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillIncomeDetailV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_income_details', function (Blueprint $table) {
            $table->float('income_money_request_exchange', 16, 2)->default(0)->comment('só tiền đề nghi thu quy đổi -> vnd');
            $table->float('income_money_approve_exchange', 16, 2)->default(0)->comment('số tiền duyệt thu quy đổi');
            $table->float('income_money_real_exchange', 16, 2)->default(0)->comment('số tiền thực nhận quy đổi');
            $table->integer('has_incurred')->comment('phát sinh có');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_income_details', function (Blueprint $table) {
            $table->dropColumn('income_money_request_exchange');
            $table->dropColumn('income_money_approve_exchange');
            $table->dropColumn('income_money_real_exchange');
            $table->dropColumn('has_incurred');
        });
    }
}
