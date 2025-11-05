<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTypeAnswerCheckboxToCustomerCareQuestionDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customer_care_question_details', function (Blueprint $table) {
            $table->boolean('type_answer_1')->default(false);
            $table->boolean('type_answer_2')->default(false);
            $table->boolean('type_answer_3')->default(false);

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('customer_care_question_details', function (Blueprint $table) {
            //
        });
    }
}
