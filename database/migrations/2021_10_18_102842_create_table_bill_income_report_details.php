<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBillIncomeReportDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bill_income_report_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('parent_id')->comment('bill income report id');
            $table->integer('customer_id')->nullable();
            $table->integer('supplier_id')->nullable();
            $table->integer('objectable_id');
            $table->string('objectable_type');
            $table->integer('has_incurred')->comment('phat sinh co');
            $table->text('note');
            $table->float('money', 16, 2)->comment('số tiền');
            $table->float('money_exchange', 16, 2)->comment('số tiền quy đổi');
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
        Schema::dropIfExists('bill_income_report_details');
    }
}
