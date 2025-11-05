<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableIncomeBillDetail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bill_income_request_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('parent_id')->comment('id bill income request');
            $table->integer('customer_id')->nullable();
            $table->integer('supplier_id')->nullable();
            $table->integer('objectable_id');
            $table->string('objectable_type');
            $table->float('money_income_request', 12, 2)->default(0);
            $table->float('money_income', 12, 2)->default(0);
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
        Schema::dropIfExists('bill_income_request_details');
    }
}
