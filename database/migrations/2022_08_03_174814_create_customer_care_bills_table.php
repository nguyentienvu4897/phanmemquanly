<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomerCareBillsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('customer_care_bills', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('customer_id');
            $table->tinyInteger('customer_care_type');
            $table->integer('customer_care_question_id');
            $table->text('customer_idea')->nullable();
            $table->tinyInteger('customer_feedback');
            $table->decimal('customer_rate');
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
        Schema::dropIfExists('customer_care_bills');
    }
}
