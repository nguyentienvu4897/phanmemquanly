<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBillProfitDetail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bill_profit_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('bill_profit_id');
            $table->date('date');
            $table->string('objectable_code')->nullable();
            $table->integer('objectable_id')->nullable();
            $table->string('objectable_type')->nullable();
            $table->float('money_debt', 16, 2)->nullable();
            $table->float('money_has', 16, 2)->nullable();
            $table->float('money_calculate_interest', 16, 2)->nullable();
            $table->float('money_interest', 16, 2)->nullable();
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
        Schema::dropIfExists('bill_profit_details');
    }
}
