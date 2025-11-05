<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssignBusinessJobRequestDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assign_business_job_request_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('assign_business_job_request_id');
            $table->string('name');
            $table->decimal('word_stand',6)->nullable();
            $table->decimal('sum_amount_rate_effort',6)->nullable();
            $table->decimal('sum_amount_rate_effort_suggest',6)->nullable();
            $table->decimal('sum_amount_rate_effort_approve',6)->nullable();
            $table->tinyInteger('status_result')->nullable();
            $table->string('approve_note')->nullable();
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
        Schema::dropIfExists('assign_business_job_request_details');
    }
}
