<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomerCareBillDetailAnswersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('customer_care_bill_detail_answers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('customer_care_bill_detail_id');
            $table->tinyInteger('type_answer');
            $table->text('answer');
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
        Schema::dropIfExists('customer_care_bill_detail_answers');
    }
}
