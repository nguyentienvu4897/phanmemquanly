<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssignBusinessJobRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assign_business_job_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('assign_business_id');
            $table->integer('job_request_id');
            $table->string('places')->nullable();
            $table->string('work_address')->nullable();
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
        Schema::dropIfExists('assign_business_job_requests');
    }
}
